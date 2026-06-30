<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('todos', function (Blueprint $table) {
            if (!Schema::hasColumn('todos', 'status')) {
                $table->enum('status', ['pending', 'in_progress', 'completed'])->default('pending')->after('priority');
            }
        });

        // Backfill status from existing completed flag (if present)
        if (Schema::hasColumn('todos', 'completed')) {
            DB::table('todos')->where('completed', true)->update(['status' => 'completed']);
            DB::table('todos')->where('completed', false)->update(['status' => 'pending']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('todos', function (Blueprint $table) {
            if (Schema::hasColumn('todos', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};