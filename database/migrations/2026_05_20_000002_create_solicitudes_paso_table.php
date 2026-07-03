<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitudes_paso', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('solicitante_id'); // user.id_usuario
            $table->string('tipo_material', 100);
            $table->string('area_origen', 100)->nullable();
            $table->string('area_destino', 100);
            $table->text('descripcion');
            $table->text('justificacion')->nullable();
            $table->enum('estatus', [
                'pendiente',
                'firmado_materiales',
                'autorizado',
                'rechazado',
            ])->default('pendiente');
            $table->unsignedBigInteger('firmado_por')->nullable();
            $table->timestamp('firmado_at')->nullable();
            $table->unsignedBigInteger('autorizado_por')->nullable();
            $table->timestamp('autorizado_at')->nullable();
            $table->string('motivo_rechazo', 500)->nullable();
            $table->boolean('notificado')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitudes_paso');
    }
};
