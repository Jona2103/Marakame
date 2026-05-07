<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notificaciones_jefe', function (Blueprint $table) {
            $table->boolean('leido_por_solicitante')->default(false)->after('atendido_en');
        });
    }

    public function down(): void
    {
        Schema::table('notificaciones_jefe', function (Blueprint $table) {
            $table->dropColumn('leido_por_solicitante');
        });
    }
};
