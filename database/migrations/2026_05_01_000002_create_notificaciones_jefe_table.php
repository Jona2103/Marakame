<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notificaciones_jefe', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo', ['sesion_individual', 'consejero_solicitado'])->default('sesion_individual');
            $table->string('titulo', 200);
            $table->text('descripcion')->nullable();
            $table->string('para_rol', 50)->default('jefe_clinico');
            $table->char('solicitado_por', 36);
            $table->unsignedBigInteger('referencia_id')->nullable();
            $table->enum('estatus', ['pendiente', 'aprobado', 'rechazado'])->default('pendiente');
            $table->char('atendido_por', 36)->nullable();
            $table->timestamp('atendido_en')->nullable();
            $table->timestamps();

            $table->foreign('solicitado_por')->references('id_usuario')->on('usuarios')->restrictOnDelete();
            $table->index('estatus');
            $table->index('para_rol');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notificaciones_jefe');
    }
};