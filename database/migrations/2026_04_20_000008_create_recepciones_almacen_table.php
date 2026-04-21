<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recepciones_almacen', function (Blueprint $table) {
            $table->id();
            $table->string('folio_recepcion', 20)->unique();
            $table->foreignId('orden_compra_id')->constrained('ordenes_compra')->restrictOnDelete();
            $table->string('proveedor_nombre');
            $table->string('numero_factura_proveedor');
            $table->decimal('monto_factura', 14, 2);
            $table->date('fecha_recepcion');
            $table->date('fecha_pago_programada');
            $table->foreignId('recibido_por')->constrained('users')->restrictOnDelete();
            $table->boolean('coincide_orden_compra')->default(true);
            $table->text('motivo_rechazo')->nullable();
            // Contra-recibo
            $table->string('folio_contra_recibo', 30)->unique()->nullable();
            $table->datetime('contra_recibo_emitido_en')->nullable();
            $table->enum('estatus', ['pendiente', 'aceptada', 'rechazada', 'parcial'])->default('pendiente');
            $table->timestamps();
            $table->softDeletes();

            $table->index('estatus');
            $table->index('fecha_recepcion');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recepciones_almacen');
    }
};
