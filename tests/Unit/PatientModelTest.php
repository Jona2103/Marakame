<?php

namespace Tests\Unit;

use App\Models\EvolutionNote;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_name_accessor(): void
    {
        $patient = Patient::factory()->create([
            'first_name'  => 'María',
            'last_name'   => 'López',
            'middle_name' => 'García',
        ]);

        $this->assertEquals('López, María García', $patient->full_name);
    }

    public function test_full_name_without_middle_name(): void
    {
        $patient = Patient::factory()->create([
            'first_name'  => 'Juan',
            'last_name'   => 'Pérez',
            'middle_name' => null,
        ]);

        $this->assertEquals('Pérez, Juan', $patient->full_name);
    }

    public function test_age_accessor(): void
    {
        $patient = Patient::factory()->create([
            'birth_date' => now()->subYears(30)->subDay(),
        ]);

        $this->assertEquals(30, $patient->age);
    }

    public function test_scope_active(): void
    {
        Patient::factory()->active()->count(3)->create();
        Patient::factory()->lead()->count(2)->create();
        Patient::factory()->discharged()->create();

        $this->assertCount(3, Patient::active()->get());
    }

    public function test_scope_leads(): void
    {
        Patient::factory()->active()->count(2)->create();
        Patient::factory()->lead()->count(4)->create();

        $this->assertCount(4, Patient::leads()->get());
    }

    public function test_scope_search_by_name(): void
    {
        Patient::factory()->create(['first_name' => 'Carlos', 'last_name' => 'Rodríguez']);
        Patient::factory()->create(['first_name' => 'Ana', 'last_name' => 'Martínez']);
        Patient::factory()->create(['first_name' => 'Carlos', 'last_name' => 'Vega']);

        $results = Patient::search('Carlos')->get();
        $this->assertCount(2, $results);
    }

    public function test_scope_search_by_folio(): void
    {
        Patient::factory()->create(['folio' => 'MK-2026-001']);
        Patient::factory()->create(['folio' => 'MK-2026-002']);

        $results = Patient::search('MK-2026-001')->get();
        $this->assertCount(1, $results);
    }

    public function test_soft_delete(): void
    {
        $patient = Patient::factory()->create();
        $patient->delete();

        $this->assertSoftDeleted($patient);
        $this->assertCount(0, Patient::all());
        $this->assertCount(1, Patient::withTrashed()->get());
    }
}
