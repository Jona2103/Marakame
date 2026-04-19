<?php

use App\Http\Controllers\Modulos\MED\SignosVitalesController;
use App\Http\Controllers\Modulos\ModuleDashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'module:medical,read'])
    ->prefix('MED')
    ->name('MED.')
    ->group(function () {
        Route::get('/', [ModuleDashboardController::class, 'med'])->name('dashboard');

        Route::resource('SignosVitales', SignosVitalesController::class)
            ->only(['index', 'create', 'store', 'show']);
    });
