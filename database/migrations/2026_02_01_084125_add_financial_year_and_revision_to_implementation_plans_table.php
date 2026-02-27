<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('implementation_plans', function (Blueprint $table) {
            if (!Schema::hasColumn('implementation_plans', 'financial_year')) {
                $table->string('financial_year', 20)->nullable()->after('concept_note_id');
            }
            if (!Schema::hasColumn('implementation_plans', 'revision_no')) {
                $table->unsignedInteger('revision_no')->default(1)->after('financial_year');
            }
        });

        Schema::table('implementation_plans', function (Blueprint $table) {
            // Unique: one revision per year
            $table->unique(['concept_note_id', 'financial_year', 'revision_no'], 'impl_plan_cn_year_rev_uq');
            $table->index(['concept_note_id', 'financial_year'], 'impl_plan_cn_year_idx');
        });

        // Ensure plan lines already have implementation_plan_id (they do in your code)
    }

    public function down(): void
    {
        Schema::table('implementation_plans', function (Blueprint $table) {
            $table->dropUnique('impl_plan_cn_year_rev_uq');
            $table->dropIndex('impl_plan_cn_year_idx');

            if (Schema::hasColumn('implementation_plans', 'financial_year')) {
                $table->dropColumn('financial_year');
            }
            if (Schema::hasColumn('implementation_plans', 'revision_no')) {
                $table->dropColumn('revision_no');
            }
        });
    }
};
