<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aspirante', function (Blueprint $table) {
            $table->uuid('id_aspirante')->primary()->default(DB::raw('(UUID())'));

            $table->uuid('id_persona');
            $table->uuid('id_solicitante');

            // Parentesco con el solicitante (checkbox múltiple del form)
            $table->json('parentesco')->nullable()
                  ->comment('[Papá, Mamá, Esposo(a), Hijo(a), ...]');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_persona')
                  ->references('id_persona')->on('persona')
                  ->onDelete('cascade')->onUpdate('cascade');

            $table->foreign('id_solicitante')
                  ->references('id_solicitante')->on('solicitante')
                  ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aspirante');
    }
};