<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('implementation_plans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('concept_note_id');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->string('status', 30)->default('draft'); // draft|submitted|approved
            $table->timestamps();

            // short index name
            $table->index('concept_note_id', 'ip_cn_idx');
        });

        Schema::create('implementation_plan_lines', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('implementation_plan_id');
            $table->unsignedBigInteger('concept_note_id');

            // proposal structure (using your existing proposal tables)
            $table->unsignedBigInteger('proposal_outcome_id')->nullable();
            $table->unsignedBigInteger('proposal_output_id')->nullable();
            $table->unsignedBigInteger('proposal_activity_id')->nullable();
            $table->unsignedBigInteger('proposal_indicator_id')->nullable();
            $table->unsignedBigInteger('proposal_indicator_target_id')->nullable();

            // snapshot from proposal (optional)
            $table->text('proposal_baseline')->nullable();
            $table->text('proposal_target')->nullable();
            $table->text('proposal_target_unit')->nullable();
            $table->text('proposal_target_year')->nullable();

            // implementation plan inputs
            $table->string('planned_year', 20)->nullable(); // 2026/27
            $table->enum('frequency', ['Quarterly','Semi-Annual','Annual'])->default('Annual');
            $table->string('period', 10)->nullable(); // Q1..Q4 or H1/H2 or Annual

            $table->decimal('implementation_target', 20, 2)->nullable();
            $table->decimal('actual_value', 20, 2)->nullable();
            $table->decimal('balance_value', 20, 2)->nullable();

            $table->text('remarks')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            // short indexes (avoid 1059)
            $table->index('implementation_plan_id', 'ipl_plan_idx');
            $table->index(['concept_note_id','proposal_activity_id'], 'ipl_cn_act_idx');
            $table->index(['concept_note_id','proposal_indicator_id'], 'ipl_cn_ind_idx');

            // If you want FKs (optional, only if you are sure these tables exist & keys match)
            // $table->foreign('implementation_plan_id')->references('id')->on('implementation_plans')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('implementation_plan_lines');
        Schema::dropIfExists('implementation_plans');
    }
};
