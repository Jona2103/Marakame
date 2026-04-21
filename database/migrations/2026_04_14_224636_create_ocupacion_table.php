<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Evita errores en entornos donde esta tabla ya fue creada manualmente o por un merge previo.
        if (Schema::hasTable('ocupacion')) {
            return;
        }

        Schema::create('ocupacion', function (Blueprint $table) {
            $table->id('id_ocupacion');

            $table->uuid('id_paciente');
            $table->unsignedBigInteger('id_cama');

            $table->foreign('id_cama')
                ->references('id_cama')
                ->on('camas')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            // FK a pacientes se agrega después porque
            // pacientes se crea en migración posterior
        });

        // Agregar FK a pacientes después de que exista la tabla
        Schema::table('ocupacion', function (Blueprint $table) {
            $table->foreign('id_paciente')
                ->references('id_paciente')
                ->on('pacientes')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ocupacion');
    }
};
