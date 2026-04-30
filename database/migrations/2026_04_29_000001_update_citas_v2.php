<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Make aspirante.id_solicitante nullable so citas can create aspirantes
        //    before the full intake solicitante record is captured.
        if (Schema::hasColumn('aspirante', 'id_solicitante')) {
            DB::statement('ALTER TABLE aspirante MODIFY id_solicitante CHAR(36) NULL');
        }

        // 2. Update citas table
        Schema::table('citas', function (Blueprint $table) {
            // Drop removed fields
            foreach (['motivo', 'sala', 'unidad'] as $col) {
                if (Schema::hasColumn('citas', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        // Recreate tipo as JSON (drop old string column first)
        DB::statement('ALTER TABLE citas DROP COLUMN IF EXISTS tipo');
        DB::statement('ALTER TABLE citas ADD COLUMN tipo JSON NULL AFTER nombre_de');

        Schema::table('citas', function (Blueprint $table) {
            $table->string('telefono_aspirante', 20)->nullable()->after('tipo');
            $table->string('telefono_aval', 20)->nullable()->after('telefono_aspirante');

            if (!Schema::hasColumn('citas', 'id_aspirante')) {
                $table->uuid('id_aspirante')->nullable()->after('id_paciente');
            }
        });

        // Add FK for id_aspirante (separate statement — safer when column just added)
        if (Schema::hasTable('aspirante')) {
            Schema::table('citas', function (Blueprint $table) {
                try {
                    $table->foreign('id_aspirante')
                          ->references('id_aspirante')->on('aspirante')
                          ->nullOnDelete()->cascadeOnUpdate();
                } catch (\Throwable) {
                    // FK may already exist
                }
            });
        }

        // 3. Bitácora de acciones sobre citas
        Schema::create('cita_bitacora', function (Blueprint $table) {
            $table->id();
            $table->uuid('id_cita');
            $table->unsignedBigInteger('id_user');
            $table->string('accion', 50);
            $table->text('notas')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('id_cita')
                  ->references('id_cita')->on('citas')
                  ->cascadeOnDelete();

            $table->foreign('id_user')
                  ->references('id')->on('users')
                  ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cita_bitacora');

        Schema::table('citas', function (Blueprint $table) {
            try { $table->dropForeign(['id_aspirante']); } catch (\Throwable) {}
            $table->dropColumnIfExists('id_aspirante');
            $table->dropColumnIfExists('telefono_aval');
            $table->dropColumnIfExists('telefono_aspirante');
        });

        DB::statement('ALTER TABLE citas DROP COLUMN IF EXISTS tipo');
        DB::statement('ALTER TABLE citas ADD COLUMN tipo VARCHAR(100) NULL DEFAULT \'consulta\'');

        Schema::table('citas', function (Blueprint $table) {
            $table->text('motivo')->nullable();
            $table->string('sala', 100)->nullable();
            $table->string('unidad', 100)->nullable();
        });
    }
};
