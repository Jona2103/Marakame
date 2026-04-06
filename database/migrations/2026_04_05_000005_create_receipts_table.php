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
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            // Folio auto-generado: REC-{YEAR}-{####}
            $table->string('receipt_folio', 20)->unique();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admission_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->constrained('users');    // NOM-004
            $table->string('author_role', 30);                         // NOM-004
            $table->decimal('amount', 12, 2);
            $table->string('concept');
            $table->enum('payment_method', ['cash', 'card', 'transfer', 'check'])->default('cash');
            $table->string('reference_number')->nullable();
            $table->enum('status', ['pending', 'paid', 'cancelled', 'refunded'])->default('pending');
            $table->date('payment_date')->nullable();
            $table->string('cfdi_uuid')->nullable();                   // Para factura electrónica
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('receipt_folio');
            $table->index(['patient_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};
