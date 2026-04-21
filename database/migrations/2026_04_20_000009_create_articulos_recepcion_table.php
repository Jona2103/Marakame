<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articulos_recepcion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recepcion_almacen_id')->constrained('recepciones_almacen')->cascadeOnDelete();
            $table->foreignId('articulo_orden_compra_id')->nullable()->constrained('articulos_orden_compra')->nullOnDelete();
            $table->string('descripcion');
            $table->integer('cantidad_ordenada');
            $table->integer('cantidad_recibida');
            $table->string('unidad');
            $table->date('fecha_caducidad')->nullable();
            $table->boolean('aceptado')->default(true);
            $table->string('nota_rechazo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articulos_recepcion');
    }
};
