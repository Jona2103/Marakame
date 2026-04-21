<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── persona: hacer nullable todo lo que no viene siempre del formulario ──
        Schema::table('persona', function (Blueprint $table) {
            $table->string('nombre', 150)->nullable()->change();
            $table->string('sexo', 1)->nullable()->default(null)->change();
            $table->date('fecha_nac')->nullable()->change();
            $table->unsignedTinyInteger('edad')->nullable()->change();
            $table->string('estado_civil', 50)->nullable()->change();
            $table->string('telefono', 20)->nullable()->change();
            $table->string('tel_casa', 20)->nullable()->change();
            $table->string('celular', 20)->nullable()->change();
            $table->string('tel_contacto', 20)->nullable()->change();
            $table->string('direccion', 255)->nullable()->change();
            $table->string('lugar_nacimiento', 100)->nullable()->change();
            $table->string('origen', 100)->nullable()->change();
            $table->string('escolaridad', 100)->nullable()->change();
            $table->string('ocupacion', 100)->nullable()->change();
            $table->unsignedTinyInteger('hijos')->nullable()->default(0)->change();
            $table->string('cp', 10)->nullable()->change();
            $table->string('lugar', 100)->nullable()->change();
        });

        // ── solicitante: id_persona ya existe, solo asegurar nullable donde aplique ──
        Schema::table('solicitante', function (Blueprint $table) {
            if (!Schema::hasColumn('solicitante', 'created_at')) {
                $table->timestamps();
            }
            if (!Schema::hasColumn('solicitante', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        // ── aspirante: mismo patrón ──
        Schema::table('aspirante', function (Blueprint $table) {
            $table->uuid('id_solicitante')->nullable()->change();
            if (!Schema::hasColumn('aspirante', 'created_at')) {
                $table->timestamps();
            }
            if (!Schema::hasColumn('aspirante', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        //
    }
};
