<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordenes_compra', function (Blueprint $table) {
            $table->id();
            $table->string('folio_orden', 20)->unique();
            $table->foreignId('requisicion_id')->constrained('requisiciones')->restrictOnDelete();
            $table->string('proveedor_nombre');
            $table->string('proveedor_rfc', 13)->nullable();
            $table->date('fecha_orden');
            $table->boolean('es_compra_mayor')->default(false);
            $table->text('justificacion');
            $table->decimal('monto_total', 14, 2)->default(0);
            $table->enum('estatus', [
                'borrador', 'pendiente_cotizaciones', 'cotizada', 'autorizada', 'completada', 'cancelada',
            ])->default('borrador');
            $table->foreignId('autorizado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->datetime('autorizado_en')->nullable();
            $table->foreignId('creado_por')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('estatus');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordenes_compra');
    }
};
