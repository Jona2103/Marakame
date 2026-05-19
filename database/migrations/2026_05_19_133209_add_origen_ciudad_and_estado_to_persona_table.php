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
            $table->string('origen_ciudad', 100)->nullable()->after('origen');
            $table->string('origen_estado', 100)->nullable()->after('origen_ciudad');
        });

        // Migrate existing values
        $personas = DB::table('persona')->get();
        foreach ($personas as $persona) {
            if (!empty($persona->origen)) {
                $parts = preg_split('/[,|\/|-]/', $persona->origen);
                $ciudad = trim($parts[0] ?? '');
                $estado = trim($parts[1] ?? '');
                if (empty($estado)) {
                    $ciudad = trim($persona->origen);
                }
                DB::table('persona')
                    ->where('id_persona', $persona->id_persona)
                    ->update([
                        'origen_ciudad' => $ciudad ?: null,
                        'origen_estado' => $estado ?: null,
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
            $table->dropColumn(['origen_ciudad', 'origen_estado']);
        });
    }
};
