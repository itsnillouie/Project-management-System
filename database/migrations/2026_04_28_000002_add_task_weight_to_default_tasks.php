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
        Schema::table('default_tasks', function (Blueprint $table) {
            if (!Schema::hasColumn('default_tasks', 'task_weight')) {
                $table->decimal('task_weight', 5, 2)->default(10)->after('is_active');
            }
        });

        Schema::table('default_subtasks', function (Blueprint $table) {
            if (!Schema::hasColumn('default_subtasks', 'task_weight')) {
                $table->decimal('task_weight', 5, 2)->default(5)->after('order');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('default_tasks', function (Blueprint $table) {
            $table->dropColumn('task_weight');
        });

        Schema::table('default_subtasks', function (Blueprint $table) {
            $table->dropColumn('task_weight');
        });
    }
};
