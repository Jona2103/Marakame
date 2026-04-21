<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registro_llamada', function (Blueprint $table) {
            if (!Schema::hasColumn('registro_llamada', 'created_at')) {
                $table->timestamps();
            }
            if (!Schema::hasColumn('registro_llamada', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('registro_llamada', function (Blueprint $table) {
            $table->dropTimestamps();
            $table->dropSoftDeletes();
        });
    }
};
