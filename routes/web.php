<?php

use App\Http\Controllers\AccessRequestController;
use App\Http\Controllers\AnalysisController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PredictionController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScoutProfileController;
use Illuminate\Support\Facades\Route;

// Pagina publică de prezentare
Route::get('/', LandingController::class)->name('home');
Route::post('/cere-acces', [AccessRequestController::class, 'store'])
    ->middleware('throttle:5,60')   // max. 5 cereri pe oră de la același IP
    ->name('access-requests.store');

// Etapa 6 - Profil public de scout (fără login)
Route::get('/scout/{username}', [ScoutProfileController::class, 'show'])->name('scout.show');
Route::get('/scout/{username}/analiza/{analysis}', [ScoutProfileController::class, 'analysis'])->name('scout.analysis');
Route::get('/scout/{username}/analiza/{analysis}/audio', [ScoutProfileController::class, 'audio'])->name('scout.audio');

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Etapa 1 - Analize audio
    Route::get('/analize', [AnalysisController::class, 'index'])->name('analyses.index');
    Route::get('/analize/inregistreaza', [AnalysisController::class, 'create'])->name('analyses.create');
    Route::post('/analize', [AnalysisController::class, 'store'])->name('analyses.store');
    Route::get('/analize/{analysis}', [AnalysisController::class, 'show'])->name('analyses.show');
    Route::get('/analize/{analysis}/audio', [AnalysisController::class, 'audio'])->name('analyses.audio');

    // Etapa 2 - Transcriere
    Route::get('/analize/{analysis}/status', [AnalysisController::class, 'status'])->name('analyses.status');
    Route::post('/analize/{analysis}/transcrie', [AnalysisController::class, 'transcribe'])->name('analyses.transcribe');
    Route::patch('/analize/{analysis}', [AnalysisController::class, 'update'])->name('analyses.update');

    // Etapa 4 - AI Scout
    Route::post('/analize/{analysis}/analizeaza', [AnalysisController::class, 'analyze'])->name('analyses.analyze');
    Route::post('/analize/{analysis}/jucator-detectat', [AnalysisController::class, 'linkDetectedPlayer'])->name('analyses.link-player');

    // Etapa 6 - Setări profil scout + publicare analize
    Route::get('/profil-scout', [ScoutProfileController::class, 'edit'])->name('scout.edit');
    Route::patch('/profil-scout', [ScoutProfileController::class, 'update'])->name('scout.update');
    Route::post('/analize/{analysis}/vizibilitate', [AnalysisController::class, 'toggleVisibility'])->name('analyses.visibility');

    // Solicitări de acces primite de pe pagina principală
    Route::get('/solicitari', [AccessRequestController::class, 'index'])->name('access-requests.index');
    Route::patch('/solicitari/{accessRequest}', [AccessRequestController::class, 'update'])->name('access-requests.update');

    // Etapa 5 - Predicții
    Route::get('/predictii', [PredictionController::class, 'index'])->name('predictions.index');
    Route::post('/predictii', [PredictionController::class, 'store'])->name('predictions.store');
    Route::patch('/predictii/{prediction}', [PredictionController::class, 'update'])->name('predictions.update');
    Route::post('/predictii/{prediction}/rezolva', [PredictionController::class, 'resolve'])->name('predictions.resolve');
    Route::post('/predictii/{prediction}/redeschide', [PredictionController::class, 'reopen'])->name('predictions.reopen');
    Route::delete('/predictii/{prediction}', [PredictionController::class, 'destroy'])->name('predictions.destroy');

    // Etapa 3 - Jucători (ruta /cauta trebuie să fie înaintea celei cu {player})
    Route::get('/jucatori', [PlayerController::class, 'index'])->name('players.index');
    Route::get('/jucatori/cauta', [PlayerController::class, 'search'])->name('players.search');
    Route::get('/jucatori/adauga', [PlayerController::class, 'create'])->name('players.create');
    Route::post('/jucatori', [PlayerController::class, 'store'])->name('players.store');
    Route::get('/jucatori/{player}', [PlayerController::class, 'show'])->name('players.show');
    Route::get('/jucatori/{player}/editeaza', [PlayerController::class, 'edit'])->name('players.edit');
    Route::patch('/jucatori/{player}', [PlayerController::class, 'update'])->name('players.update');
    Route::delete('/analize/{analysis}', [AnalysisController::class, 'destroy'])->name('analyses.destroy');
});

require __DIR__.'/auth.php';

// Înregistrarea e închisă (vezi config/scouting.php → registration_open).
// Rutele de mai jos o înlocuiesc pe cea din auth.php: /register răspunde „pagina nu există”.
if (! config('scouting.registration_open')) {
    Route::get('register', fn () => abort(404))->middleware('guest');
    Route::post('register', fn () => abort(404))->middleware('guest');
}
