<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('historias_clinicas', function (Blueprint $table) {
            $table->text('padecimiento_actual')->nullable()->after('religion');
            $table->text('ant_personales')->nullable()->after('ant_familiares');
            $table->text('ant_alto_riesgo')->nullable()->after('ant_personales');
            $table->text('psicobiografia')->nullable()->after('ant_alto_riesgo');
            $table->text('int_sistemas')->nullable()->after('int_neuropsiquiatrico');
            $table->decimal('exp_peso_ideal', 5, 1)->nullable()->after('exp_talla');
            $table->decimal('exp_saturacion', 5, 2)->nullable()->after('exp_peso_ideal');
            $table->text('exp_genitales')->nullable()->after('exp_abdomen');
            $table->text('exp_columna')->nullable()->after('exp_genitales');
            $table->text('exp_neurologica')->nullable()->after('exp_extremidades');
            $table->text('exp_laboratorio')->nullable()->after('exp_neurologica');
            $table->text('terapeuticas_previas')->nullable()->after('exp_laboratorio');
            $table->text('dx_observaciones')->nullable()->after('diagnosticos');
            $table->text('pronostico_vida')->nullable()->after('dx_observaciones');
            $table->text('pronostico_funcion')->nullable()->after('pronostico_vida');
            $table->text('tratamiento_sugerido')->nullable()->after('recomendaciones');
        });
    }

    public function down(): void
    {
        Schema::table('historias_clinicas', function (Blueprint $table) {
            $table->dropColumn([
                'padecimiento_actual','ant_personales','ant_alto_riesgo',
                'psicobiografia','int_sistemas','exp_peso_ideal','exp_saturacion',
                'exp_genitales','exp_columna','exp_neurologica','exp_laboratorio',
                'terapeuticas_previas','dx_observaciones','pronostico_vida',
                'pronostico_funcion','tratamiento_sugerido',
            ]);
        });
    }
};
