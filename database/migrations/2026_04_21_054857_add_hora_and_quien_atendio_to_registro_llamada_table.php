<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registro_llamada', function (Blueprint $table) {
            if (!Schema::hasColumn('registro_llamada', 'fecha')) {
                $table->date('fecha')->nullable();
            }
            if (!Schema::hasColumn('registro_llamada', 'hora')) {
                $table->string('hora', 10)->nullable();
            }
            if (!Schema::hasColumn('registro_llamada', 'quien_atendio')) {
                $table->string('quien_atendio', 100)->nullable();
            }
        });

        // Hacer nullable las columnas que pueden venir sin valor
        Schema::table('registro_llamada', function (Blueprint $table) {
            try { $table->date('fecha')->nullable()->change(); } catch (\Exception $e) {}
            try { $table->string('hora', 10)->nullable()->change(); } catch (\Exception $e) {}
            try { $table->string('quien_atendio', 100)->nullable()->change(); } catch (\Exception $e) {}
        });
    }

    public function down(): void
    {
        //
    }
};
