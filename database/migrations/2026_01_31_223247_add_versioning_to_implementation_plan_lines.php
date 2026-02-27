<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('implementation_plan_lines', function (Blueprint $table) {
            if (!Schema::hasColumn('implementation_plan_lines', 'parent_line_id')) {
                $table->unsignedBigInteger('parent_line_id')->nullable()->after('id');
            }

            if (!Schema::hasColumn('implementation_plan_lines', 'revision_no')) {
                $table->integer('revision_no')->default(1)->after('parent_line_id');
            }

            if (!Schema::hasColumn('implementation_plan_lines', 'line_status')) {
                $table->enum('line_status', ['ACTIVE', 'LOCKED', 'MERGED'])->default('ACTIVE')->after('revision_no');
            }

            if (!Schema::hasColumn('implementation_plan_lines', 'change_type')) {
                $table->enum('change_type', ['CREATE', 'REALLOCATE', 'UPDATE', 'MERGE'])->default('CREATE')->after('line_status');
            }

            if (!Schema::hasColumn('implementation_plan_lines', 'replaced_by_id')) {
                $table->unsignedBigInteger('replaced_by_id')->nullable()->after('change_type');
            }

            if (!Schema::hasColumn('implementation_plan_lines', 'merged_into_id')) {
                $table->unsignedBigInteger('merged_into_id')->nullable()->after('replaced_by_id');
            }

            if (!Schema::hasColumn('implementation_plan_lines', 'lock_reason')) {
                $table->text('lock_reason')->nullable()->after('merged_into_id');
            }

            if (!Schema::hasColumn('implementation_plan_lines', 'locked_by')) {
                $table->unsignedBigInteger('locked_by')->nullable()->after('lock_reason');
            }

            if (!Schema::hasColumn('implementation_plan_lines', 'locked_at')) {
                $table->timestamp('locked_at')->nullable()->after('locked_by');
            }

            // === Funding / Sponsor (Donor) fields per line ===
            if (!Schema::hasColumn('implementation_plan_lines', 'funding_modality')) {
                $table->string('funding_modality', 255)->nullable()->after('implementation_currency');
            }

            // source_financing_id exists in your proposal activities table.
            // we store it on plan line as well for reallocation.
            if (!Schema::hasColumn('implementation_plan_lines', 'source_financing_id')) {
                $table->unsignedBigInteger('source_financing_id')->nullable()->after('funding_modality');
            }

            // sponsor/donor reference (use your sponsors table if exists)
            if (!Schema::hasColumn('implementation_plan_lines', 'sponsor_id')) {
                $table->unsignedBigInteger('sponsor_id')->nullable()->after('source_financing_id');
            }

            $table->index(['concept_note_id', 'line_status'], 'idx_cn_status');
            $table->index('parent_line_id', 'idx_parent_line');
            $table->index('proposal_activity_id', 'idx_prop_activity');
        });
    }

    public function down(): void
    {
        Schema::table('implementation_plan_lines', function (Blueprint $table) {
            $drop = [
                'idx_cn_status', 'idx_parent_line', 'idx_prop_activity',
            ];
            foreach ($drop as $i) {
                try { $table->dropIndex($i); } catch (\Throwable $e) {}
            }

            $cols = [
                'parent_line_id','revision_no','line_status','change_type',
                'replaced_by_id','merged_into_id','lock_reason','locked_by','locked_at',
                'funding_modality','source_financing_id','sponsor_id'
            ];
            foreach ($cols as $c) {
                if (Schema::hasColumn('implementation_plan_lines', $c)) {
                    $table->dropColumn($c);
                }
            }
        });
    }
};
