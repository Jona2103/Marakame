<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('socioeconomico', function (Blueprint $table) {

            $table->uuid('id_socioeconomico')->primary()->default(DB::raw('(UUID())'));

            // ── FKs principales (datos personales se recuperan de aquí) ──
            $table->uuid('id_solicitante');
            $table->uuid('id_paciente')->nullable(); // nullable hasta que se interne

            // ── Foto y fecha del estudio ──
            $table->string('foto', 255)->nullable();
            $table->date('se_fecha')->nullable();

            // ── Exclusivo del estudio (no está en persona) ──
            $table->string('tarjeta', 100)->nullable();
            $table->string('referencias_solicitante', 255)->nullable();

            // ════════════════════════════════════════════════
            // II. EMPLEO
            // ════════════════════════════════════════════════
            $table->enum('empleo_actual', ['si', 'no'])->nullable();
            $table->string('empresa_labora', 150)->nullable();
            $table->string('puesto_ocupa', 100)->nullable();
            $table->string('antiguedad', 60)->nullable();
            $table->string('horario_trabajo', 50)->nullable();
            $table->unsignedInteger('dependientes_economicos')->default(0);
            $table->decimal('ingreso_mensual', 10, 2)->nullable();
            $table->decimal('otros_ingresos', 10, 2)->nullable();
            $table->unsignedTinyInteger('ocupacion_categoria')->nullable()
                  ->comment('0=Desempleado 1=Obrero/Empleado 2=Profesional 3=Empresario');

            // ── Cónyuge ──
            $table->string('conyuge_ocupacion', 100)->nullable();
            $table->string('conyuge_empresa', 150)->nullable();
            $table->string('conyuge_antiguedad', 60)->nullable();
            $table->decimal('conyuge_ingreso', 10, 2)->nullable();

            // ── Aportaciones de otros miembros ──
            $table->enum('otro_aporta', ['si', 'no'])->nullable();
            $table->json('aportaciones')->nullable()
                  ->comment('[{parentesco, cantidad}]');

            // ── Ingresos y egresos detallados ──
            $table->json('ingresos_detalle')->nullable()
                  ->comment('{solicitante, esposo, hijos, otros}');
            $table->json('egresos_detalle')->nullable()
                  ->comment('{alimentacion, renta, luz, agua, combustible, ...}');
            $table->decimal('ingresos_totales', 10, 2)->nullable();
            $table->decimal('egresos_totales', 10, 2)->nullable();
            $table->enum('balance_tipo', ['deficit', 'superavit'])->nullable();

            // ════════════════════════════════════════════════
            // III. TRANSPORTE
            // ════════════════════════════════════════════════
            $table->enum('tiene_auto', ['si', 'no'])->nullable();
            $table->unsignedTinyInteger('cantidad_autos')->default(0);
            $table->unsignedTinyInteger('auto_categoria')->nullable()
                  ->comment('0=Ninguno 1=1-2autos 2=Mas de 2');
            // Los vehículos detallados van en tabla `vehiculos`

            // ════════════════════════════════════════════════
            // IV. SALUD
            // ════════════════════════════════════════════════
            $table->string('issste', 60)->nullable();
            $table->string('imss', 60)->nullable();
            $table->string('seguro_popular', 60)->nullable();
            $table->string('consulta_particular', 60)->nullable();
            $table->decimal('monto_consultas', 10, 2)->nullable();
            $table->string('otros_salud', 150)->nullable();
            $table->unsignedInteger('miembros_asistencia_medica')->nullable();

            // ── Adicciones ──
            $table->string('adiccion_alcoholismo', 150)->nullable();
            $table->string('adiccion_tca_ludopatia', 150)->nullable();
            $table->string('adiccion_drogadiccion', 150)->nullable();
            $table->string('adiccion_otros', 150)->nullable();
            $table->text('relacion_familiar')->nullable();

            // ════════════════════════════════════════════════
            // V. VIVIENDA
            // ════════════════════════════════════════════════
            $table->unsignedTinyInteger('regimen_vivienda_score')->nullable()
                  ->comment('0=Sin vivienda/Prestada/Rentada 1=Propia 2=Mas de 1');
            $table->unsignedTinyInteger('tipo_vivienda')->nullable()
                  ->comment('0=Vecindad/Interes Social 1=Residencial M. 2=Residencial A.');
            $table->unsignedTinyInteger('espacio_habitaciones')->nullable()
                  ->comment('0=1-2 cuartos 1=3-4 dormitorios 2=Mas de 4');
            $table->json('caracteristicas_vivienda')->nullable()
                  ->comment('[Sala, Comedor, Cocina, Jardin]');
            $table->string('banos', 10)->nullable();
            $table->string('otros_espacios', 150)->nullable();
            $table->unsignedTinyInteger('material_piso')->nullable()
                  ->comment('0=Tierra 1=Concreto/Mosaico 2=Otros');
            $table->unsignedTinyInteger('material_muros')->nullable()
                  ->comment('0=Adobe/Tabique 1=Concreto 2=Otros');
            $table->unsignedTinyInteger('material_techo')->nullable()
                  ->comment('0=Lamina/Carton 1=Concreto 2=Otros');

            // ════════════════════════════════════════════════
            // VI. DIAGNÓSTICO Y OBSERVACIONES
            // ════════════════════════════════════════════════
            $table->text('diagnostico_observaciones')->nullable();
            $table->text('observaciones_trabajador_social')->nullable();
            $table->text('observaciones_visita')->nullable();

            // ── Resultado ──
            $table->integer('puntos')->nullable();
            $table->decimal('costo_tratamiento', 10, 2)->nullable();

            // ── Firmas ──
            $table->string('firma_solicitante_nombre', 200)->nullable();
            $table->string('firma_ts_nombre', 200)->nullable();

            $table->timestamps();
            $table->softDeletes();

            // ── Foreign Keys ──
            $table->foreign('id_solicitante')
                  ->references('id_solicitante')->on('solicitante')
                  ->onDelete('cascade')->onUpdate('cascade');

            $table->foreign('id_paciente')
                  ->references('id_paciente')->on('pacientes')
                  ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('socioeconomico');
    }
};