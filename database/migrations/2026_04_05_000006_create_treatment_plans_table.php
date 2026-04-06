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
        Schema::create('treatment_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users');     // NOM-004: Quien creó
            $table->string('author_role', 30);                          // NOM-004
            $table->foreignId('approved_by')->nullable()->constrained('users'); // Psiquiatra autoriza
            $table->dateTime('plan_date');
            $table->text('diagnosis_summary');
            $table->text('treatment_objectives');
            $table->text('pharmacological_plan')->nullable();          // SOLO doctor puede editar
            $table->text('psychological_plan')->nullable();            // doctor + psychologist
            $table->text('nursing_plan')->nullable();
            $table->text('nutritional_plan')->nullable();
            $table->text('social_work_plan')->nullable();
            $table->integer('estimated_stay_days')->nullable();
            $table->enum('status', ['draft', 'active', 'completed', 'revised'])->default('draft');
            $table->dateTime('next_review_date')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['patient_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('treatment_plans');
    }
};
