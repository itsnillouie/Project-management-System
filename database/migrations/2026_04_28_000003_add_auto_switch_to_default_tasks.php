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
            if (!Schema::hasColumn('default_tasks', 'is_auto_template')) {
                $table->boolean('is_auto_template')->default(false)->after('is_active');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('default_tasks', function (Blueprint $table) {
            $table->dropColumn('is_auto_template');
        });
    }
};
