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
        // Add weight column to project_activities table (check if column doesn't exist)
        if (!Schema::hasColumn('project_activities', 'weight')) {
            Schema::table('project_activities', function (Blueprint $table) {
                $table->decimal('weight', 5, 2)->default(10.00)->after('is_active')->comment('Activity weight percentage');
            });
        }

        // Add start_date column to todos table (check if column doesn't exist)
        if (!Schema::hasColumn('todos', 'start_date')) {
            Schema::table('todos', function (Blueprint $table) {
                $table->date('start_date')->nullable()->after('project_activity_id')->comment('Task start date');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop start_date column from todos table
        Schema::table('todos', function (Blueprint $table) {
            $table->dropColumn('start_date');
        });

        // Drop weight column from project_activities table
        Schema::table('project_activities', function (Blueprint $table) {
            $table->dropColumn('weight');
        });
    }
};
