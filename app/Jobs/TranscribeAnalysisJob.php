<?php

namespace App\Jobs;

use App\Models\Analysis;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use OpenAI\Laravel\Facades\OpenAI;
use RuntimeException;
use Throwable;

class TranscribeAnalysisJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 2;

    public int $timeout = 300;

    /** Formate acceptate de API-ul de transcriere */
    private const SUPPORTED = ['webm', 'mp4', 'm4a', 'mp3', 'mpeg', 'mpga', 'ogg', 'wav', 'flac'];

    public function __construct(public Analysis $analysis)
    {
    }

    public function handle(): void
    {
        $analysis = $this->analysis;

        $analysis->update([
            'status' => Analysis::STATUS_TRANSCRIBING,
            'error_message' => null,
        ]);

        $disk = Storage::disk('local');

        if (! $disk->exists($analysis->audio_path)) {
            throw new RuntimeException('Fișierul audio nu există pe disc.');
        }

        $this->fixExtensionIfNeeded($analysis);

        $stream = fopen($disk->path($analysis->audio_path), 'r');

        try {
            $response = OpenAI::audio()->transcribe([
                'model' => config('scouting.transcription.model'),
                'file' => $stream,
                'language' => config('scouting.transcription.language'),
                'prompt' => config('scouting.transcription.prompt'),
            ]);
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }

        $analysis->update([
            'transcript' => trim($response->text),
            'status' => Analysis::STATUS_ANALYZING,
            'transcribed_at' => now(),
        ]);

        // Etapa 4: AI Scout structurează analiza
        AnalyzeTranscriptJob::dispatch($analysis);
    }

    public function failed(?Throwable $exception): void
    {
        Log::error('Transcriere eșuată pentru analiza #'.$this->analysis->id, [
            'error' => $exception?->getMessage(),
        ]);

        $this->analysis->update([
            'status' => Analysis::STATUS_FAILED,
            'error_message' => mb_substr((string) $exception?->getMessage(), 0, 1000),
        ]);
    }

    /**
     * Unele browsere salvează fișierul ca .weba sau fără extensie;
     * API-ul îl recunoaște după extensie, așa că îl redenumim în .webm.
     */
    private function fixExtensionIfNeeded(Analysis $analysis): void
    {
        $extension = strtolower(pathinfo($analysis->audio_path, PATHINFO_EXTENSION));

        if (in_array($extension, self::SUPPORTED, true)) {
            return;
        }

        $newPath = preg_replace('/\.[^.\/]*$/', '', $analysis->audio_path).'.webm';
        Storage::disk('local')->move($analysis->audio_path, $newPath);
        $analysis->update(['audio_path' => $newPath]);
    }
}
