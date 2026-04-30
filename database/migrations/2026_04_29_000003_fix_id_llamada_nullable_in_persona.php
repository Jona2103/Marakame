<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // The column was created NOT NULL in the real DB despite the migration saying nullable().
        // Make it truly nullable so aspirantes can be created from citas without a llamada record.
        DB::statement('ALTER TABLE persona MODIFY id_llamada CHAR(36) NULL DEFAULT NULL');
    }

    public function down(): void
    {
        // Cannot safely revert — leaving nullable is harmless.
    }
};
