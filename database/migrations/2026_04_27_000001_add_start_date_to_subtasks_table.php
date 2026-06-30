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
        if (!Schema::hasColumn('subtasks', 'start_date')) {
            Schema::table('subtasks', function (Blueprint $table) {
                $table->date('start_date')->nullable()->after('status');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('subtasks', 'start_date')) {
            Schema::table('subtasks', function (Blueprint $table) {
                $table->dropColumn('start_date');
            });
        }
    }
};
