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
       Schema::create('familia', function (Blueprint $table) {
    $table->uuid('id_familia')->primary()->default(DB::raw('(UUID())'));
    $table->uuid('id_socioeconomico');

    $table->string('nombre', 150);
    $table->string('parentesco', 60);
    $table->unsignedTinyInteger('edad');
    $table->enum('sexo', ['M', 'F']);
    $table->string('estado_civil', 40);
    $table->string('ocupacion', 100);
    $table->boolean('aporta_ingreso')->default(false)
          ->comment('1=Si aporta, 0=No aporta');
    $table->decimal('monto_ingreso', 10, 2)->default(0)
          ->comment('Monto mensual que aporta');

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
        Schema::dropIfExists('familias');
    }
};
