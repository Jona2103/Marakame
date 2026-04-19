<?php

use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EvolutionNoteController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\TherapySessionController;
use App\Http\Controllers\TreatmentPlanController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\VitalSignController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PayrollController;
// ── Public ───────────────────────────────────────────────
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return view('auth.login', ['initialMode' => 'login']);
});

// ── Dashboard (todos los roles autenticados) ─────────────
Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ── Profile (Breeze default) ─────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ══════════════════════════════════════════════════════════
// MÓDULOS PROTEGIDOS POR RBAC
// ══════════════════════════════════════════════════════════

// ── Pacientes (compartido: admisiones + clínica) ─────────
Route::middleware(['auth'])->group(function () {
    Route::resource('patients', PatientController::class);
});

// ── Admisiones ───────────────────────────────────────────
Route::middleware(['auth', 'module:admissions,read'])->group(function () {
    Route::resource('admissions', AdmissionController::class);
});

// ── Clínica ──────────────────────────────────────────────
Route::middleware(['auth', 'module:clinical,read'])->group(function () {
    Route::resource('sessions', TherapySessionController::class);
    Route::resource('plans', TreatmentPlanController::class);
    Route::post('plans/{plan}/approve', [TreatmentPlanController::class, 'approve'])->name('plans.approve');
    Route::resource('notes', EvolutionNoteController::class)->except(['destroy']);
    Route::post('notes/{note}/sign', [EvolutionNoteController::class, 'sign'])->name('notes.sign');
});

// ── Médico ───────────────────────────────────────────────
Route::middleware(['auth', 'module:medical,read'])->group(function () {
    Route::resource('vitals', VitalSignController::class)->only(['index', 'create', 'store', 'show']);
});

// ── Finanzas ─────────────────────────────────────────────
Route::middleware(['auth', 'module:finance,read'])->group(function () {
    Route::resource('receipts', ReceiptController::class);
    Route::resource('payroll', PayrollController::class);
});

// ── Dirección ────────────────────────────────────────────
Route::middleware(['auth', 'module:management,full'])->group(function () {
    Route::resource('users', UserManagementController::class);
});

require __DIR__.'/auth.php';
