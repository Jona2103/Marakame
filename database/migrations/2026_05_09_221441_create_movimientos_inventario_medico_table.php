<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('movimientos_inventario_medico', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventario_medico_id')->constrained('inventario_medico')->cascadeOnDelete();
            $table->enum('tipo_movimiento', ['entrada', 'salida', 'ajuste']);
            $table->integer('cantidad');
            $table->string('tipo_referencia')->nullable(); // e.g. 'TransferenciaProducto', 'UsoPaciente', 'Manual'
            $table->unsignedBigInteger('referencia_id')->nullable();
            $table->text('notas')->nullable();
            $table->uuid('creado_por');
            $table->foreign('creado_por')->references('id_usuario')->on('usuarios')->restrictOnDelete();
            $table->timestamps();

            $table->index(['inventario_medico_id', 'tipo_movimiento'], 'idx_mov_med_inv_tipo');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimientos_inventario_medico');
    }
};
