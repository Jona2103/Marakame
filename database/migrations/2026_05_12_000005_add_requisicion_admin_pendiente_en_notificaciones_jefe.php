<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(
            "ALTER TABLE `notificaciones_jefe`
             MODIFY COLUMN `tipo`
             ENUM('sesion_individual','consejero_solicitado','solicitud_eliminacion','sesion_eliminada','requisicion_med_pendiente','requisicion_ads_pendiente','requisicion_cli_pendiente','requisicion_admin_pendiente')
             NOT NULL DEFAULT 'sesion_individual'"
        );
    }

    public function down(): void
    {
        DB::statement(
            "ALTER TABLE `notificaciones_jefe`
             MODIFY COLUMN `tipo`
             ENUM('sesion_individual','consejero_solicitado','solicitud_eliminacion','sesion_eliminada','requisicion_med_pendiente','requisicion_ads_pendiente')
             NOT NULL DEFAULT 'sesion_individual'"
        );
    }
};
