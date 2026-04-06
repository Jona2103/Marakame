<?php

namespace Tests\Unit;

use App\Models\EvolutionNote;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EvolutionNoteModelTest extends TestCase
{
    use RefreshDatabase;

    private function createNoteWithAuthor(string $role = 'doctor', array $overrides = []): EvolutionNote
    {
        $user    = User::factory()->create(['role' => $role]);
        $patient = Patient::factory()->create();

        return EvolutionNote::create(array_merge([
            'patient_id'  => $patient->id,
            'author_id'   => $user->id,
            'author_role' => $role,
            'note_date'   => now(),
            'note_type'   => 'psychiatric',
            'subjective'  => 'Paciente reporta ansiedad.',
            'objective'   => 'Se observa inquietud.',
            'assessment'  => 'Ansiedad generalizada.',
            'plan'        => 'Ajustar medicación.',
            'content'     => 'Nota completa.',
            'is_signed'   => false,
        ], $overrides));
    }

    // ── NOM-004: Inmutabilidad de notas firmadas ────────────

    public function test_sign_makes_note_immutable(): void
    {
        $note = $this->createNoteWithAuthor();

        $this->assertFalse($note->is_signed);
        $this->assertNull($note->signed_at);

        $result = $note->sign();

        $this->assertTrue($result);
        $note->refresh();
        $this->assertTrue($note->is_signed);
        $this->assertNotNull($note->signed_at);
    }

    public function test_cannot_sign_already_signed_note(): void
    {
        $note = $this->createNoteWithAuthor();
        $note->sign();

        $result = $note->sign();

        $this->assertFalse($result);
    }

    // ── Scopes ──────────────────────────────────────────────

    public function test_scope_unsigned(): void
    {
        $this->createNoteWithAuthor(overrides: ['is_signed' => false]);
        $this->createNoteWithAuthor(overrides: ['is_signed' => true, 'signed_at' => now()]);

        $this->assertCount(1, EvolutionNote::unsigned()->get());
    }

    public function test_scope_signed(): void
    {
        $this->createNoteWithAuthor(overrides: ['is_signed' => false]);
        $this->createNoteWithAuthor(overrides: ['is_signed' => true, 'signed_at' => now()]);

        $this->assertCount(1, EvolutionNote::signed()->get());
    }

    public function test_scope_of_type(): void
    {
        $this->createNoteWithAuthor(overrides: ['note_type' => 'psychiatric']);
        $this->createNoteWithAuthor(overrides: ['note_type' => 'nursing']);
        $this->createNoteWithAuthor(overrides: ['note_type' => 'psychiatric']);

        $this->assertCount(2, EvolutionNote::ofType('psychiatric')->get());
    }

    // ── Role-based note types ────────────────────────────────

    public function test_doctor_can_create_psychiatric_notes(): void
    {
        $this->assertTrue(EvolutionNote::canRoleCreateType('doctor', 'psychiatric'));
    }

    public function test_nurse_cannot_create_psychiatric_notes(): void
    {
        $this->assertFalse(EvolutionNote::canRoleCreateType('nurse', 'psychiatric'));
    }

    public function test_nurse_can_create_nursing_notes(): void
    {
        $this->assertTrue(EvolutionNote::canRoleCreateType('nurse', 'nursing'));
    }

    public function test_psychologist_can_create_psychological_notes(): void
    {
        $this->assertTrue(EvolutionNote::canRoleCreateType('psychologist', 'psychological'));
    }

    public function test_psychologist_cannot_create_nursing_notes(): void
    {
        $this->assertFalse(EvolutionNote::canRoleCreateType('psychologist', 'nursing'));
    }

    public function test_director_can_create_any_note_type(): void
    {
        foreach (['psychiatric', 'psychological', 'nursing', 'nutritional', 'social_work', 'general'] as $type) {
            $this->assertTrue(
                EvolutionNote::canRoleCreateType('director', $type),
                "Director should be able to create {$type} notes"
            );
        }
    }

    public function test_unknown_role_cannot_create_notes(): void
    {
        $this->assertFalse(EvolutionNote::canRoleCreateType('janitor', 'psychiatric'));
    }
}
