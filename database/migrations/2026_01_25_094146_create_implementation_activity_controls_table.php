<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('implementation_activity_controls', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('concept_note_id');
            $table->unsignedBigInteger('proposal_activity_id');

            // optional: apply per year, null = all years
            $table->string('planned_year', 20)->nullable();

            $table->enum('action', ['LOCK','REALLOCATE','MERGE']);
            $table->unsignedBigInteger('target_activity_id')->nullable();
            $table->string('reason', 500)->nullable();

            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            // ✅ short index names (avoid MySQL 1059)
            $table->index(['concept_note_id','proposal_activity_id'], 'iac_cn_act_idx');
            $table->index(['concept_note_id','planned_year'], 'iac_cn_year_idx');
            $table->index(['concept_note_id','is_active'], 'iac_cn_active_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('implementation_activity_controls');
    }
};
