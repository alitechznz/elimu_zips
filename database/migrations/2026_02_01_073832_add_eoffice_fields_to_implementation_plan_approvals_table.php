<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('implementation_plan_approvals', function (Blueprint $table) {
            $table->string('eoffice_reference_no', 120)->nullable()->after('review_comment');
            $table->string('eoffice_letter_path')->nullable()->after('eoffice_reference_no');
            $table->string('eoffice_letter_original_name')->nullable()->after('eoffice_letter_path');
        });
    }

    public function down(): void
    {
        Schema::table('implementation_plan_approvals', function (Blueprint $table) {
            $table->dropColumn([
                'eoffice_reference_no',
                'eoffice_letter_path',
                'eoffice_letter_original_name',
            ]);
        });
    }
};
