<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\KuisController;

/*
|--------------------------------------------------------------------------
| Landing Page (Public)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('landing');
});

/*
|--------------------------------------------------------------------------
| Authenticated User Area
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        // proteksi: admin tidak boleh masuk dashboard user
        if (auth()->user()->role === 'admin') {
            abort(403);
        }

        return view('dashboard');
    })->name('dashboard');

    Route::get('/materi', [MateriController::class, 'index']);
    Route::get('/materi/{materi}', [MateriController::class, 'show']);

    Route::get('/kuis', [KuisController::class, 'index']);
    Route::get('/kuis/{kuis}', [KuisController::class, 'show']);
});


require __DIR__.'/auth.php';
