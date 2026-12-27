<?php

use App\Http\Controllers\Guru\DashboardController;
use App\Http\Controllers\Guru\VerifikasiJurnalController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {

        Route::get('/dashboard', [
            DashboardController::class,
            'index'
        ])->name('dashboard');

        Route::get('/bangunpagi', function () {
            return view('guru.verifikasibangunpagi');
        })->name('verifikasibangunpagi');

        Route::get('/beribadah', function () {
            return view('guru.verifikasiberibadah');
        })->name('verifikasiberibadah');

        Route::get('/berolahraga', function () {
            return view('guru.verifikasiberolahraga');
        })->name('verifikasiberolahraga');

        Route::get('/makansehatdanbergizi', function () {
            return view('guru.verifikasimakansehatdanbergizi');
        })->name('verifikasimakansehatdanbergizi');

        Route::get('/kebiasaanbelajar', function () {
            return view('guru.verifikasikebiasaanbelajar');
        })->name('verifikasikebiasaanbelajar');

        Route::get('/bermasyarakat', function () {
            return view('guru.verifikasibermasyarakat');
        })->name('verifikasibermasyarakat');

        Route::get('/tidurlebihawal', function () {
            return view('guru.verifikasitidurlebihawal');
        })->name('verifikasitidurlebihawal');

        // Route::get('/verifikasijurnal', function () {
        //     return view('guru.verifikasijurnal');
        // })->name('verifikasijurnal');

        // ========================================
        Route::get('/verifikasijurnal', [
            VerifikasiJurnalController::class,
            'index'
        ])->name('verifikasijurnal');

        Route::patch('/verifikasijurnal/{id}', [
            VerifikasiJurnalController::class,
            'update'
        ])->name('verifikasi.update');
    });
