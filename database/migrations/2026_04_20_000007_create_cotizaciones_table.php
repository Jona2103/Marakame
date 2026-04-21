<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cotizaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_compra_id')->constrained('ordenes_compra')->cascadeOnDelete();
            $table->string('proveedor_nombre');
            $table->string('proveedor_rfc', 13)->nullable();
            $table->decimal('monto_total', 14, 2);
            $table->date('fecha_cotizacion');
            $table->string('ruta_documento')->nullable();
            $table->boolean('es_seleccionada')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cotizaciones');
    }
};
