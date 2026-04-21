<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('citas', function (Blueprint $table) {
            $table->string('tipo')->default('consulta')->after('motivo');
            $table->time('hora_fin')->nullable()->after('fecha_hora');
            $table->unsignedBigInteger('id_profesional')->nullable()->after('hora_fin');
            $table->string('sala')->nullable()->after('id_profesional');
            $table->string('unidad')->nullable()->after('sala');

            $table->foreign('id_profesional')
                  ->references('id')
                  ->on('users')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('citas', function (Blueprint $table) {
            $table->dropForeign(['id_profesional']);
            $table->dropColumn(['tipo', 'hora_fin', 'id_profesional', 'sala', 'unidad']);
        });
    }
};
