<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consentimientos', function (Blueprint $table) {
            $table->id();
            $table->char('id_llamada', 36)->unique();
            $table->string('firmante', 255);
            $table->string('parentesco', 100);
            $table->enum('tipo_firmante', ['paciente', 'familiar', 'representante_legal']);
            $table->date('fecha_firma');
            $table->string('texto_version', 20)->default('1.0');
            $table->char('registrado_por', 36)->nullable();
            $table->timestamps();

            $table->foreign('id_llamada')
                  ->references('id_llamada')
                  ->on('registro_llamada')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consentimientos');
    }
};
