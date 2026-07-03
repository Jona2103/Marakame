<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articulos_recepcion', function (Blueprint $table) {
            if (!Schema::hasColumn('articulos_recepcion', 'nombre')) {
                $table->string('nombre')->nullable()->after('articulo_orden_compra_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('articulos_recepcion', function (Blueprint $table) {
            if (Schema::hasColumn('articulos_recepcion', 'nombre')) {
                $table->dropColumn('nombre');
            }
        });
    }
};
