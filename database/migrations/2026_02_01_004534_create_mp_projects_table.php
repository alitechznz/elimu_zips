<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mp_projects', function (Blueprint $table) {
            $table->id();

            $table->enum('member_type', ['MBUNGE', 'WAKILISHI'])->index();
            $table->string('project_title');
            $table->string('constituency')->nullable();

            $table->decimal('amount', 18, 2)->nullable();
            $table->string('currency', 10)->default('TZS');

            $table->enum('status', ['Draft', 'Submitted', 'Approved', 'Ongoing', 'Completed'])->default('Draft')->index();
            $table->text('description')->nullable();

            $table->unsignedBigInteger('created_by')->nullable()->index();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mp_projects');
    }
};
