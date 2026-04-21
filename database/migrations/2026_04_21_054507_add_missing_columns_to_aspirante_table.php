<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('aspirante', function (Blueprint $table) {
            if (!Schema::hasColumn('aspirante', 'parentesco')) {
                $table->json('parentesco')->nullable();
            }
            if (!Schema::hasColumn('aspirante', 'created_at')) {
                $table->timestamps();
            }
            if (!Schema::hasColumn('aspirante', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('aspirante', function (Blueprint $table) {
            $table->dropColumn('parentesco');
        });
    }
};
