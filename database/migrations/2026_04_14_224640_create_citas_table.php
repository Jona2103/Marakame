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
        Schema::create('citas', function (Blueprint $table) {
    $table->uuid('id_cita')->primary();

    $table->string('nombre_de');
    $table->text('motivo');

    $table->uuid('id_paciente')->nullable();

    $table->dateTime('fecha_hora');
    $table->unsignedBigInteger('status')->default(1);

    $table->foreign('id_paciente')
          ->references('id_paciente')
          ->on('pacientes')
          ->nullOnDelete()
          ->cascadeOnUpdate();

    $table->foreign('status')
          ->references('id')
          ->on('cita_status')
          ->restrictOnDelete()
          ->cascadeOnUpdate();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
