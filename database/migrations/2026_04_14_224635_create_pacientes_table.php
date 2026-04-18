<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('pacientes', function (Blueprint $table) {
    $table->uuid('id_paciente')->primary();

    $table->uuid('id_aspirante');

    $table->date('fecha_de_ingreso');
    $table->date('fecha_de_egreso');

    $table->string('tipo_de_ingreso');
    $table->string('status');

    $table->timestamp('created_at')->useCurrent();

    $table->foreign('id_aspirante')
          ->references('id_aspirante')
          ->on('aspirante')
          ->cascadeOnDelete();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pacientes');
    }
};
