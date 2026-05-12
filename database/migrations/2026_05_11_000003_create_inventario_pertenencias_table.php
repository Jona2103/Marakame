<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventario_pertenencias', function (Blueprint $table) {
            $table->id();
            $table->string('expediente_id', 36);
            $table->string('personal_id', 50);
            $table->date('fecha');
            $table->json('ropa')->nullable();
            $table->json('calzado')->nullable();
            $table->json('higiene')->nullable();
            $table->string('paciente_nombre', 200)->nullable();
            $table->string('terapeuta_nombre', 200)->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->index('expediente_id');
            $table->index('personal_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventario_pertenencias');
    }
};
