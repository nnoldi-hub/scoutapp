<?php

namespace App\Http\Controllers;

use App\Models\Analysis;
use App\Models\Prediction;
use App\Models\User;

/**
 * Pagina publică principală (scoutapp.ro).
 * Dacă în .env e setat SCOUTING_FEATURED_SCOUT=username (cu profil public),
 * pagina îl prezintă pe acel scout. Altfel arată varianta generală.
 */
class LandingController extends Controller
{
    public function __invoke()
    {
        $username = config('scouting.featured_scout');

        $scout = $username
            ? User::where('username', $username)->where('profile_public', true)->first()
            : null;

        if (! $scout) {
            return view('welcome', [
                'scout' => null,
                'recent' => $this->recentCommunityAnalyses(),
            ]);
        }

        $publicAnalyses = Analysis::where('user_id', $scout->id)
            ->where('is_public', true)
            ->with('player')
            ->latest()
            ->get();

        $allAnalyses = Analysis::where('user_id', $scout->id);

        return view('welcome', [
            'scout' => $scout,
            'recent' => collect(),
            'reports' => $publicAnalyses->take(6),
            'publicCount' => $publicAnalyses->count(),
            'privateCount' => (clone $allAnalyses)->where('is_public', false)->whereNotNull('transcript')->count(),
            'playersCount' => (clone $allAnalyses)->whereNotNull('player_id')->distinct()->count('player_id'),
            'stats' => Prediction::statsFor($scout->id),
            'predictions' => Prediction::forUser($scout->id)->with('player')
                ->orderByRaw("status = 'pending'")   // întâi cele rezolvate
                ->latest('resolved_at')
                ->latest()
                ->take(6)
                ->get(),
        ]);
    }

    private function recentCommunityAnalyses()
    {
        return Analysis::query()
            ->where('is_public', true)
            ->whereNotNull('summary')
            ->whereHas('user', fn ($q) => $q->where('profile_public', true)->whereNotNull('username'))
            ->with(['user', 'player'])
            ->latest()
            ->take(6)
            ->get();
    }
}
