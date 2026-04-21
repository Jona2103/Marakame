<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitaStatusSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('cita_status')->insertOrIgnore([
            ['id' => 1, 'descripcion' => 'Agendada'],
            ['id' => 2, 'descripcion' => 'Terminada'],
            ['id' => 3, 'descripcion' => 'Cancelada'],
            ['id' => 4, 'descripcion' => 'Reprogramada'],
            ['id' => 5, 'descripcion' => 'No asistió'],
        ]);
    }
}
