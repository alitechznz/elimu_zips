<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('implementation_plan_lines', function (Blueprint $table) {

            if (!Schema::hasColumn('implementation_plan_lines', 'implementation_amount')) {
                $table->decimal('implementation_amount', 60, 2)->nullable()->after('balance_value');
            }

            if (!Schema::hasColumn('implementation_plan_lines', 'implementation_currency')) {
                $table->string('implementation_currency', 20)->nullable()->after('implementation_amount');
            }

            if (!Schema::hasColumn('implementation_plan_lines', 'proposal_planned_amount')) {
                $table->decimal('proposal_planned_amount', 60, 2)->nullable()->after('proposal_baseline');
            }

            if (!Schema::hasColumn('implementation_plan_lines', 'proposal_planned_currency')) {
                $table->string('proposal_planned_currency', 20)->nullable()->after('proposal_planned_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('implementation_plan_lines', function (Blueprint $table) {

            if (Schema::hasColumn('implementation_plan_lines', 'implementation_currency')) {
                $table->dropColumn('implementation_currency');
            }

            if (Schema::hasColumn('implementation_plan_lines', 'implementation_amount')) {
                $table->dropColumn('implementation_amount');
            }

            if (Schema::hasColumn('implementation_plan_lines', 'proposal_planned_currency')) {
                $table->dropColumn('proposal_planned_currency');
            }

            if (Schema::hasColumn('implementation_plan_lines', 'proposal_planned_amount')) {
                $table->dropColumn('proposal_planned_amount');
            }
        });
    }
};
