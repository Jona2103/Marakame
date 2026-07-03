<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('avisos_ingreso', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo', ['paciente_proximamente', 'consejero_requerido', 'ir_a_admisiones']);
            $table->char('aspirante_id', 36);
            $table->char('id_llamada', 36)->nullable();
            $table->string('nombre_paciente', 200);
            $table->string('para_rol', 50)->nullable();        // 'jefe_clinico'
            $table->char('para_usuario_id', 36)->nullable();   // usuarios.id_usuario (UUID)
            $table->enum('estatus', ['pendiente', 'leida', 'atendida'])->default('pendiente');
            $table->char('creado_por', 36)->nullable();
            $table->char('atendido_por', 36)->nullable();
            $table->dateTime('atendido_en')->nullable();
            $table->timestamps();

            $table->index(['para_rol', 'estatus']);
            $table->index(['para_usuario_id', 'estatus']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('avisos_ingreso');
    }
};
