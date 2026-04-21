<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cita_status', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion', 100);
        });

        DB::table('cita_status')->insertOrIgnore([
            ['id' => 1, 'descripcion' => 'Agendada'],
            ['id' => 2, 'descripcion' => 'Terminada'],
            ['id' => 3, 'descripcion' => 'Cancelada'],
            ['id' => 4, 'descripcion' => 'Reprogramada'],
            ['id' => 5, 'descripcion' => 'No asistió'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cita_status');
    }
};
