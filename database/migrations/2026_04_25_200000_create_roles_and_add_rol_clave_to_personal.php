<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Elimina la FK legacy que apunta a roles.id (tabla auxiliar vacía)
        if (Schema::hasTable('rol_modulo_permiso')) {
            $fkExists = DB::select("
                SELECT 1 FROM information_schema.TABLE_CONSTRAINTS
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = 'rol_modulo_permiso'
                  AND CONSTRAINT_NAME = 'fk_rmp_rol'
                  AND CONSTRAINT_TYPE = 'FOREIGN KEY'
            ");
            if ($fkExists) {
                DB::statement('ALTER TABLE `rol_modulo_permiso` DROP FOREIGN KEY `fk_rmp_rol`');
            }
        }

        // Recrea la tabla roles con el esquema definitivo del RBAC
        Schema::dropIfExists('roles');

        Schema::create('roles', function (Blueprint $table) {
            $table->string('clave', 60)->primary();
            $table->string('label', 100);
            $table->unsignedInteger('id_area')->nullable();
            $table->foreign('id_area')->references('id')->on('areas')->nullOnDelete();
        });

        if (! Schema::hasColumn('personal', 'rol_clave')) {
            Schema::table('personal', function (Blueprint $table) {
                $table->string('rol_clave', 60)->nullable()->after('puesto');
                $table->foreign('rol_clave')->references('clave')->on('roles')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('personal', 'rol_clave')) {
            Schema::table('personal', function (Blueprint $table) {
                $table->dropForeign(['rol_clave']);
                $table->dropColumn('rol_clave');
            });
        }

        Schema::dropIfExists('roles');
    }
};
