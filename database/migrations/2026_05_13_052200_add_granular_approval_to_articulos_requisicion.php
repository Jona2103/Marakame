<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articulos_requisicion', function (Blueprint $table) {
            // Per-row approval status
            if (!Schema::hasColumn('articulos_requisicion', 'estatus_articulo')) {
                $table->enum('estatus_articulo', ['pendiente', 'aprobado', 'rechazado'])
                      ->default('pendiente')
                      ->after('precio_unitario');
            }

            if (!Schema::hasColumn('articulos_requisicion', 'rechazado_en_nivel')) {
                $table->string('rechazado_en_nivel', 30)->nullable()->after('estatus_articulo')
                      ->comment('Nivel donde se rechazó este renglón');
            }

            if (!Schema::hasColumn('articulos_requisicion', 'rechazado_por')) {
                $table->char('rechazado_por', 36)->nullable()->after('rechazado_en_nivel');
                $table->foreign('rechazado_por')->references('id_usuario')->on('usuarios')->nullOnDelete();
            }

            // Per-level approved quantities (cascading reduction)
            if (!Schema::hasColumn('articulos_requisicion', 'cantidad_aprobada_jefe')) {
                $table->unsignedInteger('cantidad_aprobada_jefe')->nullable()->after('cantidad_aprobada');
            }
            if (!Schema::hasColumn('articulos_requisicion', 'cantidad_aprobada_rm')) {
                $table->unsignedInteger('cantidad_aprobada_rm')->nullable()->after('cantidad_aprobada_jefe');
            }
            if (!Schema::hasColumn('articulos_requisicion', 'cantidad_aprobada_adm')) {
                $table->unsignedInteger('cantidad_aprobada_adm')->nullable()->after('cantidad_aprobada_rm');
            }
            if (!Schema::hasColumn('articulos_requisicion', 'cantidad_aprobada_dir')) {
                $table->unsignedInteger('cantidad_aprobada_dir')->nullable()->after('cantidad_aprobada_adm');
            }
        });
    }

    public function down(): void
    {
        Schema::table('articulos_requisicion', function (Blueprint $table) {
            if (Schema::hasColumn('articulos_requisicion', 'rechazado_por')) {
                $table->dropForeign(['rechazado_por']);
            }
            $columns = [
                'estatus_articulo', 'rechazado_en_nivel', 'rechazado_por',
                'cantidad_aprobada_jefe', 'cantidad_aprobada_rm',
                'cantidad_aprobada_adm', 'cantidad_aprobada_dir',
            ];
            $toDrop = array_filter($columns, fn($c) => Schema::hasColumn('articulos_requisicion', $c));
            if (!empty($toDrop)) {
                $table->dropColumn($toDrop);
            }
        });
    }
};
