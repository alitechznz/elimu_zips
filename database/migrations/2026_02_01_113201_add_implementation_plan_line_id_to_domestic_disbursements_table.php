<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('domestic_disbursements', function (Blueprint $table) {
            $table->unsignedBigInteger('implementation_plan_line_id')->nullable()->after('concept_note_id');
            $table->index('implementation_plan_line_id', 'dd_line_idx');

            // optional FK (enable only if your implementation_plan_lines has id PK)
            $table->foreign('implementation_plan_line_id', 'dd_line_fk')
                ->references('id')->on('implementation_plan_lines')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('domestic_disbursements', function (Blueprint $table) {
            $table->dropForeign('dd_line_fk');
            $table->dropIndex('dd_line_idx');
            $table->dropColumn('implementation_plan_line_id');
        });
    }
};
