<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('implementation_activity_controls')) return;

        Schema::create('implementation_activity_controls', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('concept_note_id')->index();
            $table->unsignedBigInteger('proposal_activity_id')->index(); // source
            $table->string('planned_year', 20)->nullable()->index();      // null = all years
            $table->enum('action', ['LOCK','REALLOCATE','MERGE'])->index();
            $table->unsignedBigInteger('target_activity_id')->nullable()->index(); // target for REALLOCATE/MERGE
            $table->text('reason')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('implementation_activity_controls');
    }
};
