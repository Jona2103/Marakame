<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pacientes', function (Blueprint $table) {
            $table->uuid('id_paciente')->primary()->default(DB::raw('(UUID())'));

            $table->uuid('id_aspirante');

            // Al convertirse en paciente sus datos ya están en
            // persona a través de aspirante → no se duplican
            $table->date('fecha_de_ingreso')->nullable();
            $table->date('fecha_de_egreso')->nullable();
            $table->string('tipo_de_ingreso', 100)->nullable();
            $table->string('status', 50)->default('activo')
                  ->comment('activo, egresado, baja');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_aspirante')
                  ->references('id_aspirante')->on('aspirante')
                  ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pacientes');
    }
};
