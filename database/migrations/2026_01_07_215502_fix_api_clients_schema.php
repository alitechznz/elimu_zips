<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('api_clients', function (Blueprint $table) {

            // Add scopes column only if missing
            if (!Schema::hasColumn('api_clients', 'scopes')) {
                $table->json('scopes')->nullable()->after('allowed_ips');
            }

            // ❌ DO NOT add foreign key again
            // ❌ DO NOT add unique index again
        });
    }

    public function down(): void
    {
        Schema::table('api_clients', function (Blueprint $table) {

            if (Schema::hasColumn('api_clients', 'scopes')) {
                $table->dropColumn('scopes');
            }

            // ❌ Do NOT drop FK here either (since we didn’t add it)
        });
    }
};
