<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PayrollController;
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
