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
        Schema::create('evolution_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('author_id')->constrained('users');      // NOM-004
            $table->string('author_role', 30);                          // NOM-004: CRÍTICO
            $table->dateTime('note_date');
            $table->enum('note_type', [
                'psychiatric',     // Nota psiquiátrica (peso legal máximo)
                'psychological',   // Nota psicológica
                'nursing',         // Nota de enfermería
                'nutritional',     // Nota nutricional
                'social_work',     // Nota de trabajo social
                'general',         // Nota general
            ]);
            $table->text('subjective')->nullable();      // SOAP: Subjetivo
            $table->text('objective')->nullable();        // SOAP: Objetivo
            $table->text('assessment')->nullable();       // SOAP: Análisis
            $table->text('plan')->nullable();             // SOAP: Plan
            $table->text('content');                      // Contenido libre
            $table->boolean('is_signed')->default(false);
            $table->dateTime('signed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['patient_id', 'note_date']);
            $table->index(['author_id', 'note_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evolution_notes');
    }
};
