<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('persona', function (Blueprint $table) {
            if (!Schema::hasColumn('persona', 'id_llamada')) {
                $table->uuid('id_llamada')->nullable()->after('id_persona');
            }
            if (!Schema::hasColumn('persona', 'fecha_nac')) {
                $table->date('fecha_nac')->nullable();
            }
            if (!Schema::hasColumn('persona', 'edad')) {
                $table->unsignedTinyInteger('edad')->nullable();
            }
            if (!Schema::hasColumn('persona', 'sexo')) {
                $table->enum('sexo', ['M', 'F'])->nullable();
            }
            if (!Schema::hasColumn('persona', 'estado_civil')) {
                $table->string('estado_civil', 50)->nullable();
            }
            if (!Schema::hasColumn('persona', 'telefono')) {
                $table->string('telefono', 20)->nullable();
            }
            if (!Schema::hasColumn('persona', 'tel_casa')) {
                $table->string('tel_casa', 20)->nullable();
            }
            if (!Schema::hasColumn('persona', 'celular')) {
                $table->string('celular', 20)->nullable();
            }
            if (!Schema::hasColumn('persona', 'tel_contacto')) {
                $table->string('tel_contacto', 20)->nullable();
            }
            if (!Schema::hasColumn('persona', 'direccion')) {
                $table->string('direccion', 255)->nullable();
            }
            if (!Schema::hasColumn('persona', 'lugar_nacimiento')) {
                $table->string('lugar_nacimiento', 100)->nullable();
            }
            if (!Schema::hasColumn('persona', 'origen')) {
                $table->string('origen', 100)->nullable();
            }
            if (!Schema::hasColumn('persona', 'escolaridad')) {
                $table->string('escolaridad', 100)->nullable();
            }
            if (!Schema::hasColumn('persona', 'ocupacion')) {
                $table->string('ocupacion', 100)->nullable();
            }
            if (!Schema::hasColumn('persona', 'hijos')) {
                $table->unsignedTinyInteger('hijos')->default(0);
            }
            if (!Schema::hasColumn('persona', 'cp')) {
                $table->string('cp', 10)->nullable();
            }
            if (!Schema::hasColumn('persona', 'lugar')) {
                $table->string('lugar', 100)->nullable();
            }
            if (!Schema::hasColumn('persona', 'created_at')) {
                $table->timestamps();
            }
            if (!Schema::hasColumn('persona', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('persona', function (Blueprint $table) {
            $table->dropColumn([
                'id_llamada', 'fecha_nac', 'edad', 'sexo', 'estado_civil',
                'telefono', 'tel_casa', 'celular', 'tel_contacto',
                'direccion', 'lugar_nacimiento', 'origen', 'escolaridad',
                'ocupacion', 'hijos', 'cp', 'lugar',
            ]);
            $table->dropTimestamps();
            $table->dropSoftDeletes();
        });
    }
};
