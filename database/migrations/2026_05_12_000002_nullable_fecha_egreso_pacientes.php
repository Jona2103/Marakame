<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE `pacientes` MODIFY COLUMN `fecha_de_egreso` DATE NULL DEFAULT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE `pacientes` MODIFY COLUMN `fecha_de_egreso` DATE NOT NULL');
    }
};
