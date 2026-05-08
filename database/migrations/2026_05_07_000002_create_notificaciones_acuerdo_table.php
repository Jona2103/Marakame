<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notificaciones_acuerdo', function (Blueprint $table) {
            $table->id();
            $table->uuid('id_llamada');
            $table->enum('tipo', ['llamarle', 'esperar_llamada', 'esperar_visita']);
            $table->date('fecha_acuerdo');
            $table->string('id_user', 36)->nullable()->comment('Usuario destinatario; null = todos los asesores');
            $table->timestamp('leido_at')->nullable();
            $table->timestamps();

            $table->unique(['id_llamada', 'tipo', 'id_user'], 'uniq_acuerdo_user');
            $table->index(['id_user', 'leido_at'], 'idx_user_leido');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notificaciones_acuerdo');
    }
};
