<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('registro_llamada')) {
            Schema::create('registro_llamada', function (Blueprint $table) {
                $table->uuid('id_llamada')->primary()->default(DB::raw('(UUID())'));

                $table->string('folio', 20)->nullable();

                $table->uuid('id_solicitante');
                $table->uuid('id_aspirante')->nullable()
                      ->comment('Se asigna al guardar sección 2');

                // SECCIÓN 1 · Llamada
                $table->date('fecha');
                $table->time('hora');
                $table->string('quien_atendio', 100);
                $table->string('f_referencia', 100)->nullable();
                $table->string('f_referencia_otro', 150)->nullable();

                // SECCIÓN 3 · Sustancias
                $table->json('sustancias')->nullable()
                      ->comment('[Alcohol, Cocaina, Marihuana, ...]');
                $table->string('sustancias_otro', 150)->nullable();
                $table->boolean('dispuesto_internarse')->nullable();
                $table->boolean('se_realizo_intervencion')->nullable();
                $table->boolean('ha_estado_tratamiento')->nullable();
                $table->string('conclusion_intervencion', 255)->nullable();
                $table->string('donde_tratamiento', 255)->nullable();

                // SECCIÓN 4 · Acuerdo y cierre
                $table->string('posibilidades_economicas', 255)->nullable();
                $table->string('nombre_medico', 150)->nullable();
                $table->date('llamarle_fecha')->nullable();
                $table->date('esperar_llamada')->nullable();
                $table->date('esperar_visita')->nullable();
                $table->date('posible_ingreso')->nullable();
                $table->string('otro_acuerdo', 255)->nullable();
                $table->text('conclusion_medica')->nullable();

                $table->string('status', 30)->default('borrador')
                      ->comment('borrador, prospecto, aspirante, paciente');

                $table->timestamps();
                $table->softDeletes();
            });
        } else {
            // La tabla ya existe — solo agregar columnas faltantes
            Schema::table('registro_llamada', function (Blueprint $table) {
                if (!Schema::hasColumn('registro_llamada', 'folio')) {
                    $table->string('folio', 20)->nullable()->after('id_llamada');
                }
                if (!Schema::hasColumn('registro_llamada', 'id_solicitante')) {
                    $table->uuid('id_solicitante')->nullable()->after('folio');
                }
                if (!Schema::hasColumn('registro_llamada', 'id_aspirante')) {
                    $table->uuid('id_aspirante')->nullable()->after('id_solicitante');
                }
                if (!Schema::hasColumn('registro_llamada', 'f_referencia')) {
                    $table->string('f_referencia', 100)->nullable();
                }
                if (!Schema::hasColumn('registro_llamada', 'f_referencia_otro')) {
                    $table->string('f_referencia_otro', 150)->nullable();
                }
                if (!Schema::hasColumn('registro_llamada', 'sustancias')) {
                    $table->json('sustancias')->nullable();
                }
                if (!Schema::hasColumn('registro_llamada', 'sustancias_otro')) {
                    $table->string('sustancias_otro', 150)->nullable();
                }
                if (!Schema::hasColumn('registro_llamada', 'dispuesto_internarse')) {
                    $table->boolean('dispuesto_internarse')->nullable();
                }
                if (!Schema::hasColumn('registro_llamada', 'se_realizo_intervencion')) {
                    $table->boolean('se_realizo_intervencion')->nullable();
                }
                if (!Schema::hasColumn('registro_llamada', 'ha_estado_tratamiento')) {
                    $table->boolean('ha_estado_tratamiento')->nullable();
                }
                if (!Schema::hasColumn('registro_llamada', 'conclusion_intervencion')) {
                    $table->string('conclusion_intervencion', 255)->nullable();
                }
                if (!Schema::hasColumn('registro_llamada', 'donde_tratamiento')) {
                    $table->string('donde_tratamiento', 255)->nullable();
                }
                if (!Schema::hasColumn('registro_llamada', 'posibilidades_economicas')) {
                    $table->string('posibilidades_economicas', 255)->nullable();
                }
                if (!Schema::hasColumn('registro_llamada', 'nombre_medico')) {
                    $table->string('nombre_medico', 150)->nullable();
                }
                if (!Schema::hasColumn('registro_llamada', 'llamarle_fecha')) {
                    $table->date('llamarle_fecha')->nullable();
                }
                if (!Schema::hasColumn('registro_llamada', 'esperar_llamada')) {
                    $table->date('esperar_llamada')->nullable();
                }
                if (!Schema::hasColumn('registro_llamada', 'esperar_visita')) {
                    $table->date('esperar_visita')->nullable();
                }
                if (!Schema::hasColumn('registro_llamada', 'posible_ingreso')) {
                    $table->date('posible_ingreso')->nullable();
                }
                if (!Schema::hasColumn('registro_llamada', 'otro_acuerdo')) {
                    $table->string('otro_acuerdo', 255)->nullable();
                }
                if (!Schema::hasColumn('registro_llamada', 'conclusion_medica')) {
                    $table->text('conclusion_medica')->nullable();
                }
                if (!Schema::hasColumn('registro_llamada', 'status')) {
                    $table->string('status', 30)->default('borrador');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('registro_llamada');
    }
};
