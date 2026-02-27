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
        Schema::create('sector_institution_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id');
            $table->foreignId('sector_id');
            $table->foreignId('institution_id');

            $table->unique(['program_id', 'sector_id', 'institution_id'], 'sec_inst_prog_unique');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sector_institution_programs');
    }
};
