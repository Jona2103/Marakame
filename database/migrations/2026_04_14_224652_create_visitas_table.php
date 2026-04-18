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
       Schema::create('visitas', function (Blueprint $table) {
    $table->uuid('id_visita')->primary();

    $table->string('nombre');
    $table->uuid('id_paciente');

    $table->foreign('id_paciente')
          ->references('id_paciente')
          ->on('pacientes')
          ->cascadeOnDelete()   
          ->cascadeOnUpdate();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitas');
    }
};
