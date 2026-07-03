<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bitacora_medica', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('patient_id');
            $table->unsignedBigInteger('admission_id')->nullable();
            $table->unsignedBigInteger('personal_id'); // médico/enfermero que registra
            $table->date('fecha');
            $table->time('hora');
            $table->enum('tipo', [
                'observacion',
                'nota_medica',
                'incidencia',
                'medicacion',
                'procedimiento',
                'seguimiento',
            ])->default('observacion');
            $table->text('descripcion');
            $table->string('firmado_por', 200)->nullable();
            $table->timestamps();

            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('cascade');
            $table->foreign('admission_id')->references('id')->on('admissions')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora_medica');
    }
};
