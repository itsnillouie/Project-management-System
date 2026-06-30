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
        // Add progress_updated_at to todos table if it doesn't exist
        if (Schema::hasTable('todos') && !Schema::hasColumn('todos', 'progress_updated_at')) {
            Schema::table('todos', function (Blueprint $table) {
                $table->dateTime('progress_updated_at')->nullable()->after('completed_at');
            });
        }

        // Add progress_updated_at to subtasks table if it doesn't exist
        if (Schema::hasTable('subtasks') && !Schema::hasColumn('subtasks', 'progress_updated_at')) {
            Schema::table('subtasks', function (Blueprint $table) {
                $table->dateTime('progress_updated_at')->nullable()->after('completed_at');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop progress_updated_at from todos table
        if (Schema::hasTable('todos') && Schema::hasColumn('todos', 'progress_updated_at')) {
            Schema::table('todos', function (Blueprint $table) {
                $table->dropColumn('progress_updated_at');
            });
        }

        // Drop progress_updated_at from subtasks table
        if (Schema::hasTable('subtasks') && Schema::hasColumn('subtasks', 'progress_updated_at')) {
            Schema::table('subtasks', function (Blueprint $table) {
                $table->dropColumn('progress_updated_at');
            });
        }
    }
};
