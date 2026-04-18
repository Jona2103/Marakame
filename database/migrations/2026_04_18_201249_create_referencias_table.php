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
        Schema::create('referencias', function (Blueprint $table) {
    $table->uuid('id_referencia')->primary()->default(DB::raw('(UUID())'));
    $table->uuid('id_socioeconomico');

    $table->string('nombre', 150);
    $table->string('telefono', 20);
    $table->string('relacion', 60);
    $table->string('tiempo_conocerse', 60);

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
        Schema::dropIfExists('referencias');
    }
};
