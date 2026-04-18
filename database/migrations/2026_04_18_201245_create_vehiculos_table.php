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
       Schema::create('vehiculos', function (Blueprint $table) {
    $table->uuid('id_vehiculo')->primary()->default(DB::raw('(UUID())'));
    $table->uuid('id_socioeconomico');

    $table->string('marca', 60);
    $table->string('modelo', 60);
    $table->string('propietario', 150);

    $table->timestamps();

    $table->foreign('id_socioeconomico')
          ->references('id_socioeconomico')->on('socioeconomico')
          ->onDelete('cascade')->onUpdate('cascade');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehiculos');
    }
};
