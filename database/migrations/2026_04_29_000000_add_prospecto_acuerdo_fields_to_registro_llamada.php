<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registro_llamada', function (Blueprint $table) {
            if (!Schema::hasColumn('registro_llamada', 'pueblo_originario')) {
                $table->boolean('pueblo_originario')->nullable()->after('donde_tratamiento');
            }
            if (!Schema::hasColumn('registro_llamada', 'cual_pueblo')) {
                $table->string('cual_pueblo', 100)->nullable()->after('pueblo_originario');
            }
            if (!Schema::hasColumn('registro_llamada', 'orientacion_sexual')) {
                $table->string('orientacion_sexual', 50)->nullable()->after('cual_pueblo');
            }
            if (!Schema::hasColumn('registro_llamada', 'identidad_sexual')) {
                $table->string('identidad_sexual', 100)->nullable()->after('orientacion_sexual');
            }
            if (!Schema::hasColumn('registro_llamada', 'tipo_acuerdo')) {
                $table->string('tipo_acuerdo', 30)->nullable()->after('identidad_sexual')
                      ->comment('cita, redireccionamiento, otro');
            }
            if (!Schema::hasColumn('registro_llamada', 'institucion_redireccionamiento')) {
                $table->string('institucion_redireccionamiento', 200)->nullable()->after('tipo_acuerdo');
            }
        });
    }

    public function down(): void
    {
        Schema::table('registro_llamada', function (Blueprint $table) {
            $table->dropColumn([
                'pueblo_originario',
                'cual_pueblo',
                'orientacion_sexual',
                'identidad_sexual',
                'tipo_acuerdo',
                'institucion_redireccionamiento',
            ]);
        });
    }
};
