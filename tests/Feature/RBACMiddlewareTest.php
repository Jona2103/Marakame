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
        $this->get(route('patients.index'))->assertRedirect(route('login'));
        $this->get(route('admissions.index'))->assertRedirect(route('login'));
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
        $this->actingAs($user)->get(route('admissions.index'))->assertOk();
    }

    public function test_receptionist_can_access_admissions(): void
    {
        $user = User::factory()->receptionist()->create();
        $this->actingAs($user)->get(route('admissions.index'))->assertOk();
    }

    public function test_nurse_cannot_access_admissions(): void
    {
        $user = User::factory()->nurse()->create();
        $this->actingAs($user)->get(route('admissions.index'))->assertForbidden();
    }

    // ── Clinical module ──────────────────────────────────────

    public function test_doctor_can_access_sessions(): void
    {
        $user = User::factory()->doctor()->create();
        $this->actingAs($user)->get(route('sessions.index'))->assertOk();
    }

    public function test_psychologist_can_access_notes(): void
    {
        $user = User::factory()->psychologist()->create();
        $this->actingAs($user)->get(route('notes.index'))->assertOk();
    }

    public function test_receptionist_cannot_access_clinical(): void
    {
        $user = User::factory()->receptionist()->create();
        $this->actingAs($user)->get(route('sessions.index'))->assertForbidden();
        $this->actingAs($user)->get(route('notes.index'))->assertForbidden();
        $this->actingAs($user)->get(route('plans.index'))->assertForbidden();
    }

    // ── Medical module ───────────────────────────────────────

    public function test_nurse_can_access_vitals(): void
    {
        $user = User::factory()->nurse()->create();
        $this->actingAs($user)->get(route('vitals.index'))->assertOk();
    }

    public function test_finance_cannot_access_vitals(): void
    {
        $user = User::factory()->finance()->create();
        $this->actingAs($user)->get(route('vitals.index'))->assertForbidden();
    }

    // ── Finance module ───────────────────────────────────────

    public function test_finance_can_access_receipts(): void
    {
        $user = User::factory()->finance()->create();
        $this->actingAs($user)->get(route('receipts.index'))->assertOk();
    }

    public function test_nurse_cannot_access_receipts(): void
    {
        $user = User::factory()->nurse()->create();
        $this->actingAs($user)->get(route('receipts.index'))->assertForbidden();
    }

    // ── Management module (full access required) ─────────────

    public function test_director_can_access_users(): void
    {
        $user = User::factory()->director()->create();
        $this->actingAs($user)->get(route('users.index'))->assertOk();
    }

    public function test_doctor_cannot_access_user_management(): void
    {
        $user = User::factory()->doctor()->create();
        $this->actingAs($user)->get(route('users.index'))->assertForbidden();
    }

    public function test_receptionist_cannot_access_user_management(): void
    {
        $user = User::factory()->receptionist()->create();
        $this->actingAs($user)->get(route('users.index'))->assertForbidden();
    }
}
