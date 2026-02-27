<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_access_logs', function (Blueprint $table) {
            $table->id();

            $table->string('institution_code')->index();
            $table->unsignedBigInteger('client_id')->nullable();

            $table->string('endpoint');
            $table->string('method', 10);
            $table->string('ip_address', 45);

            $table->integer('status_code')->nullable();
            $table->string('user_agent')->nullable();

            $table->string('payload_hash')->nullable(); // optional (privacy-safe)
            $table->timestamp('accessed_at')->useCurrent();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_access_logs');
    }
};
