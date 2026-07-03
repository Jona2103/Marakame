<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Expand ENUM: add pendiente_jefa_adm between pendiente_administracion and pendiente_direccion
        DB::statement("
            ALTER TABLE requisiciones
            MODIFY COLUMN estatus ENUM(
                'borrador',
                'pendiente_jefe',
                'pendiente_administracion',
                'pendiente_jefa_adm',
                'pendiente_direccion',
                'aprobada',
                'rechazada'
            ) NOT NULL DEFAULT 'borrador'
        ");

        Schema::table('requisiciones', function (Blueprint $table) {
            $table->boolean('aprobacion_jefa_adm')->default(false)->after('administracion_aprobado_en');
            $table->foreignId('jefa_adm_usuario_id')->nullable()->after('aprobacion_jefa_adm')
                  ->constrained('users')->nullOnDelete();
            $table->datetime('jefa_adm_aprobado_en')->nullable()->after('jefa_adm_usuario_id');
        });
    }

    public function down(): void
    {
        Schema::table('requisiciones', function (Blueprint $table) {
            $table->dropForeign(['jefa_adm_usuario_id']);
            $table->dropColumn(['aprobacion_jefa_adm', 'jefa_adm_usuario_id', 'jefa_adm_aprobado_en']);
        });

        DB::statement("
            ALTER TABLE requisiciones
            MODIFY COLUMN estatus ENUM(
                'borrador',
                'pendiente_jefe',
                'pendiente_administracion',
                'pendiente_direccion',
                'aprobada',
                'rechazada'
            ) NOT NULL DEFAULT 'borrador'
        ");
    }
};
