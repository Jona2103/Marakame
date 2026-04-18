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
       Schema::create('persona', function (Blueprint $table) {
    $table->uuid('id_persona')->primary();

    $table->uuid('id_llamada');

    $table->string('nombre', 150);
    $table->date('fecha_nac');
    $table->integer('edad');
    $table->string('sexo', 10);
    $table->string('estado_civil', 50);
    $table->string('telefono', 20);
    $table->string('direccion', 255);
    $table->string('lugar_nacimiento', 100);
    $table->string('escolaridad', 100);
    $table->string('ocupacion', 100);
    $table->integer('hijos');
    $table->string('cp', 10);

    $table->foreign('id_llamada')
        ->references('id_llamada')
        ->on('registro_llamada')
        ->cascadeOnDelete();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('persona');
    }
};
