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
      Schema::create('registro_llamada', function (Blueprint $table) {
    $table->uuid('id_llamada')->primary();
    $table->date('fecha');
    $table->string('quien_atendio', 100);
    $table->string('f_referencia', 100);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registro_llamada');
    }
};
