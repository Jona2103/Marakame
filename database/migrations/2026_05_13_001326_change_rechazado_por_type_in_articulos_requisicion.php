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
        Schema::table('articulos_requisicion', function (Blueprint $table) {
            $table->char('rechazado_por', 36)->nullable()->change();
            // Since it's a UUID, we should add the foreign key
            $table->foreign('rechazado_por')->references('id_usuario')->on('usuarios')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('articulos_requisicion', function (Blueprint $table) {
            $table->dropForeign(['rechazado_por']);
            $table->unsignedBigInteger('rechazado_por')->nullable()->change();
        });
    }
};
