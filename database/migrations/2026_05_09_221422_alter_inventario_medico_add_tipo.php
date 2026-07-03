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
        Schema::table('inventario_medico', function (Blueprint $table) {
            $table->enum('tipo', ['medicamento', 'material_medico'])->default('medicamento')->after('descripcion');
            $table->string('presentacion')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventario_medico', function (Blueprint $table) {
            $table->dropColumn('tipo');
            $table->string('presentacion')->nullable(false)->change();
        });
    }
};
