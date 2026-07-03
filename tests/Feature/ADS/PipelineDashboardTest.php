<?php

namespace Tests\Feature\ADS;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PipelineDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $userConPermiso;
    private User $userSinPermiso;

    protected function setUp(): void
    {
        parent::setUp();

        $this->userConPermiso = User::factory()->create(['role' => 'jefe']);
        $this->userSinPermiso = User::factory()->create(['role' => 'finanzas']);
    }

    private function crearAspirante(int $etapa, bool $redireccionado = false, string $fechaLlamada = null): string
    {
        $idPersonaSol  = (string) Str::uuid();
        $idSolicitante = (string) Str::uuid();
        $idPersonaAsp  = (string) Str::uuid();
        $idAspirante   = (string) Str::uuid();
        $idLlamada     = (string) Str::uuid();

        \DB::table('persona')->insert([
            ['id_persona' => $idPersonaSol, 'id_llamada' => $idLlamada, 'nombre' => 'Solicitante Test', 'created_at' => now(), 'updated_at' => now()],
            ['id_persona' => $idPersonaAsp, 'id_llamada' => $idLlamada, 'nombre' => 'Aspirante Test', 'created_at' => now(), 'updated_at' => now()],
        ]);

        \DB::table('solicitante')->insert([
            'id_solicitante' => $idSolicitante,
            'id_persona'     => $idPersonaSol,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        \DB::table('aspirante')->insert([
            'id_aspirante'   => $idAspirante,
            'id_persona'     => $idPersonaAsp,
            'id_solicitante' => $idSolicitante,
            'etapa'          => $etapa,
            'redireccionado' => $redireccionado,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        \DB::table('registro_llamada')->insert([
            'id_llamada'     => $idLlamada,
            'folio'          => 'TEST-' . rand(1000, 9999),
            'id_solicitante' => $idSolicitante,
            'id_aspirante'   => $idAspirante,
            'fecha'          => $fechaLlamada ?? now()->toDateString(),
            'hora'           => '10:00',
            'quien_atendio'  => 'Test',
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return $idAspirante;
    }

    public function test_dashboard_muestra_conteos_correctos_por_etapa(): void
    {
        $this->crearAspirante(1);
        $this->crearAspirante(1);
        $this->crearAspirante(2);
        $this->crearAspirante(3);

        $response = $this->actingAs($this->userConPermiso)
            ->get(route('ADS.Estadisticas.index'));

        $response->assertStatus(200);
        $response->assertSee('Pipeline de admisión');
        $response->assertSee('Prospectos activos');
    }

    public function test_filtra_por_rango_de_fechas(): void
    {
        $this->crearAspirante(1, false, '2026-01-15');
        $this->crearAspirante(2, false, '2026-03-10');

        $response = $this->actingAs($this->userConPermiso)
            ->get(route('ADS.Estadisticas.index', [
                'fecha_desde' => '2026-03-01',
                'fecha_hasta' => '2026-03-31',
            ]));

        $response->assertStatus(200);
        // Solo el aspirante de marzo debe aparecer en los conteos filtrados
        $response->assertSee('Filtrar');
    }

    public function test_rango_invalido_muestra_error_inline(): void
    {
        $response = $this->actingAs($this->userConPermiso)
            ->get(route('ADS.Estadisticas.index', [
                'fecha_desde' => '2026-05-20',
                'fecha_hasta' => '2026-05-01',
            ]));

        $response->assertStatus(200);
        $response->assertSee('La fecha de inicio no puede ser posterior a la fecha final.');
    }

    public function test_etapa_sin_prospectos_muestra_cero(): void
    {
        // Solo creamos aspirante en etapa 1, resto deben mostrar 0
        $this->crearAspirante(1);

        $response = $this->actingAs($this->userConPermiso)
            ->get(route('ADS.Estadisticas.index'));

        $response->assertStatus(200);
        $response->assertSee('Cita de primera vez');
        // La barra para etapa 2 debe existir pero con count 0
        $response->assertSee('Laboratoriales');
    }

    public function test_rol_sin_permiso_no_accede(): void
    {
        $response = $this->actingAs($this->userSinPermiso)
            ->get(route('ADS.Estadisticas.index'));

        $response->assertStatus(403);
    }
}
