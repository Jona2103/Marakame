<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('requisiciones', function ($table) {
            $table->dropForeign('requisiciones_jefa_adm_usuario_id_foreign');
        });

        DB::statement('ALTER TABLE requisiciones MODIFY jefa_adm_usuario_id CHAR(36) NULL');

        Schema::table('requisiciones', function ($table) {
            $table->foreign('jefa_adm_usuario_id')
                  ->references('id_usuario')->on('usuarios')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('requisiciones', function ($table) {
            $table->dropForeign('requisiciones_jefa_adm_usuario_id_foreign');
        });

        DB::statement('ALTER TABLE requisiciones MODIFY jefa_adm_usuario_id BIGINT UNSIGNED NULL');

        Schema::table('requisiciones', function ($table) {
            $table->foreign('jefa_adm_usuario_id')->references('id')->on('users')->nullOnDelete();
        });
    }
};
