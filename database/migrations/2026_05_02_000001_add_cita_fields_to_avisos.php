<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('avisos', function (Blueprint $table) {
            $table->char('id_cita', 36)->nullable()->after('id_llamada');
            $table->dateTime('fecha_hora_cita')->nullable()->after('id_cita');
        });

        // Ampliar el ENUM para incluir 'en_espera'
        DB::statement("ALTER TABLE avisos MODIFY COLUMN status ENUM('pendiente','en_espera','aprobado','rechazado') NOT NULL DEFAULT 'pendiente'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE avisos MODIFY COLUMN status ENUM('pendiente','aprobado','rechazado') NOT NULL DEFAULT 'pendiente'");

        Schema::table('avisos', function (Blueprint $table) {
            $table->dropColumn(['id_cita', 'fecha_hora_cita']);
        });
    }
};
