<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('socioeconomico', function (Blueprint $table) {
            $table->unsignedTinyInteger('nivel1_pts')->nullable()->after('puntos')
                  ->comment('Puntos Nivel I: ingresos (0-3) + balance (0-1)');
            $table->unsignedTinyInteger('nivel2_pts')->nullable()->after('nivel1_pts')
                  ->comment('Puntos Nivel II: vehículos 2020+ (0-2)');
            $table->unsignedTinyInteger('nivel3_pts')->nullable()->after('nivel2_pts')
                  ->comment('Puntos Nivel III: vivienda según régimen (0-2)');
            $table->unsignedTinyInteger('dias_tratamiento')->nullable()->after('nivel3_pts')
                  ->comment('35 días por defecto, 45 si TCA o Ludopatía');
        });

        Schema::table('vehiculos', function (Blueprint $table) {
            $table->unsignedSmallInteger('anio')->nullable()->after('modelo')
                  ->comment('Año del vehículo — para scoring 2020+');
        });
    }

    public function down(): void
    {
        Schema::table('socioeconomico', function (Blueprint $table) {
            $table->dropColumn(['nivel1_pts', 'nivel2_pts', 'nivel3_pts', 'dias_tratamiento']);
        });

        Schema::table('vehiculos', function (Blueprint $table) {
            $table->dropColumn('anio');
        });
    }
};
