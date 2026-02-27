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
        Schema::create('screening_appraisal_question_scores', function (Blueprint $table) {
            $table->id();
            $table->integer('score_value');
            $table->string('page');
            $table->tinyInteger('status')->default(1)->comment('1 = Active, 2 = Suspended');
            $table->foreignId('created_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('screening_appraisal_question_scores');
    }
};
