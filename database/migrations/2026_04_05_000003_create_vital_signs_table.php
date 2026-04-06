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
        Schema::create('vital_signs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('recorded_by')->constrained('users');  // NOM-004
            $table->string('author_role', 30);                        // NOM-004
            $table->dateTime('recorded_at');
            $table->decimal('temperature', 4, 1)->nullable();         // °C
            $table->integer('systolic_bp')->nullable();               // mmHg
            $table->integer('diastolic_bp')->nullable();              // mmHg
            $table->integer('heart_rate')->nullable();                // bpm
            $table->integer('respiratory_rate')->nullable();          // rpm
            $table->integer('oxygen_saturation')->nullable();         // SpO2 %
            $table->decimal('weight', 5, 1)->nullable();              // kg
            $table->integer('glucose_level')->nullable();             // mg/dL
            $table->string('pain_scale', 5)->nullable();              // 0-10
            $table->text('observations')->nullable();
            $table->boolean('is_alert_triggered')->default(false);    // Alerta 24h
            $table->timestamps();

            $table->index(['patient_id', 'recorded_at']);
            $table->index('is_alert_triggered');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vital_signs');
    }
};
