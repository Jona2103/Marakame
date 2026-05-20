<?php

namespace Tests\Feature\ADS;

use App\Models\Cita;
use App\Models\CitaBitacora;
use App\Models\CitaStatus;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CitasEstadosTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        // Seed cita_status
        \DB::table('cita_status')->insertOrIgnore([
            ['id' => 1, 'descripcion' => 'Agendada'],
            ['id' => 2, 'descripcion' => 'Terminada'],
            ['id' => 3, 'descripcion' => 'Cancelada'],
            ['id' => 4, 'descripcion' => 'Reprogramada'],
            ['id' => 5, 'descripcion' => 'No asistió'],
            ['id' => 6, 'descripcion' => 'Confirmada'],
        ]);
    }

    private function makeCita(int $status, ?string $fechaHora = null): Cita
    {
        $fechaHora ??= Carbon::tomorrow()->setTime(10, 0)->toDateTimeString();

        return Cita::forceCreate([
            'id_cita'    => (string) Str::uuid(),
            'nombre_de'  => 'Test Aspirante',
            'tipo'       => json_encode(['valoracion_primera_vez']),
            'fecha_hora' => $fechaHora,
            'hora_fin'   => '12:00',
            'status'     => $status,
        ]);
    }

    // ── Transiciones válidas ─────────────────────────────────────────────────

    public function test_agendada_puede_confirmarse(): void
    {
        $cita = $this->makeCita(CitaStatus::AGENDADA);

        $this->actingAs($this->user)
            ->patch(route('ADS.Citas.updateStatus', $cita->id_cita), ['status' => CitaStatus::CONFIRMADA])
            ->assertRedirect();

        $this->assertDatabaseHas('citas', ['id_cita' => $cita->id_cita, 'status' => CitaStatus::CONFIRMADA]);
    }

    public function test_bitacora_se_registra_en_cada_cambio(): void
    {
        $cita = $this->makeCita(CitaStatus::AGENDADA);

        $this->actingAs($this->user)
            ->patch(route('ADS.Citas.updateStatus', $cita->id_cita), ['status' => CitaStatus::CONFIRMADA]);

        $this->assertDatabaseHas('cita_bitacora', [
            'id_cita' => $cita->id_cita,
            'accion'  => 'confirmada',
        ]);
    }

    // ── Transiciones inválidas ───────────────────────────────────────────────

    public function test_transicion_invalida_retorna_error(): void
    {
        $cita = $this->makeCita(CitaStatus::TERMINADA);

        $response = $this->actingAs($this->user)
            ->patch(route('ADS.Citas.updateStatus', $cita->id_cita), ['status' => CitaStatus::AGENDADA]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('citas', ['id_cita' => $cita->id_cita, 'status' => CitaStatus::TERMINADA]);
    }

    public function test_terminada_no_puede_reagendarse(): void
    {
        $cita = $this->makeCita(CitaStatus::TERMINADA);

        $response = $this->actingAs($this->user)
            ->patch(route('ADS.Citas.reprogramar', $cita->id_cita), [
                'fecha'       => Carbon::tomorrow()->toDateString(),
                'hora_inicio' => '11:00',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('citas', ['id_cita' => $cita->id_cita, 'status' => CitaStatus::TERMINADA]);
    }

    // ── Validaciones de campos ───────────────────────────────────────────────

    public function test_cancelar_requiere_motivo(): void
    {
        $cita = $this->makeCita(CitaStatus::AGENDADA);

        $response = $this->actingAs($this->user)
            ->patch(route('ADS.Citas.updateStatus', $cita->id_cita), [
                'status' => CitaStatus::CANCELADA,
                // sin motivo
            ]);

        $response->assertSessionHasErrors('motivo');
        $this->assertDatabaseHas('citas', ['id_cita' => $cita->id_cita, 'status' => CitaStatus::AGENDADA]);
    }

    public function test_reagendar_con_fecha_pasada_falla(): void
    {
        $cita = $this->makeCita(CitaStatus::AGENDADA);

        $response = $this->actingAs($this->user)
            ->patch(route('ADS.Citas.reprogramar', $cita->id_cita), [
                'fecha'       => Carbon::yesterday()->toDateString(),
                'hora_inicio' => '10:00',
            ]);

        $response->assertSessionHasErrors('fecha');
    }

    // ── Los 6 estados existen ────────────────────────────────────────────────

    public function test_los_seis_estados_existen_en_cita_status(): void
    {
        $this->assertDatabaseHas('cita_status', ['id' => 1, 'descripcion' => 'Agendada']);
        $this->assertDatabaseHas('cita_status', ['id' => 2, 'descripcion' => 'Terminada']);
        $this->assertDatabaseHas('cita_status', ['id' => 3, 'descripcion' => 'Cancelada']);
        $this->assertDatabaseHas('cita_status', ['id' => 4, 'descripcion' => 'Reprogramada']);
        $this->assertDatabaseHas('cita_status', ['id' => 5, 'descripcion' => 'No asistió']);
        $this->assertDatabaseHas('cita_status', ['id' => 6, 'descripcion' => 'Confirmada']);
    }
}
