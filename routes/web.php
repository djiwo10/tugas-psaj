<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\KuisController;

/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/

// Landing umum (home)
Route::get('/', function () {
    return view('landing');
});

// Landing Materi
Route::get('/materi/matematika', [MateriController::class, 'landingMatematika'])
     ->name('materi.matematika');

Route::get('/materi/ppkn', [MateriController::class, 'landingPpkn'])
     ->name('materi.ppkn');


/*
|--------------------------------------------------------------------------
| Authenticated User Area
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            abort(403);
        }

        return view('dashboard');
    })->name('dashboard');

    // Materi detail (SETELAH LOGIN)
    Route::get('/materi', [MateriController::class, 'index'])
        ->name('materi.index');

    Route::get('/materi/{materi}', [MateriController::class, 'show'])
        ->name('materi.show');

    // Kuis
    Route::get('/kuis', [KuisController::class, 'index'])
        ->name('kuis.index');

    Route::get('/kuis/{kuis}', [KuisController::class, 'show'])
        ->name('kuis.show');
});

require __DIR__.'/auth.php';
