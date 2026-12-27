<?php

use App\Http\Controllers\Siswa\BangunPagiController;
use App\Http\Controllers\Siswa\BeribadahController;
use App\Http\Controllers\Siswa\BermasyarakatController;
use App\Http\Controllers\Siswa\BerolahragaController;
use App\Http\Controllers\Siswa\KebiasaanBelajarController;
use App\Http\Controllers\Siswa\MakanSehatDanBergiziController;
use App\Http\Controllers\Siswa\TidurLebihAwalController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('siswa.dashboard');
        })->name('dashboard');

        Route::get('/bangunpagi', function () {
            return view('siswa.bangunpagi');
        })->name('bangunpagi');

        Route::get('/beribadah', function () {
            return view('siswa.beribadah');
        })->name('beribadah');

        Route::get('/berolahraga', function () {
            return view('siswa.berolahraga');
        })->name('berolahraga');

        Route::get('/makansehatdanbergizi', function () {
            return view('siswa.makansehatdanbergizi');
        })->name('makansehatdanbergizi');

        Route::get('/kebiasaanbelajar', function () {
            return view('siswa.kebiasaanbelajar');
        })->name('kebiasaanbelajar');

        Route::get('/bermasyarakat', function () {
            return view('siswa.bermasyarakat');
        })->name('bermasyarakat');

        Route::get('/tidurlebihawal', function () {
            return view('siswa.tidurlebihawal');
        })->name('tidurlebihawal');

        // =======================================
        // Jurnal Bangun Pagi
        Route::get('/rekapbangunpagi', [BangunPagiController::class, 'index'])
            ->name('rekapbangunpagi');

        Route::post('/BangunPagi', [BangunPagiController::class, 'store'])
            ->name('BangunPagi.store');

        Route::delete('/BangunPagi/{id}', [BangunPagiController::class, 'destroy'])
            ->name('BangunPagi.destroy');

        // =======================================
        // Halaman rekap ibadah
        Route::get('/rekapberibadah', [BeribadahController::class, 'index'])
            ->name('rekapberibadah');

        // Simpan jurnal ibadah
        Route::post('/beribadah', [BeribadahController::class, 'store'])
            ->name('beribadah.store');

        // Hapus jurnal ibadah
        Route::delete('/beribadah/{id}', [BeribadahController::class, 'destroy'])
            ->name('beribadah.destroy');

        // Update jurnal ibadah
        Route::put('/beribadah/{id}', [BeribadahController::class, 'update'])
            ->name('beribadah.update');
        // =======================================

        // Halaman rekap jurnal berolahraga
        Route::get('/rekapberolahraga', [BerolahragaController::class, 'index'])
            ->name('rekapberolahraga');

        // Simpan jurnal berolahraga
        Route::post('/berolahraga', [BerolahragaController::class, 'store'])
            ->name('berolahraga.store');

        // Hapus jurnal berolahraga
        Route::delete('/berolahraga/{id}', [BerolahragaController::class, 'destroy'])
            ->name('berolahraga.destroy');
        // ======================================

        // ======================================
        // Makan Sehat dan Bergizi

        Route::get('/rekapmakansehatdanbergizi', [
            MakanSehatDanBergiziController::class,
            'index'
        ])->name('rekapmakansehatdanbergizi');

        Route::post('/MakanSehatDanBergizi', [
            MakanSehatDanBergiziController::class,
            'store'
        ])->name('makansehatdanbergizi.store');

        Route::delete('/MakanSehatDanBergizi/{id}', [
            MakanSehatDanBergiziController::class,
            'destroy'
        ])->name('makansehatdanbergizi.destroy');
        // ======================================

        Route::get('/rekapkebiasaanbelajar', [
            KebiasaanBelajarController::class,
            'index'
        ])->name('rekapkebiasaanbelajar');

        Route::post('/kebiasaanbelajar', [
            KebiasaanBelajarController::class,
            'store'
        ])->name('kebiasaanbelajar.store');

        Route::delete('/kebiasaanbelajar/{id}', [
            KebiasaanBelajarController::class,
            'destroy'
        ])->name('kebiasaanbelajar.destroy');
        // ======================================

        // Menampilkan rekap jurnal Bermasyarakat
        Route::get('/rekapbermasyarakat', [
            BermasyarakatController::class,
            'index'
        ])->name('rekapbermasyarakat');

        Route::post('/bermasyarakat', [
            BermasyarakatController::class,
            'store'
        ])->name('bermasyarakat.store');

        Route::delete('/bermasyarakat/{id}', [
            BermasyarakatController::class,
            'destroy'
        ])->name('bermasyarakat.destroy');
        // ======================================
        Route::get('/rekaptidurlebihawal', [
            TidurLebihAwalController::class,
            'index'
        ])->name('rekaptidurlebihawal');

        Route::post('/tidurlebihawal', [
            TidurLebihAwalController::class,
            'store'
        ])->name('tidurlebihawal.store');

        Route::delete('/tidurlebihawal/{id}', [
            TidurLebihAwalController::class,
            'destroy'
        ])->name('tidurlebihawal.destroy');
    });
