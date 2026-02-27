<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('implementation_plan_lines', function (Blueprint $table) {
            // Versioning / history
            if (!Schema::hasColumn('implementation_plan_lines', 'version_no')) {
                $table->unsignedInteger('version_no')->default(1)->after('id');
            }
            if (!Schema::hasColumn('implementation_plan_lines', 'root_line_id')) {
                $table->unsignedBigInteger('root_line_id')->nullable()->index()->after('version_no');
            }
            if (!Schema::hasColumn('implementation_plan_lines', 'prev_line_id')) {
                $table->unsignedBigInteger('prev_line_id')->nullable()->index()->after('root_line_id');
            }

            // Row status lifecycle (keeps history)
            if (!Schema::hasColumn('implementation_plan_lines', 'row_status')) {
                // ACTIVE = current valid row, SUPERSEDED = replaced by new version, MERGED = moved, REALLOCATED = blocked by control, LOCKED = not editable
                $table->enum('row_status', ['ACTIVE','SUPERSEDED','MERGED','REALLOCATED','LOCKED'])
                    ->default('ACTIVE')
                    ->index()
                    ->after('prev_line_id');
            }

            // Link to control action that caused change (optional)
            if (!Schema::hasColumn('implementation_plan_lines', 'control_id')) {
                $table->unsignedBigInteger('control_id')->nullable()->index()->after('row_status');
            }

            // Audit fields
            if (!Schema::hasColumn('implementation_plan_lines', 'locked_by')) {
                $table->unsignedBigInteger('locked_by')->nullable()->after('control_id');
            }
            if (!Schema::hasColumn('implementation_plan_lines', 'locked_at')) {
                $table->timestamp('locked_at')->nullable()->after('locked_by');
            }
            if (!Schema::hasColumn('implementation_plan_lines', 'superseded_at')) {
                $table->timestamp('superseded_at')->nullable()->after('locked_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('implementation_plan_lines', function (Blueprint $table) {
            $cols = [
                'version_no','root_line_id','prev_line_id','row_status','control_id',
                'locked_by','locked_at','superseded_at'
            ];
            foreach ($cols as $c) {
                if (Schema::hasColumn('implementation_plan_lines', $c)) {
                    $table->dropColumn($c);
                }
            }
        });
    }
};
