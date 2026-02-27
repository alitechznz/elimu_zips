<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('implementation_plan_approvals', function (Blueprint $table) {
            if (!Schema::hasColumn('implementation_plan_approvals', 'revision_no')) {
                $table->unsignedInteger('revision_no')->default(1)->after('implementation_plan_id');
            }
            if (!Schema::hasColumn('implementation_plan_approvals', 'plan_hash')) {
                $table->string('plan_hash', 64)->nullable()->after('revision_no');
            }
            if (!Schema::hasColumn('implementation_plan_approvals', 'finished_by')) {
                $table->unsignedBigInteger('finished_by')->nullable()->after('status');
            }
            if (!Schema::hasColumn('implementation_plan_approvals', 'finished_at')) {
                $table->timestamp('finished_at')->nullable()->after('finished_by');
            }

            // Optional: make common lookup fast
            $table->index(['concept_note_id', 'implementation_plan_id'], 'impl_plan_appr_cn_plan_idx');
        });
    }

    public function down(): void
    {
        Schema::table('implementation_plan_approvals', function (Blueprint $table) {
            if (Schema::hasColumn('implementation_plan_approvals', 'revision_no')) {
                $table->dropColumn('revision_no');
            }
            if (Schema::hasColumn('implementation_plan_approvals', 'plan_hash')) {
                $table->dropColumn('plan_hash');
            }
            if (Schema::hasColumn('implementation_plan_approvals', 'finished_by')) {
                $table->dropColumn('finished_by');
            }
            if (Schema::hasColumn('implementation_plan_approvals', 'finished_at')) {
                $table->dropColumn('finished_at');
            }
            $table->dropIndex('impl_plan_appr_cn_plan_idx');
        });
    }
};
