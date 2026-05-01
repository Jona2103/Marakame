<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actividades_calendario', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 200);
            $table->text('descripcion')->nullable();
            $table->enum('tipo_evento', ['recurrente', 'puntual'])->default('recurrente');
            $table->enum('tipo_sesion', ['grupo', 'individual'])->default('grupo');
            $table->unsignedTinyInteger('dia_semana')->nullable()->comment('1=Lun, 7=Dom (isoWeekday)');
            $table->date('fecha')->nullable();
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->string('color', 20)->default('#8B1A2B');
            $table->char('creado_por', 36);
            $table->enum('estatus', ['pendiente', 'aprobada', 'rechazada'])->default('aprobada');
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->foreign('creado_por')->references('id_usuario')->on('usuarios')->restrictOnDelete();
            $table->index('estatus');
            $table->index('tipo_evento');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actividades_calendario');
    }
};