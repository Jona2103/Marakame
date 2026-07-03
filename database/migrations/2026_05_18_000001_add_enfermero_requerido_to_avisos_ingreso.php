<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE avisos_ingreso MODIFY COLUMN tipo ENUM('paciente_proximamente','consejero_requerido','ir_a_admisiones','enfermero_requerido')");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE avisos_ingreso MODIFY COLUMN tipo ENUM('paciente_proximamente','consejero_requerido','ir_a_admisiones')");
    }
};
