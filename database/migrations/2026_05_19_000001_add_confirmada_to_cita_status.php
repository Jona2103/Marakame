<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('cita_status')->insertOrIgnore([
            ['id' => 6, 'descripcion' => 'Confirmada'],
        ]);
    }

    public function down(): void
    {
        DB::table('cita_status')->where('id', 6)->delete();
    }
};
