<?php

use App\Http\Controllers\Modulos\DIR\UsuarioController;
use App\Http\Controllers\Modulos\ModuleDashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'permission:management,read'])
    ->prefix('DIR')
    ->name('DIR.')
    ->group(function () {
        Route::get('/', [\App\Http\Controllers\Modulos\DIR\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('Usuarios', UsuarioController::class)->only(['index', 'show']);
        Route::resource('Usuarios', UsuarioController::class)
            ->except(['index', 'show'])
            ->middleware('role:director_admin,admin');
        Route::get('/logs', [\App\Http\Controllers\Modulos\DIR\AuditLogController::class, 'index'])->name('logs.index');
    });
