
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrangTua\DashboardController;
use App\Http\Controllers\OrangTua\CetakJurnalController;

Route::middleware(['auth', 'role:orang_tua'])
    ->prefix('orangtua')
    ->name('orangtua.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [
            DashboardController::class,
            'index'
        ])->name('dashboard');

        // Cetak Jurnal 7 KAIH
        Route::get('/cetakjurnal', [
            CetakJurnalController::class,
            'index'
        ])->name('cetakjurnal');
    });
