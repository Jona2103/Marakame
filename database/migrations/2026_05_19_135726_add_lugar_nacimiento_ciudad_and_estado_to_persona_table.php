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
        Schema::table('persona', function (Blueprint $table) {
            $table->string('lugar_nacimiento_ciudad', 100)->nullable()->after('lugar_nacimiento');
            $table->string('lugar_nacimiento_estado', 100)->nullable()->after('lugar_nacimiento_ciudad');
        });

        // Migrate existing values
        $personas = DB::table('persona')->get();
        foreach ($personas as $persona) {
            if (!empty($persona->lugar_nacimiento)) {
                $parts = preg_split('/[,|\/|-]/', $persona->lugar_nacimiento);
                $ciudad = trim($parts[0] ?? '');
                $estado = trim($parts[1] ?? '');
                if (empty($estado)) {
                    $ciudad = trim($persona->lugar_nacimiento);
                }
                DB::table('persona')
                    ->where('id_persona', $persona->id_persona)
                    ->update([
                        'lugar_nacimiento_ciudad' => $ciudad ?: null,
                        'lugar_nacimiento_estado' => $estado ?: null,
                    ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('persona', function (Blueprint $table) {
            $table->dropColumn(['lugar_nacimiento_ciudad', 'lugar_nacimiento_estado']);
        });
    }
};
