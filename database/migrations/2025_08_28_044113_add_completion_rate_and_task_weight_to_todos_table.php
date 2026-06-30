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
        Schema::table('todos', function (Blueprint $table) {
            $table->decimal('completion_rate', 5, 2)->default(0.00)->comment('Completion rate as percentage (0-100)');
            $table->decimal('task_weight', 5, 2)->default(10.00)->comment('Task weight as percentage of total project (0-100)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('todos', function (Blueprint $table) {
            $table->dropColumn(['completion_rate', 'task_weight']);
        });
    }
};
