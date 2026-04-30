<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitas_sin_cita', function (Blueprint $table) {
            $table->uuid('id_visita')->primary();

            $table->enum('tipo', ['informacion', 'educativa'])->default('informacion');

            $table->date('fecha');
            $table->time('hora_llegada');
            $table->time('hora_salida')->nullable();

            // ── Tipo: solicitud de información (aspirante walk-in) ──
            $table->string('nombre', 150)->nullable();
            $table->string('telefono_aspirante', 20)->nullable();
            $table->string('telefono_aval', 20)->nullable();
            $table->uuid('id_aspirante')->nullable();

            // ── Tipo: visita educativa ──
            $table->string('nombre_responsable', 150)->nullable();
            $table->string('institucion', 200)->nullable();
            $table->unsignedSmallInteger('num_visitantes')->nullable();

            // ── Compartidos ──
            $table->text('motivo')->nullable();
            $table->text('notas')->nullable();
            $table->unsignedBigInteger('id_user');
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('id_aspirante')
                  ->references('id_aspirante')->on('aspirante')
                  ->nullOnDelete()->cascadeOnUpdate();

            $table->foreign('id_user')
                  ->references('id')->on('users')
                  ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitas_sin_cita');
    }
};
