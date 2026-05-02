<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('aspirante', function (Blueprint $table) {
            if (!Schema::hasColumn('aspirante', 'etapa')) {
                $table->tinyInteger('etapa')->unsigned()->default(1)->after('id_solicitante');
            }
        });
    }

    public function down(): void
    {
        Schema::table('aspirante', function (Blueprint $table) {
            $table->dropColumn('etapa');
        });
    }
};
