<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('valoraciones_medicas', function (Blueprint $table) {
            $table->string('redireccion_clinica', 255)->nullable()->after('apto');
        });
    }

    public function down(): void
    {
        Schema::table('valoraciones_medicas', function (Blueprint $table) {
            $table->dropColumn('redireccion_clinica');
        });
    }
};
