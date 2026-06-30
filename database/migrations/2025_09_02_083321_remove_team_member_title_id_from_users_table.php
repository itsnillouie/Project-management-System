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
        // Check if the column exists before trying to drop it
        if (Schema::hasColumn('users', 'team_member_title_id')) {
            Schema::table('users', function (Blueprint $table) {
                // Remove the team_member_title_id foreign key and column
                $table->dropForeign(['team_member_title_id']);
                $table->dropColumn('team_member_title_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Only add back if the column doesn't exist and the team_member_titles table exists
        if (!Schema::hasColumn('users', 'team_member_title_id') && Schema::hasTable('team_member_titles')) {
            Schema::table('users', function (Blueprint $table) {
                // Add back the team_member_title_id foreign key and column
                $table->foreignId('team_member_title_id')->nullable()->after('title_id')->constrained('team_member_titles')->onDelete('set null');
            });
        }
    }
};
