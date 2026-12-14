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
        if (! Schema::hasColumn('notifications', 'is_read')) {
            Schema::table('notifications', function (Blueprint $table): void {
                $table->boolean('is_read')->default(false);
            });
        }

        if (! Schema::hasIndex('notifications', 'notifications_account_read_idx')) {
            Schema::table('notifications', function (Blueprint $table): void {
                $table->index(['account_id', 'is_read'], 'notifications_account_read_idx');
            });
        }

        if (! Schema::hasIndex('join_requests', 'join_requests_account_post_unique')) {
            Schema::table('join_requests', function (Blueprint $table): void {
                $table->unique(['account_id', 'post_id'], 'join_requests_account_post_unique');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasIndex('join_requests', 'join_requests_account_post_unique')) {
            Schema::table('join_requests', function (Blueprint $table): void {
                $table->dropUnique('join_requests_account_post_unique');
            });
        }

        if (Schema::hasIndex('notifications', 'notifications_account_read_idx')) {
            Schema::table('notifications', function (Blueprint $table): void {
                $table->dropIndex('notifications_account_read_idx');
            });
        }
    }
};
