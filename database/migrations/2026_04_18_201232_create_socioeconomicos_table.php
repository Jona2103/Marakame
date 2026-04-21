<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('socioeconomico', function (Blueprint $table) {
    $table->uuid('id_socioeconomico')->primary()->default(DB::raw('(UUID())'));

            $table->string('foto', 255)->nullable();
            $table->uuid('id_solicitante');
            $table->uuid('id_paciente');

            // I. Datos generales del solicitante
            $table->date('se_fecha')->nullable();
            $table->string('se_nombre_completo', 200)->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->string('lugar_nacimiento', 150)->nullable();
            $table->unsignedTinyInteger('se_edad')->nullable();
            $table->enum('sexo', ['M', 'F'])->nullable();
            $table->string('escolaridad', 100)->nullable();
            $table->string('estado_civil', 40)->nullable();
            $table->string('direccion_calle', 255)->nullable();
            $table->string('colonia', 100)->nullable();
            $table->string('municipio', 100)->nullable();
            $table->string('cp', 10)->nullable();
            $table->string('estado', 80)->nullable();
            $table->string('tel_fijo', 20)->nullable();
            $table->string('celular', 20)->nullable();
            $table->string('tarjeta', 100)->nullable();

            // Beneficiario
            $table->string('beneficiario_nombre', 200)->nullable();
            $table->date('beneficiario_fecha_nac')->nullable();
            $table->string('beneficiario_lugar_nac', 150)->nullable();
            $table->unsignedTinyInteger('beneficiario_edad')->nullable();
            $table->enum('beneficiario_sexo', ['M', 'F'])->nullable();
            $table->string('beneficiario_escolaridad', 100)->nullable();
            $table->string('beneficiario_ocupacion', 100)->nullable();
            $table->string('beneficiario_estado_civil', 40)->nullable();
            $table->string('beneficiario_direccion', 255)->nullable();
            $table->string('beneficiario_tel_fijo', 20)->nullable();
            $table->string('beneficiario_celular', 20)->nullable();

            // II. Empleo
            $table->enum('empleo_actual', ['si', 'no'])->nullable();
            $table->string('empresa', 100)->nullable();
            $table->string('puesto', 100)->nullable();
            $table->string('antiguedad', 60)->nullable();
            $table->string('horario', 50)->nullable();
            $table->decimal('ingreso_mensual', 10, 2)->nullable();
            $table->decimal('otros_ingresos', 10, 2)->nullable();
            $table->integer('no_dependientes')->nullable();
            $table->unsignedTinyInteger('ocupacion_categoria')->nullable()
                  ->comment('0=Desempleado 1=Obrero 2=Profesional 3=Empresario');

            // Conyuge
            $table->string('conyuge_ocupacion', 100)->nullable();
            $table->string('conyuge_empresa', 150)->nullable();
            $table->string('conyuge_antiguedad', 60)->nullable();
            $table->decimal('conyuge_ingreso', 10, 2)->nullable();

            // Aportaciones e ingresos/egresos
            $table->enum('otro_aporta', ['si', 'no'])->nullable();
            $table->json('aportaciones')->nullable();
            $table->json('ingresos_detalle')->nullable();
            $table->json('egresos_detalle')->nullable();
            $table->decimal('ingresos_totales', 10, 2)->nullable();
            $table->decimal('egresos_totales', 10, 2)->nullable();
            $table->enum('balance_tipo', ['deficit', 'superavit'])->nullable();

            // III. Transporte
            $table->enum('tiene_auto', ['si', 'no'])->nullable();
            $table->unsignedTinyInteger('cantidad_autos')->default(0);
            $table->unsignedTinyInteger('auto_categoria')->nullable()
                  ->comment('0=Ninguno 1=1-2autos 2=Mas de 2');

            // IV. Salud
            $table->string('numero_seguro', 50)->nullable();
            $table->string('issste', 60)->nullable();
            $table->string('imss', 60)->nullable();
            $table->string('seguro_popular', 60)->nullable();
            $table->string('consulta_particular', 60)->nullable();
            $table->decimal('costo_consultas', 10, 2)->nullable();
            $table->integer('familia_consultas')->nullable();

            // V. Adicciones
            $table->string('alcoholismo', 150)->nullable();
            $table->string('ludopatia', 150)->nullable();
            $table->string('drogadiccion', 150)->nullable();
            $table->string('otros', 150)->nullable();
            $table->text('relacion_familiar')->nullable();

            // VI. Vivienda
            $table->string('regimen_vivienda', 50)->nullable();
            $table->string('tipo_vivienda', 50)->nullable();
            $table->integer('habitaciones')->nullable();
            $table->string('caracteristicas', 255)->nullable();
            $table->string('material_construccion', 100)->nullable();
            $table->string('banos', 10)->nullable();
            $table->string('otros_espacios', 150)->nullable();
            $table->unsignedTinyInteger('material_piso')->nullable();
            $table->unsignedTinyInteger('material_muros')->nullable();
            $table->unsignedTinyInteger('material_techo')->nullable();

            // VII. Resultado
            $table->integer('puntos')->nullable();
            $table->decimal('costo_tratamiento', 10, 2)->nullable();

            // VIII. Observaciones
            $table->text('observaciones')->nullable();
            $table->text('diagnostico')->nullable();
            $table->text('observaciones_ts')->nullable();
            $table->text('observaciones_visita')->nullable();

            // Firmas
            $table->string('firma_solicitante', 200)->nullable();
            $table->string('firma_trabajador_social', 200)->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_solicitante')
                  ->references('id_solicitante')->on('solicitante')
                  ->onDelete('cascade')->onUpdate('cascade');

            $table->foreign('id_paciente')
                  ->references('id_paciente')->on('pacientes')
                  ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('socioeconomico'); 
    }
};