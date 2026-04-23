<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('socioeconomico', function (Blueprint $table) {
            $table->string('conyuge_tiene_empleo', 5)->nullable()->after('ocupacion_categoria');
        });
    }

    public function down(): void
    {
        Schema::table('socioeconomico', function (Blueprint $table) {
            $table->dropColumn('conyuge_tiene_empleo');
        });
    }
};
