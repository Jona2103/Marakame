<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('requisiciones', function (Blueprint $table) {
            $table->date('fecha_necesaria')->nullable()->after('fecha_solicitud');
            $table->decimal('total_estimado', 14, 2)->nullable()->after('justificacion');
            $table->string('origen_clinico_type', 100)->nullable()->after('total_estimado');
            $table->unsignedBigInteger('origen_clinico_id')->nullable()->after('origen_clinico_type');
            $table->text('motivo_rechazo')->nullable()->after('estatus');
        });

        Schema::table('articulos_requisicion', function (Blueprint $table) {
            if (! Schema::hasColumn('articulos_requisicion', 'suministro_id')) {
                $table->unsignedBigInteger('suministro_id')->nullable()->after('requisicion_id');
                $table->foreign('suministro_id')->references('id')->on('suministros')->nullOnDelete();
            }
            $table->string('nombre_producto', 200)->nullable()->after('suministro_id');
            $table->decimal('precio_unitario', 12, 2)->nullable()->after('cantidad_aprobada');
        });

        // Extender enum tipo en notificaciones_jefe
        DB::statement(
            "ALTER TABLE `notificaciones_jefe` MODIFY `tipo`
             ENUM('sesion_individual','consejero_solicitado','requisicion_med_pendiente')
             NOT NULL DEFAULT 'sesion_individual'"
        );
    }

    public function down(): void
    {
        Schema::table('requisiciones', function (Blueprint $table) {
            $table->dropColumn([
                'fecha_necesaria', 'total_estimado',
                'origen_clinico_type', 'origen_clinico_id',
                'motivo_rechazo',
            ]);
        });

        Schema::table('articulos_requisicion', function (Blueprint $table) {
            if (Schema::hasColumn('articulos_requisicion', 'nombre_producto')) {
                $table->dropColumn(['nombre_producto', 'precio_unitario']);
            }
        });

        DB::statement(
            "ALTER TABLE `notificaciones_jefe` MODIFY `tipo`
             ENUM('sesion_individual','consejero_solicitado')
             NOT NULL DEFAULT 'sesion_individual'"
        );
    }
};
