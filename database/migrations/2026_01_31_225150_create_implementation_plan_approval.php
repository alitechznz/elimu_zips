<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('implementation_plan_approvals')) return;

        Schema::create('implementation_plan_approvals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('concept_note_id')->index();
            $table->unsignedBigInteger('implementation_plan_id')->index();

            $table->enum('status', ['DRAFT','SUBMITTED','APPROVED','REJECTED'])->default('DRAFT')->index();

            $table->unsignedBigInteger('submitted_by')->nullable();
            $table->timestamp('submitted_at')->nullable();

            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();

            $table->text('review_comment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('implementation_plan_approvals');
    }
};
