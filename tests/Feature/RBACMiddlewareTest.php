<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RBACMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    // ── Unauthenticated access ──────────────────────────────

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('ads.pacientes.index'))->assertRedirect(route('login'));
        $this->get(route('ads.admisiones.index'))->assertRedirect(route('login'));
    }

    // ── Dashboard access (any authenticated role) ───────────

    public function test_any_role_can_access_dashboard(): void
    {
        $roles = ['director', 'doctor', 'psychologist', 'nurse', 'receptionist', 'finance', 'admin'];

        foreach ($roles as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->actingAs($user)->get(route('dashboard'))->assertOk();
        }
    }

    // ── Admissions module ────────────────────────────────────

    public function test_director_can_access_admissions(): void
    {
        $user = User::factory()->director()->create();
        $this->actingAs($user)->get(route('ads.admisiones.index'))->assertOk();
    }

    public function test_receptionist_can_access_admissions(): void
    {
        $user = User::factory()->receptionist()->create();
        $this->actingAs($user)->get(route('ads.admisiones.index'))->assertOk();
    }

    public function test_nurse_cannot_access_admissions(): void
    {
        $user = User::factory()->nurse()->create();
        $this->actingAs($user)->get(route('ads.admisiones.index'))->assertForbidden();
    }

    // ── Clinical module ──────────────────────────────────────

    public function test_doctor_can_access_sessions(): void
    {
        $user = User::factory()->doctor()->create();
        $this->actingAs($user)->get(route('cli.sesiones.index'))->assertOk();
    }

    public function test_psychologist_can_access_notes(): void
    {
        $user = User::factory()->psychologist()->create();
        $this->actingAs($user)->get(route('cli.notas.index'))->assertOk();
    }

    public function test_receptionist_cannot_access_clinical(): void
    {
        $user = User::factory()->receptionist()->create();
        $this->actingAs($user)->get(route('cli.sesiones.index'))->assertForbidden();
        $this->actingAs($user)->get(route('cli.notas.index'))->assertForbidden();
        $this->actingAs($user)->get(route('cli.planes.index'))->assertForbidden();
    }

    // ── Medical module ───────────────────────────────────────

    public function test_nurse_can_access_vitals(): void
    {
        $user = User::factory()->nurse()->create();
        $this->actingAs($user)->get(route('med.signos-vitales.index'))->assertOk();
    }

    public function test_finance_cannot_access_vitals(): void
    {
        $user = User::factory()->finance()->create();
        $this->actingAs($user)->get(route('med.signos-vitales.index'))->assertForbidden();
    }

    // ── Finance module ───────────────────────────────────────

    public function test_finance_can_access_receipts(): void
    {
        $user = User::factory()->finance()->create();
        $this->actingAs($user)->get(route('adm.recibos.index'))->assertOk();
    }

    public function test_nurse_cannot_access_receipts(): void
    {
        $user = User::factory()->nurse()->create();
        $this->actingAs($user)->get(route('adm.recibos.index'))->assertForbidden();
    }

    // ── Management module (full access required) ─────────────

    public function test_director_can_access_users(): void
    {
        $user = User::factory()->director()->create();
        $this->actingAs($user)->get(route('dir.usuarios.index'))->assertOk();
    }

    public function test_doctor_cannot_access_user_management(): void
    {
        $user = User::factory()->doctor()->create();
        $this->actingAs($user)->get(route('dir.usuarios.index'))->assertForbidden();
    }

    public function test_receptionist_cannot_access_user_management(): void
    {
        $user = User::factory()->receptionist()->create();
        $this->actingAs($user)->get(route('dir.usuarios.index'))->assertForbidden();
    }
}
