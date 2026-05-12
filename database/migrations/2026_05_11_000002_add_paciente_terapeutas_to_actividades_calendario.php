<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('actividades_calendario', function (Blueprint $table) {
            $table->string('expediente_id', 36)->nullable()->after('activo');
            $table->json('terapeutas_ids')->nullable()->after('expediente_id');
            $table->string('paciente_nombre', 200)->nullable()->after('terapeutas_ids');
        });
    }

    public function down(): void
    {
        Schema::table('actividades_calendario', function (Blueprint $table) {
            $table->dropColumn(['expediente_id', 'terapeutas_ids', 'paciente_nombre']);
        });
    }
};
