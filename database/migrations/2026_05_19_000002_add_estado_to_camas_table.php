<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('camas', function (Blueprint $table) {
            $table->enum('estado', ['libre', 'ocupada', 'en_limpieza', 'reservada'])
                ->default('libre')
                ->after('id_dormitorio');
            $table->string('numero')->nullable()->after('estado');
        });
    }

    public function down(): void
    {
        Schema::table('camas', function (Blueprint $table) {
            $table->dropColumn(['estado', 'numero']);
        });
    }
};
