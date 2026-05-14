<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Modulos\Shared\RequisicionController as SharedRequisicionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
// ── Public ───────────────────────────────────────────────
Route::get('/', function () {
    if (Auth::check()) {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        return redirect()->route($user->homeRoute());
    }

    return view('auth.login', ['initialMode' => 'login']);
});

Route::prefix('Marakame')->group(function () {
    // ── Inicio protegido ─────────────────────────────────
    Route::get('/', function () {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        return redirect()->route($user->homeRoute());
    })->middleware(['auth', 'verified'])->name('app.home');

    // ── Dashboard general (todos los roles autenticados) ─
    Route::get('/dashboard', DashboardController::class)
        ->middleware(['auth', 'verified'])
        ->name('dashboard');

    // ── Profile (Breeze default) ─────────────────────────
    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    // ── Requisiciones unificadas (cualquier usuario autenticado) ──
    Route::middleware('auth')->group(function () {
        Route::resource('Requisiciones', SharedRequisicionController::class)
            ->only(['index', 'create', 'store', 'show', 'destroy'])
            ->parameters(['Requisiciones' => 'requisicion']);
        Route::post('Requisiciones/{requisicion}/aprobar', [SharedRequisicionController::class, 'approve'])
            ->name('Requisiciones.approve');
        Route::post('Requisiciones/{requisicion}/aprobar-admin', [SharedRequisicionController::class, 'approveAdmin'])
            ->name('Requisiciones.approveAdmin');
        Route::post('Requisiciones/{requisicion}/aprobar-jefa-adm', [SharedRequisicionController::class, 'approveJefaAdm'])
            ->name('Requisiciones.approveJefaAdm');
        Route::post('Requisiciones/{requisicion}/aprobar-direccion', [SharedRequisicionController::class, 'approveDireccion'])
            ->name('Requisiciones.approveDireccion');
        Route::post('Requisiciones/{requisicion}/rechazar', [SharedRequisicionController::class, 'reject'])
            ->name('Requisiciones.reject');
        Route::get('Requisiciones/{requisicion}/imprimir', [SharedRequisicionController::class, 'print'])
            ->name('Requisiciones.print');
        Route::post('Requisiciones/suministros/quick-store', [SharedRequisicionController::class, 'quickStoreSuministro'])
            ->name('Requisiciones.Suministros.quickStore');
    });

    // ══════════════════════════════════════════════════════
    // MÓDULOS PROTEGIDOS POR RBAC
    // ══════════════════════════════════════════════════════
    require __DIR__.'/modulos/ads.php';
    require __DIR__.'/modulos/cli.php';
    require __DIR__.'/modulos/med.php';
    require __DIR__.'/modulos/adm.php';
    require __DIR__.'/modulos/dir.php';
});

require __DIR__.'/auth.php';
