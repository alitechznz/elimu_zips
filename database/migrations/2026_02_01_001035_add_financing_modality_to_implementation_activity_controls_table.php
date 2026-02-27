<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('implementation_activity_controls', function (Blueprint $table) {

            if (!Schema::hasColumn('implementation_activity_controls', 'financing_modality')) {
                $table->string('financing_modality', 80)->nullable()->after('target_activity_id');
            }

            if (!Schema::hasColumn('implementation_activity_controls', 'sponsor_id')) {
                $table->unsignedBigInteger('sponsor_id')->nullable()->after('financing_modality');
            }

            if (!Schema::hasColumn('implementation_activity_controls', 'reason')) {
                $table->text('reason')->nullable()->after('sponsor_id');
            }

            if (!Schema::hasColumn('implementation_activity_controls', 'is_active')) {
                $table->boolean('is_active')->default(1)->after('reason');
            }

            if (!Schema::hasColumn('implementation_activity_controls', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable()->after('is_active');
            }

            if (!Schema::hasColumn('implementation_activity_controls', 'updated_at')) {
                $table->timestamps();
            }
        });
    }

    public function down(): void
    {
        Schema::table('implementation_activity_controls', function (Blueprint $table) {
            if (Schema::hasColumn('implementation_activity_controls', 'financing_modality')) {
                $table->dropColumn('financing_modality');
            }
            if (Schema::hasColumn('implementation_activity_controls', 'sponsor_id')) {
                $table->dropColumn('sponsor_id');
            }
            if (Schema::hasColumn('implementation_activity_controls', 'reason')) {
                $table->dropColumn('reason');
            }
            // Do not drop is_active/created_by/timestamps automatically (depends on your existing schema).
        });
    }
};
