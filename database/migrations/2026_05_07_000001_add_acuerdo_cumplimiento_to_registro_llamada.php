<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registro_llamada', function (Blueprint $table) {
            if (!Schema::hasColumn('registro_llamada', 'llamarle_cumplido_at')) {
                $table->timestamp('llamarle_cumplido_at')->nullable()->after('llamarle_fecha');
            }
            if (!Schema::hasColumn('registro_llamada', 'llamarle_cumplido_por')) {
                $table->string('llamarle_cumplido_por', 36)->nullable()->after('llamarle_cumplido_at');
            }
            if (!Schema::hasColumn('registro_llamada', 'esperar_llamada_cumplido_at')) {
                $table->timestamp('esperar_llamada_cumplido_at')->nullable()->after('esperar_llamada');
            }
            if (!Schema::hasColumn('registro_llamada', 'esperar_llamada_cumplido_por')) {
                $table->string('esperar_llamada_cumplido_por', 36)->nullable()->after('esperar_llamada_cumplido_at');
            }
            if (!Schema::hasColumn('registro_llamada', 'esperar_visita_cumplido_at')) {
                $table->timestamp('esperar_visita_cumplido_at')->nullable()->after('esperar_visita');
            }
            if (!Schema::hasColumn('registro_llamada', 'esperar_visita_cumplido_por')) {
                $table->string('esperar_visita_cumplido_por', 36)->nullable()->after('esperar_visita_cumplido_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('registro_llamada', function (Blueprint $table) {
            $table->dropColumn([
                'llamarle_cumplido_at',
                'llamarle_cumplido_por',
                'esperar_llamada_cumplido_at',
                'esperar_llamada_cumplido_por',
                'esperar_visita_cumplido_at',
                'esperar_visita_cumplido_por',
            ]);
        });
    }
};
