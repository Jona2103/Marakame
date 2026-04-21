<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facturas_globales', function (Blueprint $table) {
            $table->id();
            $table->string('folio_factura', 20)->unique();
            $table->date('fecha_emision');
            $table->tinyInteger('mes_cubierto');
            $table->smallInteger('anio_cubierto');
            $table->decimal('monto_total', 14, 2);
            $table->foreignId('recibo_inicio_id')->constrained('receipts')->restrictOnDelete();
            $table->foreignId('recibo_fin_id')->constrained('receipts')->restrictOnDelete();
            $table->integer('cantidad_recibos');
            $table->string('uuid_cfdi')->nullable();
            $table->string('ruta_xml')->nullable();
            $table->string('ruta_pdf')->nullable();
            $table->foreignId('creado_por')->constrained('users')->restrictOnDelete();
            $table->enum('estatus', ['borrador', 'emitida', 'cancelada'])->default('borrador');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['anio_cubierto', 'mes_cubierto']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facturas_globales');
    }
};
