<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('citas', function (Blueprint $table) {
            // Verificar y agregar cada columna si no existe
            if (!Schema::hasColumn('citas', 'tipo')) {
                $table->json('tipo')->nullable();
            }
            if (!Schema::hasColumn('citas', 'telefono_aspirante')) {
                $table->string('telefono_aspirante', 20)->nullable();
            }
            if (!Schema::hasColumn('citas', 'telefono_aval')) {
                $table->string('telefono_aval', 20)->nullable();
            }
            if (!Schema::hasColumn('citas', 'id_paciente')) {
                $table->uuid('id_paciente')->nullable();
            }
            if (!Schema::hasColumn('citas', 'id_aspirante')) {
                $table->uuid('id_aspirante')->nullable();
            }
            if (!Schema::hasColumn('citas', 'hora_inicio')) {
                $table->time('hora_inicio')->nullable(); // Usa time mejor que string
            }
            if (!Schema::hasColumn('citas', 'hora_fin')) {
                $table->time('hora_fin')->nullable(); // Usa time mejor que string
            }
            if (!Schema::hasColumn('citas', 'id_profesional')) {
                $table->uuid('id_profesional')->nullable();
            }
            if (!Schema::hasColumn('citas', 'sala')) {
                $table->string('sala', 50)->nullable();
            }
            if (!Schema::hasColumn('citas', 'unidad')) {
                $table->string('unidad', 50)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('citas', function (Blueprint $table) {
            $table->dropColumn([
                'tipo', 'telefono_aspirante', 'telefono_aval', 
                'id_paciente', 'id_aspirante', 'hora_inicio', 
                'hora_fin', 'id_profesional', 'sala', 'unidad'
            ]);
        });
    }
};