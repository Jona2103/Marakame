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
       Schema::create('aspirante', function (Blueprint $table) {
    $table->uuid('id_aspirante')->primary();

    $table->uuid('id_persona');
    $table->uuid('id_solicitante');

    $table->foreign('id_persona')
        ->references('id_persona')
        ->on('persona')
        ->cascadeOnDelete();

    $table->foreign('id_solicitante')
        ->references('id_solicitante')
        ->on('solicitante')
        ->cascadeOnDelete();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aspirante');
    }
};
