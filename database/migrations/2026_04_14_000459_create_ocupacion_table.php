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
        Schema::create('ocupacion', function (Blueprint $table) {
    $table->id('id_ocupacion');

    $table->uuid('id_paciente');
    $table->unsignedBigInteger('id_cama');

    // Relación con usuarios
    $table->foreign('id_paciente')
          ->references('id_usuario')
          ->on('usuarios')
          ->onDelete('cascade');

    // Relación con camas
    $table->foreign('id_cama')
          ->references('id_cama')
          ->on('camas')
          ->onDelete('cascade');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ocupacion');
    }
};
