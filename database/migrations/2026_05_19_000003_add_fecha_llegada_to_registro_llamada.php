<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registro_llamada', function (Blueprint $table) {
            $table->timestamp('fecha_llegada')->nullable()->after('status');
            $table->char('llegada_registrada_por', 36)->nullable()->after('fecha_llegada');

            $table->foreign('llegada_registrada_por')
                ->references('id_usuario')->on('usuarios')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('registro_llamada', function (Blueprint $table) {
            $table->dropForeign(['llegada_registrada_por']);
            $table->dropColumn(['fecha_llegada', 'llegada_registrada_por']);
        });
    }
};
