<?php

use App\Http\Controllers\Modulos\ADM\ReciboController;
use App\Http\Controllers\Modulos\ModuleDashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'module:finance,read'])
    ->prefix('ADM')
    ->name('ADM.')
    ->group(function () {
        Route::get('/', [ModuleDashboardController::class, 'adm'])->name('dashboard');

        Route::resource('Recibos', ReciboController::class);
    });
