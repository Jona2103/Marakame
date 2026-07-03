<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incidencias', function (Blueprint $table) {
            $table->boolean('justificada')->default(false)->after('descripcion');
            $table->timestamp('justificada_en')->nullable()->after('justificada');
            $table->string('justificada_por', 36)->nullable()->after('justificada_en');
        });
    }

    public function down(): void
    {
        Schema::table('incidencias', function (Blueprint $table) {
            $table->dropColumn(['justificada', 'justificada_en', 'justificada_por']);
        });
    }
};
