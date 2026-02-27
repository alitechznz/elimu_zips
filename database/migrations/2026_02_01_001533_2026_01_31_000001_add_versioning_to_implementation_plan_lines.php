<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('implementation_plan_lines', function (Blueprint $table) {

            // --- versioning fields ---
            if (!Schema::hasColumn('implementation_plan_lines', 'version_no')) {
                $table->unsignedInteger('version_no')->default(1)->after('created_by');
            }

            if (!Schema::hasColumn('implementation_plan_lines', 'is_active')) {
                $table->boolean('is_active')->default(1)->after('version_no');
            }

            // Optional (recommended) so we can track old versions when reallocation/merge changes happen
            if (!Schema::hasColumn('implementation_plan_lines', 'parent_line_id')) {
                $table->unsignedBigInteger('parent_line_id')->nullable()->after('is_active');
            }

            if (!Schema::hasColumn('implementation_plan_lines', 'change_action')) {
                // CREATE | UPDATE | REALLOCATE | MERGE | LOCK | DELETE
                $table->string('change_action', 30)->nullable()->after('parent_line_id');
            }

            if (!Schema::hasColumn('implementation_plan_lines', 'change_reason')) {
                $table->text('change_reason')->nullable()->after('change_action');
            }

            if (!Schema::hasColumn('implementation_plan_lines', 'changed_by')) {
                $table->unsignedBigInteger('changed_by')->nullable()->after('change_reason');
            }

            if (!Schema::hasColumn('implementation_plan_lines', 'changed_at')) {
                $table->timestamp('changed_at')->nullable()->after('changed_by');
            }

            // Indexes (safe)
            if (!Schema::hasColumn('implementation_plan_lines', 'proposal_activity_id')) {
                // ignore; your table already has it
            } else {
                $table->index(['concept_note_id', 'proposal_activity_id'], 'ipl_cn_activity_idx');
                $table->index(['concept_note_id', 'planned_year'], 'ipl_cn_year_idx');
                $table->index(['implementation_plan_id', 'version_no'], 'ipl_plan_version_idx');
                $table->index(['is_active'], 'ipl_is_active_idx');
            }
        });
    }

    public function down(): void
    {
        Schema::table('implementation_plan_lines', function (Blueprint $table) {

            // drop indexes if exist
            try { $table->dropIndex('ipl_cn_activity_idx'); } catch (\Throwable $e) {}
            try { $table->dropIndex('ipl_cn_year_idx'); } catch (\Throwable $e) {}
            try { $table->dropIndex('ipl_plan_version_idx'); } catch (\Throwable $e) {}
            try { $table->dropIndex('ipl_is_active_idx'); } catch (\Throwable $e) {}

            // drop columns if exist
            if (Schema::hasColumn('implementation_plan_lines', 'changed_at')) $table->dropColumn('changed_at');
            if (Schema::hasColumn('implementation_plan_lines', 'changed_by')) $table->dropColumn('changed_by');
            if (Schema::hasColumn('implementation_plan_lines', 'change_reason')) $table->dropColumn('change_reason');
            if (Schema::hasColumn('implementation_plan_lines', 'change_action')) $table->dropColumn('change_action');
            if (Schema::hasColumn('implementation_plan_lines', 'parent_line_id')) $table->dropColumn('parent_line_id');

            if (Schema::hasColumn('implementation_plan_lines', 'is_active')) $table->dropColumn('is_active');
            if (Schema::hasColumn('implementation_plan_lines', 'version_no')) $table->dropColumn('version_no');
        });
    }
};
