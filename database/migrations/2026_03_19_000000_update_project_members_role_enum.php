<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change the column to varchar temporarily to allow data updates
        Schema::table('project_members', function (Blueprint $table) {
            $table->string('role')->change();
        });

        // Update existing roles to new values
        DB::table('project_members')
            ->where('role', 'owner')
            ->update(['role' => 'manager']);
        
        DB::table('project_members')
            ->where('role', 'admin')
            ->update(['role' => 'lead']);

        // Change back to enum with new values
        Schema::table('project_members', function (Blueprint $table) {
            $table->enum('role', ['manager', 'lead', 'member'])->default('member')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Change the column to varchar temporarily
        Schema::table('project_members', function (Blueprint $table) {
            $table->string('role')->change();
        });

        // Update back to old roles
        DB::table('project_members')
            ->where('role', 'manager')
            ->update(['role' => 'owner']);
        
        DB::table('project_members')
            ->where('role', 'lead')
            ->update(['role' => 'admin']);

        // Revert to old enum
        Schema::table('project_members', function (Blueprint $table) {
            $table->enum('role', ['owner', 'admin', 'member'])->default('member')->change();
        });
    }
};
