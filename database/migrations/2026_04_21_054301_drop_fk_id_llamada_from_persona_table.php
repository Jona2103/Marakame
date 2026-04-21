<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('persona', function (Blueprint $table) {
            // Eliminar FK — persona se inserta antes que registro_llamada,
            // así que id_llamada es solo referencia informativa sin constraint.
            try {
                $table->dropForeign(['id_llamada']);
            } catch (\Exception $e) {
                // Si no existe la FK, ignorar
            }
        });
    }

    public function down(): void
    {
        //
    }
};
