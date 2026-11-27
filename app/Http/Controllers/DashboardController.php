<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Prediction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        return view('dashboard', [
            'recent' => $user->analyses()->with('player')->latest()->take(5)->get(),
            'total' => $user->analyses()->count(),
            'playersCount' => Player::count(),
            'predictionStats' => Prediction::statsFor($user->id),
        ]);
    }
}
