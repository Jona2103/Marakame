<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitante', function (Blueprint $table) {
            $table->uuid('id_solicitante')->primary()->default(DB::raw('(UUID())'));

            $table->uuid('id_persona');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_persona')
                  ->references('id_persona')->on('persona')
                  ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitante');
    }
};