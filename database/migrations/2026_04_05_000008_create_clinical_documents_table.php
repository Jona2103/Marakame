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
        Schema::create('clinical_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('uploaded_by')->constrained('users');    // NOM-004
            $table->string('author_role', 30);                          // NOM-004
            $table->string('document_type', 50);   // lab_result, imaging, ekg, external_study, etc.
            $table->string('title');
            $table->string('description')->nullable();
            // Archivos en storage/app/clinical-files/{patient_id}/{document_type}/
            $table->string('file_path');
            $table->string('file_name');
            $table->string('mime_type', 50);
            $table->integer('file_size');           // bytes
            $table->string('source_lab')->nullable();  // Laboratorio externo de origen
            $table->date('study_date')->nullable();
            $table->enum('status', ['pending_review', 'reviewed', 'flagged'])->default('pending_review');
            $table->foreignId('reviewed_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['patient_id', 'document_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clinical_documents');
    }
};
