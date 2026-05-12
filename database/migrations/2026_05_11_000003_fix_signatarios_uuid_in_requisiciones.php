<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Drop legacy FKs to users.id (bigint)
        Schema::table('requisiciones', function ($table) {
            $table->dropForeign('requisiciones_jefe_area_usuario_id_foreign');
            $table->dropForeign('requisiciones_administracion_usuario_id_foreign');
            $table->dropForeign('requisiciones_direccion_usuario_id_foreign');
        });

        // 2) Change column types from bigint to char(36) for UUIDs (usuarios.id_usuario)
        //    Raw SQL evita la dependencia de doctrine/dbal para ->change().
        DB::statement('ALTER TABLE requisiciones MODIFY jefe_area_usuario_id CHAR(36) NULL');
        DB::statement('ALTER TABLE requisiciones MODIFY administracion_usuario_id CHAR(36) NULL');
        DB::statement('ALTER TABLE requisiciones MODIFY direccion_usuario_id CHAR(36) NULL');

        // 3) Recreate FKs pointing to usuarios.id_usuario
        Schema::table('requisiciones', function ($table) {
            $table->foreign('jefe_area_usuario_id')
                  ->references('id_usuario')->on('usuarios')->nullOnDelete();
            $table->foreign('administracion_usuario_id')
                  ->references('id_usuario')->on('usuarios')->nullOnDelete();
            $table->foreign('direccion_usuario_id')
                  ->references('id_usuario')->on('usuarios')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('requisiciones', function ($table) {
            $table->dropForeign('requisiciones_jefe_area_usuario_id_foreign');
            $table->dropForeign('requisiciones_administracion_usuario_id_foreign');
            $table->dropForeign('requisiciones_direccion_usuario_id_foreign');
        });

        DB::statement('ALTER TABLE requisiciones MODIFY jefe_area_usuario_id BIGINT UNSIGNED NULL');
        DB::statement('ALTER TABLE requisiciones MODIFY administracion_usuario_id BIGINT UNSIGNED NULL');
        DB::statement('ALTER TABLE requisiciones MODIFY direccion_usuario_id BIGINT UNSIGNED NULL');

        Schema::table('requisiciones', function ($table) {
            $table->foreign('jefe_area_usuario_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('administracion_usuario_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('direccion_usuario_id')->references('id')->on('users')->nullOnDelete();
        });
    }
};
