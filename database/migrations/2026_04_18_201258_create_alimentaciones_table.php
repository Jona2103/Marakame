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
       Schema::create('alimentacion', function (Blueprint $table) {
    $table->uuid('id_alimentacion')->primary()->default(DB::raw('(UUID())'));
    $table->uuid('id_socioeconomico');

    $table->string('tipo_alimento', 100)
          ->comment('Carne de res | Carne de pollo | Carne de cerdo | Pescado | Leche | Cereales | Huevo | Frutas | Verduras | Leguminosas');
    $table->enum('frecuencia', [
        'diario',
        'tercer_dia',
        'semanal',
        'mensual',
        'ocasional',
    ])->nullable()->comment('NULL = no respondido');

    $table->timestamps();

    $table->unique(
        ['id_socioeconomico', 'tipo_alimento'],
        'uq_alimento_estudio'
    );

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
        Schema::dropIfExists('alimentaciones');
    }
};
