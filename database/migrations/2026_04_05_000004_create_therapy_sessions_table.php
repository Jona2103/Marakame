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
        Schema::create('therapy_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('therapist_id')->constrained('users');  // NOM-004
            $table->string('author_role', 30);                         // NOM-004
            $table->dateTime('session_date');
            $table->enum('session_type', [
                'individual', 'group', 'family', 'occupational', 'crisis'
            ]);
            $table->enum('modality', ['presential', 'telemedicine'])->default('presential');
            $table->integer('duration_minutes')->default(50);
            $table->text('session_topic')->nullable();
            $table->text('patient_mood')->nullable();
            $table->text('session_notes');                              // Contenido clínico
            $table->text('homework')->nullable();                      // Tareas asignadas
            $table->text('next_session_plan')->nullable();
            $table->enum('status', ['scheduled', 'completed', 'cancelled', 'no_show'])->default('scheduled');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['patient_id', 'session_date']);
            $table->index(['therapist_id', 'session_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('therapy_sessions');
    }
};
