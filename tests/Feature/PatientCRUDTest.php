<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientCRUDTest extends TestCase
{
    use RefreshDatabase;

    private User $director;

    protected function setUp(): void
    {
        parent::setUp();
        $this->director = User::factory()->director()->create();
    }

    // ── Index ────────────────────────────────────────────────

    public function test_patient_index_displays_patients(): void
    {
        Patient::factory()->count(3)->create();

        $this->actingAs($this->director)
            ->get(route('ads.pacientes.index'))
            ->assertOk()
            ->assertViewHas('patients');
    }

    public function test_patient_index_search_filter(): void
    {
        Patient::factory()->create(['first_name' => 'Carlos', 'last_name' => 'García']);
        Patient::factory()->create(['first_name' => 'Ana', 'last_name' => 'Martínez']);

        $response = $this->actingAs($this->director)
            ->get(route('ads.pacientes.index', ['search' => 'Carlos']));

        $response->assertOk();
        $response->assertSee('Carlos');
    }

    public function test_patient_index_status_filter(): void
    {
        Patient::factory()->active()->count(2)->create();
        Patient::factory()->lead()->count(3)->create();

        $response = $this->actingAs($this->director)
            ->get(route('ads.pacientes.index', ['status' => 'lead']));

        $response->assertOk();
        $patients = $response->viewData('patients');
        $this->assertEquals(3, $patients->total());
    }

    // ── Create ───────────────────────────────────────────────

    public function test_create_form_renders(): void
    {
        $this->actingAs($this->director)
            ->get(route('ads.pacientes.create'))
            ->assertOk()
            ->assertSee('Registro de Nuevo Paciente');
    }

    // ── Store ────────────────────────────────────────────────

    public function test_store_creates_patient_with_auto_folio(): void
    {
        $data = [
            'first_name' => 'Roberto',
            'last_name'  => 'Díaz',
            'birth_date' => '1990-05-15',
            'gender'     => 'M',
        ];

        $response = $this->actingAs($this->director)
            ->post(route('ads.pacientes.store'), $data);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $patient = Patient::first();
        $this->assertEquals('Roberto', $patient->first_name);
        $this->assertStringStartsWith('MK-', $patient->folio);
        $this->assertEquals('lead', $patient->status);
    }

    public function test_store_validates_required_fields(): void
    {
        $this->actingAs($this->director)
            ->post(route('ads.pacientes.store'), [])
            ->assertSessionHasErrors(['first_name', 'last_name', 'birth_date', 'gender']);
    }

    public function test_store_validates_birth_date_before_today(): void
    {
        $this->actingAs($this->director)
            ->post(route('ads.pacientes.store'), [
                'first_name' => 'Test',
                'last_name'  => 'User',
                'birth_date' => now()->addDay()->format('Y-m-d'),
                'gender'     => 'M',
            ])
            ->assertSessionHasErrors('birth_date');
    }

    public function test_store_validates_unique_curp(): void
    {
        Patient::factory()->create(['curp' => 'ABCD901234HDFRRL09']);

        $this->actingAs($this->director)
            ->post(route('ads.pacientes.store'), [
                'first_name' => 'Test',
                'last_name'  => 'User',
                'birth_date' => '1990-01-01',
                'gender'     => 'M',
                'curp'       => 'ABCD901234HDFRRL09',
            ])
            ->assertSessionHasErrors('curp');
    }

    // ── Show ─────────────────────────────────────────────────

    public function test_show_displays_patient_360(): void
    {
        $patient = Patient::factory()->create();

        $this->actingAs($this->director)
            ->get(route('ads.pacientes.show', $patient))
            ->assertOk()
            ->assertSee($patient->full_name);
    }

    // ── Update ───────────────────────────────────────────────

    public function test_update_modifies_patient(): void
    {
        $patient = Patient::factory()->create(['first_name' => 'Old']);

        $this->actingAs($this->director)
            ->put(route('ads.pacientes.update', $patient), [
                'first_name' => 'New',
                'last_name'  => $patient->last_name,
                'birth_date' => $patient->birth_date->format('Y-m-d'),
                'gender'     => $patient->gender,
                'status'     => 'active',
            ])
            ->assertRedirect(route('ads.pacientes.show', $patient));

        $patient->refresh();
        $this->assertEquals('New', $patient->first_name);
    }

    // ── Destroy (soft delete) ────────────────────────────────

    public function test_destroy_soft_deletes_patient(): void
    {
        $patient = Patient::factory()->create();

        $this->actingAs($this->director)
            ->delete(route('ads.pacientes.destroy', $patient))
            ->assertRedirect(route('ads.pacientes.index'));

        $this->assertSoftDeleted($patient);
    }
}
