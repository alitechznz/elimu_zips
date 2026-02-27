<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('domestic_disbursements', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('concept_note_id');

            $table->date('actual_date')->nullable();
            $table->string('installment_type')->nullable();
            $table->decimal('amount', 18, 2)->default(0);
            $table->decimal('percent_of_total', 6, 2)->nullable();

            $table->string('disbursement_status')->default('Pending');
            $table->string('certificate_number')->nullable();
            $table->string('eoffice_reference_number')->nullable();
            $table->string('disbursement_condition')->nullable();

            $table->boolean('eoffice_attachment_available')->nullable();
            $table->string('verification_status')->default('Not Verified');

            $table->text('remarks')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();

            $table->timestamps();

            $table->foreign('concept_note_id')
                ->references('id')->on('concept_notes')
                ->onDelete('cascade');

            // ✅ short index names (avoid mysql 64 char limit)
            $table->index(['concept_note_id', 'actual_date'], 'dd_concept_date_idx');
            $table->index(['disbursement_status', 'verification_status'], 'dd_status_verify_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('domestic_disbursements');
    }
};
