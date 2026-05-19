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
            $table->string('ciudad', 100)->nullable()->after('direccion');
            $table->string('estado', 100)->nullable()->after('ciudad');
        });

        // Migrate existing values
        $personas = DB::table('persona')->get();
        foreach ($personas as $persona) {
            if (!empty($persona->lugar)) {
                $parts = preg_split('/[,|\/|-]/', $persona->lugar);
                $ciudad = trim($parts[0] ?? '');
                $estado = trim($parts[1] ?? '');
                if (empty($estado)) {
                    $ciudad = trim($persona->lugar);
                }
                DB::table('persona')
                    ->where('id_persona', $persona->id_persona)
                    ->update([
                        'ciudad' => $ciudad ?: null,
                        'estado' => $estado ?: null,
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
            $table->dropColumn(['ciudad', 'estado']);
        });
    }
};

