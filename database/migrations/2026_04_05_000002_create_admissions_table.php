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
        Schema::create('admissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admitted_by')->constrained('users');   // NOM-004: author tracking
            $table->string('author_role', 30);                        // NOM-004 compliance
            $table->dateTime('admission_date');
            $table->dateTime('discharge_date')->nullable();
            $table->enum('admission_type', ['voluntary', 'involuntary', 'judicial'])->default('voluntary');
            $table->string('bed_number', 10)->nullable();
            $table->enum('status', ['active', 'discharged', 'transferred', 'deceased'])->default('active');
            $table->text('admission_reason');
            $table->text('belongings_inventory')->nullable();          // JSON: lista de pertenencias
            $table->text('discharge_reason')->nullable();
            $table->text('discharge_recommendations')->nullable();
            $table->string('discharge_type', 50)->nullable();          // alta_voluntaria, alta_medica, referencia
            $table->string('responsible_family_member')->nullable();
            $table->string('responsible_relationship', 50)->nullable();
            $table->string('responsible_phone', 20)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index(['patient_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admissions');
    }
};
