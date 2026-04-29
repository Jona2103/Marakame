<?php

use App\Http\Controllers\Modulos\DIR\UsuarioController;
use App\Http\Controllers\Modulos\ModuleDashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'permission:management,read'])
    ->prefix('DIR')
    ->name('DIR.')
    ->group(function () {
        Route::get('/', [ModuleDashboardController::class, 'dir'])->name('dashboard');

        Route::resource('Usuarios', UsuarioController::class);
    });
