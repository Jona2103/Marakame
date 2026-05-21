<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('valoraciones_medicas', function (Blueprint $table) {
            $table->string('originario_ciudad', 100)->nullable()->after('originario');
            $table->string('originario_estado', 100)->nullable()->after('originario_ciudad');
            $table->string('residente_ciudad', 100)->nullable()->after('residente');
            $table->string('residente_estado', 100)->nullable()->after('residente_ciudad');
        });

        // Migrate existing values
        $vals = DB::table('valoraciones_medicas')->get();
        foreach ($vals as $val) {
            $update = [];

            if (!empty($val->originario)) {
                $parts = preg_split('/[,|\/|-]/', $val->originario);
                $ciudad = trim($parts[0] ?? '');
                $estado = trim($parts[1] ?? '');
                if (empty($estado)) {
                    $ciudad = trim($val->originario);
                }
                $update['originario_ciudad'] = $ciudad ?: null;
                $update['originario_estado'] = $estado ?: null;
            }

            if (!empty($val->residente)) {
                $parts = preg_split('/[,|\/|-]/', $val->residente);
                $ciudad = trim($parts[0] ?? '');
                $estado = trim($parts[1] ?? '');
                if (empty($estado)) {
                    $ciudad = trim($val->residente);
                }
                $update['residente_ciudad'] = $ciudad ?: null;
                $update['residente_estado'] = $estado ?: null;
            }

            if (!empty($update)) {
                DB::table('valoraciones_medicas')
                    ->where('id', $val->id)
                    ->update($update);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('valoraciones_medicas', function (Blueprint $table) {
            $table->dropColumn(['originario_ciudad', 'originario_estado', 'residente_ciudad', 'residente_estado']);
        });
    }
};
