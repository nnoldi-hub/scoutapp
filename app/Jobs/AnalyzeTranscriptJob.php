<?php

namespace App\Jobs;

use App\Models\Analysis;
use App\Models\Player;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use OpenAI\Laravel\Facades\OpenAI;
use RuntimeException;
use Throwable;

/**
 * Etapa 4 - AI Scout: transformă transcrierea într-un raport structurat
 * (rezumate, puncte forte/slabe, comparații, potențial, predicții).
 */
class AnalyzeTranscriptJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 2;

    public int $timeout = 180;

    public function __construct(public Analysis $analysis)
    {
    }

    public function handle(): void
    {
        $analysis = $this->analysis->fresh(['player']);

        if (blank($analysis->transcript)) {
            throw new RuntimeException('Analiza nu are transcriere.');
        }

        $analysis->update(['status' => Analysis::STATUS_ANALYZING, 'error_message' => null]);

        $userMessage = 'Jucătorul ales de autor în aplicație: '
            .($analysis->player?->name ?? 'nespecificat')
            ."\n\nTranscrierea analizei:\n"
            .$analysis->transcript;

        $response = OpenAI::chat()->create([
            'model' => config('scouting.analysis.model'),
            'response_format' => ['type' => 'json_object'],
            'messages' => [
                ['role' => 'system', 'content' => config('scouting.analysis.system_prompt')],
                ['role' => 'user', 'content' => $userMessage],
            ],
        ]);

        $raw = json_decode((string) $response->choices[0]->message->content, true);

        if (! is_array($raw)) {
            throw new RuntimeException('Răspunsul AI nu este JSON valid.');
        }

        $data = $this->normalize($raw);

        $updates = [
            'ai_data' => $data,
            'summary' => $data['summary_short'],
            'status' => Analysis::STATUS_READY,
        ];

        // Dacă băiatul n-a ales jucătorul, încercăm să-l găsim după numele detectat
        if (! $analysis->player_id && $data['player_name']) {
            $player = Player::where('name', $data['player_name'])->first();

            if ($player) {
                $updates['player_id'] = $player->id;

                if (str_starts_with($analysis->title, 'Analiză din ')) {
                    $updates['title'] = 'Analiză: '.$player->name;
                }
            }
        }

        $analysis->update($updates);
    }

    public function failed(?Throwable $exception): void
    {
        Log::error('Analiza AI a eșuat pentru analiza #'.$this->analysis->id, [
            'error' => $exception?->getMessage(),
        ]);

        // Transcrierea rămâne vizibilă; doar raportul AI lipsește
        $this->analysis->update([
            'status' => Analysis::STATUS_READY,
            'error_message' => 'Analiza AI a eșuat: '.mb_substr((string) $exception?->getMessage(), 0, 900),
        ]);
    }

    /** Ne asigurăm că datele au mereu aceeași formă, orice ar răspunde AI-ul */
    private function normalize(array $raw): array
    {
        $text = fn ($value) => is_string($value) && trim($value) !== '' ? trim($value) : null;

        $list = fn ($value) => collect(is_array($value) ? $value : [])
            ->map(fn ($item) => is_string($item) ? trim($item) : null)
            ->filter()
            ->values()
            ->all();

        $potential = is_numeric($raw['potential'] ?? null)
            ? round(min(10, max(1, (float) $raw['potential'])), 1)
            : null;

        $comparisons = collect(is_array($raw['comparisons'] ?? null) ? $raw['comparisons'] : [])
            ->map(fn ($c) => is_array($c) && $text($c['player'] ?? null)
                ? ['player' => $text($c['player']), 'reason' => $text($c['reason'] ?? null)]
                : null)
            ->filter()
            ->values()
            ->all();

        $predictions = collect(is_array($raw['predictions'] ?? null) ? $raw['predictions'] : [])
            ->map(fn ($p) => is_array($p) && $text($p['statement'] ?? null)
                ? [
                    'statement' => $text($p['statement']),
                    'target_year' => is_numeric($p['target_year'] ?? null) ? (int) $p['target_year'] : null,
                ]
                : null)
            ->filter()
            ->values()
            ->all();

        return [
            'player_name' => $text($raw['player_name'] ?? null),
            'summary_short' => $text($raw['summary_short'] ?? null),
            'summary_long' => $text($raw['summary_long'] ?? null),
            'strengths' => $list($raw['strengths'] ?? []),
            'weaknesses' => $list($raw['weaknesses'] ?? []),
            'comparisons' => $comparisons,
            'ideal_role' => $text($raw['ideal_role'] ?? null),
            'ideal_clubs' => $list($raw['ideal_clubs'] ?? []),
            'potential' => $potential,
            'potential_reason' => $text($raw['potential_reason'] ?? null),
            'predictions' => $predictions,
            'tags' => $list($raw['tags'] ?? []),
            'model' => config('scouting.analysis.model'),
            'generated_at' => now()->toIso8601String(),
        ];
    }
}
