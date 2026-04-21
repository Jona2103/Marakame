<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('requisiciones', function (Blueprint $table) {
            $table->id();
            $table->string('folio_requisicion', 20)->unique();
            $table->date('fecha_solicitud');
            $table->string('area_solicitante');
            $table->integer('numero_consecutivo');
            $table->text('justificacion');
            // Firma / aprobación Jefe de Área
            $table->boolean('aprobacion_jefe_area')->default(false);
            $table->foreignId('jefe_area_usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->datetime('jefe_area_aprobado_en')->nullable();
            // Firma / aprobación Administración
            $table->boolean('aprobacion_administracion')->default(false);
            $table->foreignId('administracion_usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->datetime('administracion_aprobado_en')->nullable();
            // Firma / aprobación Dirección
            $table->boolean('aprobacion_direccion')->default(false);
            $table->foreignId('direccion_usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->datetime('direccion_aprobado_en')->nullable();
            $table->enum('estatus', [
                'borrador', 'pendiente_jefe', 'pendiente_administracion',
                'pendiente_direccion', 'aprobada', 'rechazada',
            ])->default('borrador');
            $table->foreignId('creado_por')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('estatus');
            $table->index('fecha_solicitud');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requisiciones');
    }
};
