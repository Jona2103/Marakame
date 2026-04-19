<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('id_usuario')
                  ->constrained('usuarios', 'id_usuario')
                  ->cascadeOnDelete();
            $table->string('nombre');
            $table->string('apellido');
            $table->string('area');
            $table->string('puesto');
            $table->string('telefono')->nullable();
            $table->decimal('sueldo', 10, 2)->nullable();
            $table->date('fecha_ingreso')->nullable();
            $table->string('rfc', 13)->nullable();
            $table->string('reg_pat_imss')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal');
    }
};
