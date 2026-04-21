<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('persona', function (Blueprint $table) {
            // Forzar nullable en columnas que pueden venir vacías del formulario
            $table->date('fecha_nac')->nullable()->change();
            $table->unsignedTinyInteger('edad')->nullable()->change();
            $table->string('estado_civil', 50)->nullable()->change();
            $table->string('telefono', 20)->nullable()->change();
            $table->string('escolaridad', 100)->nullable()->change();
            $table->string('ocupacion', 100)->nullable()->change();
            $table->unsignedTinyInteger('hijos')->nullable()->default(0)->change();
        });
    }

    public function down(): void
    {
        //
    }
};
