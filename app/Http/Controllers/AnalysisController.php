<?php

namespace App\Http\Controllers;

use App\Jobs\AnalyzeTranscriptJob;
use App\Jobs\TranscribeAnalysisJob;
use App\Models\Analysis;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AnalysisController extends Controller
{
    /** Lista analizelor utilizatorului logat */
    public function index(Request $request)
    {
        $analyses = $request->user()->analyses()->with('player')->latest()->paginate(20);

        return view('analyses.index', compact('analyses'));
    }

    /** Pagina cu butonul REC */
    public function create(Request $request)
    {
        // Jucător preselectat când vii de pe fișa lui (?player=ID)
        $player = $request->filled('player') ? Player::find($request->integer('player')) : null;

        return view('analyses.create', compact('player'));
    }

    /** Primește fișierul audio trimis din browser și pornește transcrierea */
    public function store(Request $request)
    {
        $request->validate([
            'title' => ['nullable', 'string', 'max:150'],
            'player_id' => ['nullable', 'integer', 'exists:players,id'],
            'duration_seconds' => ['nullable', 'integer', 'min:0', 'max:3600'],
            'audio' => [
                'required',
                'file',
                'max:20480', // 20 MB
                'mimetypes:audio/webm,video/webm,audio/ogg,video/ogg,audio/mp4,video/mp4,audio/x-m4a,audio/aac,audio/mpeg,audio/wav,audio/x-wav',
            ],
        ]);

        $file = $request->file('audio');

        $path = $file->storeAs(
            'analyses/'.$request->user()->id,
            Str::uuid().'.'.$this->extensionFor($file),
            'local' // disc privat: storage/app/private
        );

        $player = $request->filled('player_id') ? Player::find($request->integer('player_id')) : null;

        $analysis = $request->user()->analyses()->create([
            'player_id' => $player?->id,
            'title' => match (true) {
                $request->filled('title') => $request->input('title'),
                $player !== null => 'Analiză: '.$player->name,
                default => 'Analiză din '.now()->format('d.m.Y H:i'),
            },
            'audio_path' => $path,
            'audio_mime' => $file->getMimeType(),
            'duration_seconds' => $request->integer('duration_seconds') ?: null,
            'status' => Analysis::STATUS_UPLOADED,
        ]);

        // Etapa 2: transcrierea rulează în fundal (queue)
        TranscribeAnalysisJob::dispatch($analysis);

        return response()->json([
            'redirect' => route('analyses.show', $analysis),
        ]);
    }

    /** Pagina unei analize (player audio + transcriere) */
    public function show(Request $request, Analysis $analysis)
    {
        $this->ensureOwner($request, $analysis);

        $analysis->load('player');
        $players = Player::orderBy('name')->get(['id', 'name']);

        return view('analyses.show', compact('analysis', 'players'));
    }

    /** Status în JSON — pagina îl verifică la câteva secunde cât timp se transcrie */
    public function status(Request $request, Analysis $analysis)
    {
        $this->ensureOwner($request, $analysis);

        return response()->json([
            'status' => $analysis->status,
            'label' => $analysis->statusLabel(),
            'processing' => $analysis->isProcessing(),
        ]);
    }

    /** Repornește transcrierea (după o eroare sau pentru înregistrări vechi) */
    public function transcribe(Request $request, Analysis $analysis)
    {
        $this->ensureOwner($request, $analysis);

        $analysis->update(['status' => Analysis::STATUS_UPLOADED, 'error_message' => null]);
        TranscribeAnalysisJob::dispatch($analysis);

        return redirect()->route('analyses.show', $analysis)->with('status', 'Transcrierea a pornit.');
    }

    /** Etapa 4: (re)generează raportul AI din transcriere */
    public function analyze(Request $request, Analysis $analysis)
    {
        $this->ensureOwner($request, $analysis);
        abort_if(blank($analysis->transcript), 422, 'Analiza nu are încă transcriere.');

        $analysis->update(['status' => Analysis::STATUS_ANALYZING, 'error_message' => null]);
        AnalyzeTranscriptJob::dispatch($analysis);

        return redirect()->route('analyses.show', $analysis)->with('status', 'AI Scout analizează din nou.');
    }

    /** Etapa 4: creează (sau găsește) jucătorul detectat de AI și îl leagă de analiză */
    public function linkDetectedPlayer(Request $request, Analysis $analysis)
    {
        $this->ensureOwner($request, $analysis);

        $name = trim((string) data_get($analysis->ai_data, 'player_name'));
        abort_if($name === '', 422, 'AI-ul nu a detectat niciun jucător.');

        $player = Player::where('name', $name)->first()
            ?? Player::create(['name' => $name, 'created_by' => $request->user()->id]);

        $analysis->update([
            'player_id' => $player->id,
            'title' => str_starts_with($analysis->title, 'Analiză din ') ? 'Analiză: '.$player->name : $analysis->title,
        ]);

        return redirect()->route('analyses.show', $analysis)->with('status', $player->name.' a fost legat de această analiză.');
    }

    /** Etapa 6: publică / ascunde analiza pe profilul public */
    public function toggleVisibility(Request $request, Analysis $analysis)
    {
        $this->ensureOwner($request, $analysis);

        $analysis->update(['is_public' => ! $analysis->is_public]);

        $message = $analysis->is_public
            ? '🌍 Analiza este acum publică pe profilul tău.'
            : '🔒 Analiza este din nou privată.';

        if ($analysis->is_public && ! $request->user()->profile_public) {
            $message .= ' Atenție: profilul tău de scout e încă privat. Îl activezi din „Profil scout”.';
        }

        return redirect()->route('analyses.show', $analysis)->with('status', $message);
    }

    /** Salvează corecturile făcute manual în transcriere (și titlul) */
    public function update(Request $request, Analysis $analysis)
    {
        $this->ensureOwner($request, $analysis);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'player_id' => ['nullable', 'integer', 'exists:players,id'],
            'transcript' => ['nullable', 'string', 'max:100000'],
        ]);

        $analysis->update($data);

        return redirect()->route('analyses.show', $analysis)->with('status', 'Modificările au fost salvate.');
    }

    /** Servește fișierul audio (suportă derulare / Range requests) */
    public function audio(Request $request, Analysis $analysis)
    {
        $this->ensureOwner($request, $analysis);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($analysis->audio_path), 404);

        return response()->file($disk->path($analysis->audio_path), [
            'Content-Type' => $analysis->audio_mime ?: 'audio/webm',
        ]);
    }

    /** Șterge analiza și fișierul audio */
    public function destroy(Request $request, Analysis $analysis)
    {
        $this->ensureOwner($request, $analysis);

        Storage::disk('local')->delete($analysis->audio_path);
        $analysis->delete();

        return redirect()->route('analyses.index')->with('status', 'Analiza a fost ștearsă.');
    }

    private function ensureOwner(Request $request, Analysis $analysis): void
    {
        abort_unless((int) $analysis->user_id === (int) $request->user()->id, 403);
    }

    /** Extensie sigură, recunoscută de API-ul de transcriere */
    private function extensionFor(UploadedFile $file): string
    {
        $mime = (string) $file->getMimeType();

        return match (true) {
            str_contains($mime, 'webm') => 'webm',
            str_contains($mime, 'ogg') => 'ogg',
            str_contains($mime, 'mp4'), str_contains($mime, 'm4a') => 'mp4',
            str_contains($mime, 'mpeg') => 'mp3',
            str_contains($mime, 'wav') => 'wav',
            default => 'webm',
        };
    }
}
