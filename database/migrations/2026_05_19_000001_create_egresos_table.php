<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('egresos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('patient_id');
            $table->unsignedBigInteger('admission_id');
            $table->date('fecha_egreso');
            $table->enum('tipo_egreso', [
                'alta_medica',
                'alta_voluntaria',
                'transferencia',
                'defuncion',
                'desercion',
                'fuga',
            ]);
            $table->text('motivo')->nullable();
            $table->text('recomendaciones')->nullable();
            $table->string('destino_transferencia')->nullable();
            $table->string('responsable_familiar')->nullable();
            $table->string('relacion_responsable')->nullable();
            $table->string('telefono_responsable')->nullable();
            $table->char('egresado_por', 36)->nullable();
            $table->timestamps();

            $table->foreign('patient_id')
                ->references('id')->on('patients')
                ->cascadeOnDelete();

            $table->foreign('admission_id')
                ->references('id')->on('admissions')
                ->cascadeOnDelete();

            $table->foreign('egresado_por')
                ->references('id_usuario')->on('usuarios')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('egresos');
    }
};
