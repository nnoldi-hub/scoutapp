<?php

namespace App\Http\Controllers;

use App\Models\Analysis;
use App\Models\Prediction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Etapa 6 - Profilul public de scout: /scout/{username}
 */
class ScoutProfileController extends Controller
{
    /** Nume rezervate, ca să nu se suprapună cu pagini ale aplicației */
    private const RESERVED = ['admin', 'scout', 'scoutpro', 'login', 'register', 'dashboard', 'profil', 'api', 'analize', 'jucatori', 'predictii'];

    /* ================= Setări (doar utilizatorul logat) ================= */

    public function edit(Request $request)
    {
        $user = $request->user();

        return view('scout.edit', [
            'user' => $user,
            'suggestedUsername' => $user->username ?: $this->suggestUsername($user),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'username' => [
                'required', 'string', 'min:3', 'max:30', 'regex:/^[a-z0-9_-]+$/',
                Rule::notIn(self::RESERVED),
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'bio' => ['nullable', 'string', 'max:500'],
            'profile_public' => ['nullable', 'boolean'],
        ], [
            'username.regex' => 'Folosește doar litere mici, cifre, „-” și „_” (fără spații sau diacritice).',
            'username.not_in' => 'Numele acesta este rezervat. Alege altul.',
            'username.unique' => 'Numele acesta este deja folosit.',
        ]);

        // forceFill: nu depindem de $fillable din modelul User
        $user->forceFill([
            'username' => $data['username'],
            'bio' => $data['bio'] ?? null,
            'profile_public' => $request->boolean('profile_public'),
        ])->save();

        return redirect()->route('scout.edit')->with('status', 'Profilul de scout a fost salvat.');
    }

    /* ================= Pagini publice (fără login) ================= */

    public function show(string $username)
    {
        $scout = $this->findPublicScout($username);

        $analyses = Analysis::where('user_id', $scout->id)
            ->where('is_public', true)
            ->with('player')
            ->latest()
            ->get();

        $predictions = Prediction::forUser($scout->id)->with('player')->latest()->limit(30)->get();

        return view('scout.show', [
            'scout' => $scout,
            'analyses' => $analyses,
            'predictions' => $predictions,
            'stats' => Prediction::statsFor($scout->id),
            'playersCount' => $analyses->pluck('player_id')->filter()->unique()->count(),
        ]);
    }

    public function analysis(string $username, Analysis $analysis)
    {
        $scout = $this->findPublicScout($username);
        $this->ensurePublicAnalysis($scout, $analysis);

        $analysis->load('player');

        return view('scout.analysis', compact('scout', 'analysis'));
    }

    public function audio(string $username, Analysis $analysis)
    {
        $scout = $this->findPublicScout($username);
        $this->ensurePublicAnalysis($scout, $analysis);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($analysis->audio_path), 404);

        return response()->file($disk->path($analysis->audio_path), [
            'Content-Type' => $analysis->audio_mime ?: 'audio/webm',
        ]);
    }

    /* ================= Ajutoare ================= */

    private function findPublicScout(string $username): User
    {
        $scout = User::where('username', $username)->first();

        // Profilul privat arată ca și cum n-ar exista (excepție: proprietarul, ca să-l poată previzualiza)
        abort_unless(
            $scout && ($scout->profile_public || (int) auth()->id() === (int) $scout->id),
            404
        );

        return $scout;
    }

    private function ensurePublicAnalysis(User $scout, Analysis $analysis): void
    {
        abort_unless(
            (int) $analysis->user_id === (int) $scout->id
            && ($analysis->is_public || (int) auth()->id() === (int) $scout->id),
            404
        );
    }

    private function suggestUsername(User $user): string
    {
        $base = Str::of($user->name)->ascii()->lower()->replaceMatches('/[^a-z0-9]+/', '')->limit(20, '')->value() ?: 'scout';
        $candidate = $base;
        $i = 2;

        while (in_array($candidate, self::RESERVED, true) || User::where('username', $candidate)->exists()) {
            $candidate = $base.$i++;
        }

        return $candidate;
    }
}
