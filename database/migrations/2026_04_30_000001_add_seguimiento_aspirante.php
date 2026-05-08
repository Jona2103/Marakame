<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('aspirante', function (Blueprint $table) {
            $table->boolean('redireccionado')->default(false)->after('etapa');
            $table->timestamp('etapa_actualizado_en')->nullable()->after('redireccionado');
            $table->char('etapa_actualizado_por', 36)->nullable()->after('etapa_actualizado_en');
        });

        Schema::create('etapa_bitacora', function (Blueprint $table) {
            $table->id();
            $table->string('id_aspirante', 36)->index();
            $table->tinyInteger('etapa_anterior')->unsigned()->nullable();
            $table->tinyInteger('etapa_nueva')->unsigned();
            $table->boolean('redireccionado')->default(false);
            $table->text('notas')->nullable();
            $table->char('id_user', 36);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('etapa_bitacora');
        Schema::table('aspirante', function (Blueprint $table) {
            $table->dropColumn(['redireccionado', 'etapa_actualizado_en', 'etapa_actualizado_por']);
        });
    }
};
