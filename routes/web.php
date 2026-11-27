<?php

use App\Http\Controllers\AnalysisController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'recent' => auth()->user()->analyses()->latest()->take(5)->get(),
        'total' => auth()->user()->analyses()->count(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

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
    Route::delete('/analize/{analysis}', [AnalysisController::class, 'destroy'])->name('analyses.destroy');
});

require __DIR__.'/auth.php';
