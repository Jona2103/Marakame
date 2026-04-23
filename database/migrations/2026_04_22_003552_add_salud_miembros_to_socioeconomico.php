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
            $table->unsignedTinyInteger('issste_miembros')->nullable()->after('issste');
            $table->unsignedTinyInteger('imss_miembros')->nullable()->after('imss');
            $table->unsignedTinyInteger('seguro_popular_miembros')->nullable()->after('seguro_popular');
            $table->unsignedTinyInteger('consulta_particular_miembros')->nullable()->after('consulta_particular');
        });
    }

    public function down(): void
    {
        Schema::table('socioeconomico', function (Blueprint $table) {
            $table->dropColumn(['issste_miembros','imss_miembros','seguro_popular_miembros','consulta_particular_miembros']);
        });
    }
};
