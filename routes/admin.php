
<?php

use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\OrangtuaController;
use App\Http\Controllers\Admin\KelasController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // =====================================================
        // PENGGUNA
        // =====================================================

        Route::get('/pengguna', [PenggunaController::class, 'index'])
            ->name('pengguna');

        // =====================================================
        // DASHBOARD
        // =====================================================

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // =====================================================
        // GURU
        // =====================================================

        Route::resource('guru', GuruController::class);

        // =====================================================
        // SISWA / MURID
        // =====================================================

        Route::prefix('siswa')->name('siswa.')->group(function () {

            Route::get('/template', [SiswaController::class, 'template'])
                ->name('template');

            Route::post('/import', [SiswaController::class, 'import'])
                ->name('import');

            Route::get('/export', [SiswaController::class, 'export'])
                ->name('export');
        });

        Route::resource('siswa', SiswaController::class);

        // =====================================================
        // ORANG TUA
        // =====================================================

        Route::resource('orangtua', OrangtuaController::class);

        // =====================================================
        // KELAS
        // =====================================================

        Route::resource('kelas', KelasController::class);
    });
