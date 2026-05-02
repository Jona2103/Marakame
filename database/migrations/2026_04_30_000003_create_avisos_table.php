<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('avisos', function (Blueprint $table) {
            $table->char('id_aviso', 36)->primary();
            $table->char('id_aspirante', 36)->index();
            $table->char('id_llamada', 36)->nullable();
            $table->string('tipo', 50)->default('valoracion_medica');
            $table->enum('status', ['pendiente', 'aprobado', 'rechazado'])->default('pendiente');
            $table->text('notas')->nullable();
            $table->char('id_user_creado', 36);
            $table->char('id_user_resuelto', 36)->nullable();
            $table->timestamp('resuelto_en')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('avisos');
    }
};
