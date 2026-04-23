<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── aspirante: parentesco_otro ─────────────────────────────────
        Schema::table('aspirante', function (Blueprint $table) {
            $table->string('parentesco_otro', 100)->nullable()->after('parentesco');
        });

        // ── socioeconomico: nuevos campos ──────────────────────────────
        Schema::table('socioeconomico', function (Blueprint $table) {
            $table->string('banos_otro_especifica', 200)->nullable()->after('banos');
            $table->string('material_piso_otro', 150)->nullable()->after('material_piso');
            $table->string('material_muros_otro', 150)->nullable()->after('material_muros');
            $table->string('material_techo_otro', 150)->nullable()->after('material_techo');
            $table->json('adicciones_detalle')->nullable()
                  ->comment('[{tipo, cantidad, unidad, frecuencia_num, frecuencia_periodo}]')
                  ->after('relacion_familiar');
        });

        // Eliminar columnas antiguas de adicciones (reemplazadas por JSON)
        Schema::table('socioeconomico', function (Blueprint $table) {
            $table->dropColumn([
                'adiccion_alcoholismo',
                'adiccion_tca_ludopatia',
                'adiccion_drogadiccion',
                'adiccion_otros',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('aspirante', function (Blueprint $table) {
            $table->dropColumn('parentesco_otro');
        });

        Schema::table('socioeconomico', function (Blueprint $table) {
            $table->dropColumn([
                'banos_otro_especifica', 'material_piso_otro',
                'material_muros_otro', 'material_techo_otro', 'adicciones_detalle',
            ]);
            $table->string('adiccion_alcoholismo', 150)->nullable();
            $table->string('adiccion_tca_ludopatia', 150)->nullable();
            $table->string('adiccion_drogadiccion', 150)->nullable();
            $table->string('adiccion_otros', 150)->nullable();
        });
    }
};
