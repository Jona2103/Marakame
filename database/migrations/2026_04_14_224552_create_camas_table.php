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
       Schema::create('camas', function (Blueprint $table) {
    $table->id('id_cama');

    $table->unsignedBigInteger('id_dormitorio');

    $table->foreign('id_dormitorio')
          ->references('id_dormitorio')
          ->on('dormitorios')
          ->cascadeOnDelete()
          ->cascadeOnUpdate();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('camas');
    }
};
