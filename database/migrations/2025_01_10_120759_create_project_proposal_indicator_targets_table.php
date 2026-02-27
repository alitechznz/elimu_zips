<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('project_proposal_indicator_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_proposal_indicator_id');
            $table->foreignId('concept_note_id');
            $table->foreignId('created_by');
            $table->text('target_value');
            $table->text('target_unit');
            $table->text('target_year');
            $table->text('data_source');
            $table->text('frequency_data_collection');
            $table->text('data_collection_method_instrument');
            $table->longText('means_verification')->nullable();
            $table->longText('assumption_risk')->nullable();
            $table->text('frequency_reporting')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_proposal_indicator_targets');
    }
};
