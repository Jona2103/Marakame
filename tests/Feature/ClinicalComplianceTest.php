<?php

namespace Tests\Feature;

use App\Models\EvolutionNote;
use App\Models\Patient;
use App\Models\TreatmentPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClinicalComplianceTest extends TestCase
{
    use RefreshDatabase;

    // ══════════════════════════════════════════════════════════
    //  NOM-004: Signed notes are immutable
    // ══════════════════════════════════════════════════════════

    public function test_signed_note_cannot_be_edited_via_http(): void
    {
        $doctor  = User::factory()->doctor()->create();
        $patient = Patient::factory()->create();

        $note = EvolutionNote::create([
            'patient_id'  => $patient->id,
            'author_id'   => $doctor->id,
            'author_role' => 'doctor',
            'note_date'   => now(),
            'note_type'   => 'psychiatric',
            'content'     => 'Original content.',
            'is_signed'   => true,
            'signed_at'   => now(),
        ]);

        $this->actingAs($doctor)
            ->get(route('cli.notas.edit', $note))
            ->assertRedirect(route('cli.notas.show', $note))
            ->assertSessionHas('error');
    }

    public function test_signed_note_update_is_rejected(): void
    {
        $doctor  = User::factory()->doctor()->create();
        $patient = Patient::factory()->create();

        $note = EvolutionNote::create([
            'patient_id'  => $patient->id,
            'author_id'   => $doctor->id,
            'author_role' => 'doctor',
            'note_date'   => now(),
            'note_type'   => 'psychiatric',
            'content'     => 'Original content.',
            'is_signed'   => true,
            'signed_at'   => now(),
        ]);

        $this->actingAs($doctor)
            ->put(route('cli.notas.update', $note), [
                'content' => 'Tampered content!',
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $note->refresh();
        $this->assertEquals('Original content.', $note->content);
    }

    public function test_note_can_be_signed_via_http(): void
    {
        $doctor  = User::factory()->doctor()->create();
        $patient = Patient::factory()->create();

        $note = EvolutionNote::create([
            'patient_id'  => $patient->id,
            'author_id'   => $doctor->id,
            'author_role' => 'doctor',
            'note_date'   => now(),
            'note_type'   => 'psychiatric',
            'content'     => 'Note to be signed.',
            'is_signed'   => false,
        ]);

        $this->actingAs($doctor)
            ->post(route('cli.notas.sign', $note))
            ->assertRedirect(route('cli.notas.show', $note))
            ->assertSessionHas('success');

        $note->refresh();
        $this->assertTrue($note->is_signed);
        $this->assertNotNull($note->signed_at);
    }

    public function test_non_author_cannot_sign_note(): void
    {
        $doctor1 = User::factory()->doctor()->create();
        $doctor2 = User::factory()->doctor()->create();
        $patient = Patient::factory()->create();

        $note = EvolutionNote::create([
            'patient_id'  => $patient->id,
            'author_id'   => $doctor1->id,
            'author_role' => 'doctor',
            'note_date'   => now(),
            'note_type'   => 'psychiatric',
            'content'     => 'Note by doctor 1.',
            'is_signed'   => false,
        ]);

        $this->actingAs($doctor2)
            ->post(route('cli.notas.sign', $note))
            ->assertForbidden();
    }

    public function test_non_author_cannot_edit_note(): void
    {
        $doctor1 = User::factory()->doctor()->create();
        $doctor2 = User::factory()->doctor()->create();
        $patient = Patient::factory()->create();

        $note = EvolutionNote::create([
            'patient_id'  => $patient->id,
            'author_id'   => $doctor1->id,
            'author_role' => 'doctor',
            'note_date'   => now(),
            'note_type'   => 'psychiatric',
            'content'     => 'Note by doctor 1.',
            'is_signed'   => false,
        ]);

        $this->actingAs($doctor2)
            ->get(route('cli.notas.edit', $note))
            ->assertForbidden();
    }

    // ══════════════════════════════════════════════════════════
    //  NOM-028: Pharmacological plan restricted to doctor/director
    // ══════════════════════════════════════════════════════════

    public function test_plan_pharmacological_field_stripped_for_non_doctors(): void
    {
        $psych   = User::factory()->psychologist()->create();
        $patient = Patient::factory()->create();

        $plan = TreatmentPlan::create([
            'patient_id'           => $patient->id,
            'created_by'           => $psych->id,
            'author_role'          => 'psychologist',
            'plan_date'            => now(),
            'status'               => 'draft',
            'diagnosis_summary'    => 'Depresión moderada.',
            'treatment_objectives' => 'Reducir síntomas.',
            'pharmacological_plan' => 'Original pharma plan.',
            'psychological_plan'   => 'CBT sessions.',
        ]);

        $this->actingAs($psych)
            ->put(route('cli.planes.update', $plan), [
                'diagnosis_summary'    => 'Depresión moderada.',
                'treatment_objectives' => 'Objective updated.',
                'pharmacological_plan' => 'TAMPERED pharma plan!',
                'psychological_plan'   => 'Updated CBT.',
            ])
            ->assertRedirect();

        $plan->refresh();
        // Psychologist cannot modify pharmacological plan
        $this->assertEquals('Original pharma plan.', $plan->pharmacological_plan);
        // But can modify psychological plan
        $this->assertEquals('Updated CBT.', $plan->psychological_plan);
    }

    public function test_director_can_modify_pharmacological_plan(): void
    {
        $director = User::factory()->director()->create();
        $patient  = Patient::factory()->create();

        $plan = TreatmentPlan::create([
            'patient_id'           => $patient->id,
            'created_by'           => $director->id,
            'author_role'          => 'director',
            'plan_date'            => now(),
            'status'               => 'draft',
            'diagnosis_summary'    => 'Test.',
            'treatment_objectives' => 'Test.',
            'pharmacological_plan' => 'Old plan.',
        ]);

        $this->actingAs($director)
            ->put(route('cli.planes.update', $plan), [
                'diagnosis_summary'    => 'Test.',
                'treatment_objectives' => 'Test.',
                'pharmacological_plan' => 'Updated plan.',
            ])
            ->assertRedirect();

        $plan->refresh();
        $this->assertEquals('Updated plan.', $plan->pharmacological_plan);
    }

    // ══════════════════════════════════════════════════════════
    //  Plan Approval Workflow
    // ══════════════════════════════════════════════════════════

    public function test_director_can_approve_plan(): void
    {
        $director = User::factory()->director()->create();
        $patient  = Patient::factory()->create();

        $plan = TreatmentPlan::create([
            'patient_id'           => $patient->id,
            'created_by'           => $director->id,
            'author_role'          => 'director',
            'plan_date'            => now(),
            'status'               => 'draft',
            'diagnosis_summary'    => 'Test.',
            'treatment_objectives' => 'Test.',
        ]);

        $this->actingAs($director)
            ->post(route('cli.planes.approve', $plan))
            ->assertRedirect()
            ->assertSessionHas('success');

        $plan->refresh();
        $this->assertEquals('active', $plan->status);
        $this->assertEquals($director->id, $plan->approved_by);
    }

    public function test_psychologist_cannot_approve_plan(): void
    {
        $psych   = User::factory()->psychologist()->create();
        $patient = Patient::factory()->create();

        $plan = TreatmentPlan::create([
            'patient_id'           => $patient->id,
            'created_by'           => $psych->id,
            'author_role'          => 'psychologist',
            'plan_date'            => now(),
            'status'               => 'draft',
            'diagnosis_summary'    => 'Test.',
            'treatment_objectives' => 'Test.',
        ]);

        $this->actingAs($psych)
            ->post(route('cli.planes.approve', $plan))
            ->assertForbidden();
    }
}
