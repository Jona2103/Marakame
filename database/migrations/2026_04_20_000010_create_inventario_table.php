<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventario', function (Blueprint $table) {
            $table->id();
            $table->string('sku', 30)->unique();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->string('categoria');
            $table->string('unidad');
            $table->integer('stock_actual')->default(0);
            $table->integer('stock_minimo')->default(0);
            $table->string('ubicacion')->nullable();
            $table->date('ultima_fecha_restock')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('categoria');
            $table->index('stock_actual');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventario');
    }
};
