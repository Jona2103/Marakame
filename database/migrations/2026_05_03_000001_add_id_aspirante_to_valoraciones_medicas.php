<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('valoraciones_medicas', function (Blueprint $table) {
            $table->string('id_aspirante', 36)->nullable()->after('patient_id')->index();
        });
    }

    public function down(): void
    {
        Schema::table('valoraciones_medicas', function (Blueprint $table) {
            $table->dropIndex(['id_aspirante']);
            $table->dropColumn('id_aspirante');
        });
    }
};
