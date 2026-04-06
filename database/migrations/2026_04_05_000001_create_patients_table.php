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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            // Folio auto-generado por PatientObserver::creating()
            // Formato: MK-{YEAR}-{###} → MK-2026-001, MK-2026-002, etc.
            $table->string('folio', 20)->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('middle_name')->nullable();
            $table->date('birth_date');
            $table->enum('gender', ['M', 'F', 'NB']);
            $table->string('curp', 18)->nullable()->unique();
            $table->string('phone', 20)->nullable();
            $table->string('emergency_phone', 20)->nullable();
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_relationship')->nullable();
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 50)->nullable();
            $table->string('zip', 10)->nullable();
            $table->string('blood_type', 5)->nullable();
            $table->text('allergies')->nullable();
            $table->string('primary_diagnosis_cie10', 10)->nullable();   // F32.1, F41.1, etc.
            $table->string('secondary_diagnosis_cie10', 10)->nullable();
            $table->text('pre_diagnosis_notes')->nullable();
            $table->enum('status', ['lead', 'scheduled', 'active', 'discharged', 'follow_up'])->default('lead');
            $table->string('photo_path')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('folio');
            $table->index('status');
            $table->index(['last_name', 'first_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
