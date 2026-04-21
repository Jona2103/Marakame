<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('persona', function (Blueprint $table) {
            $table->uuid('id_persona')->primary()->default(DB::raw('(UUID())'));

            $table->uuid('id_llamada')->nullable()
                  ->comment('Registro de llamada donde se captó a esta persona');

            $table->string('nombre', 150);
            $table->date('fecha_nac')->nullable();
            $table->unsignedTinyInteger('edad')->nullable();
            $table->enum('sexo', ['M', 'F'])->nullable();
            $table->string('estado_civil', 50)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('tel_casa', 20)->nullable();
            $table->string('celular', 20)->nullable();
            $table->string('tel_contacto', 20)->nullable();
            $table->string('direccion', 255)->nullable();
            $table->string('lugar_nacimiento', 100)->nullable();
            $table->string('origen', 100)->nullable();
            $table->string('escolaridad', 100)->nullable();
            $table->string('ocupacion', 100)->nullable();
            $table->unsignedTinyInteger('hijos')->default(0);
            $table->string('cp', 10)->nullable();
            $table->string('lugar', 100)->nullable()
                  ->comment('Ciudad / Estado donde reside');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('persona');
    }
};