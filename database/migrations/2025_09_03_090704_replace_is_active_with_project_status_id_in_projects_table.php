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
        Schema::table('projects', function (Blueprint $table) {
            // Add the new project_status_id column
            $table->foreignId('project_status_id')->default(1)->after('color')->constrained('project_statuses')->onDelete('restrict');
            
            // Drop the old is_active column
            $table->dropColumn('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // Drop the foreign key constraint and column
            $table->dropForeign(['project_status_id']);
            $table->dropColumn('project_status_id');
            
            // Add back the is_active column
            $table->boolean('is_active')->default(true);
        });
    }
};