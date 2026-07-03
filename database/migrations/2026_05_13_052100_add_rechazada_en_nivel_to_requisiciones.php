<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('requisiciones', function (Blueprint $table) {
            $table->string('rechazada_en_nivel', 30)->nullable()->after('motivo_rechazo')
                  ->comment('Nivel donde se rechazó: jefe, recursos_materiales, administracion, direccion');
        });
    }

    public function down(): void
    {
        Schema::table('requisiciones', function (Blueprint $table) {
            $table->dropColumn('rechazada_en_nivel');
        });
    }
};
