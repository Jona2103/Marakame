<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('citas', function (Blueprint $table) {
            $table->timestamp('created_at')->nullable()->after('status');
            $table->timestamp('updated_at')->nullable()->after('created_at');
        });

        // Seed existing rows with fecha_hora as a reasonable approximation
        DB::statement('UPDATE citas SET created_at = fecha_hora, updated_at = fecha_hora WHERE created_at IS NULL');
    }

    public function down(): void
    {
        Schema::table('citas', function (Blueprint $table) {
            $table->dropColumn(['created_at', 'updated_at']);
        });
    }
};
