<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transferencias_bancarias', function (Blueprint $table) {
            $table->id();
            $table->string('folio_transferencia', 20)->unique();
            $table->foreignId('recepcion_almacen_id')->constrained('recepciones_almacen')->restrictOnDelete();
            $table->foreignId('orden_compra_id')->constrained('ordenes_compra')->restrictOnDelete();
            $table->foreignId('requisicion_id')->constrained('requisiciones')->restrictOnDelete();
            // Datos bancarios (formato Marakame)
            $table->string('cuenta_ordenante');
            $table->string('razon_social_beneficiario');
            $table->string('cuenta_beneficiario');
            $table->string('clabe_beneficiario', 18);
            $table->string('rfc_beneficiario', 13);
            $table->string('moneda', 3)->default('MXN');
            $table->decimal('monto_transferencia', 14, 2);
            $table->decimal('monto_iva', 12, 2)->default(0);
            $table->date('fecha_transferencia');
            $table->string('referencia')->nullable();
            $table->string('concepto_pago');
            $table->decimal('monto_comision', 10, 2)->default(0);
            // Validaciones del expediente
            $table->boolean('factura_validada')->default(false);
            $table->boolean('cumple_fiscal')->default(false);
            $table->string('clave_rastreo_banco')->nullable();
            $table->string('confirmacion_banco')->nullable();
            $table->enum('estatus', [
                'pendiente_validacion', 'validada', 'autorizada', 'transferida', 'rechazada',
            ])->default('pendiente_validacion');
            $table->foreignId('validado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('autorizado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->datetime('transferido_en')->nullable();
            $table->foreignId('creado_por')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('estatus');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transferencias_bancarias');
    }
};
