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
        Schema::table('users', function (Blueprint $table) {
            // Add title_id foreign key
            $table->foreignId('title_id')->nullable()->after('last_name')->constrained('titles')->onDelete('set null');
            
            // Remove the old title column
            $table->dropColumn('title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Add back the title column
            $table->string('title')->nullable()->after('last_name');
            
            // Remove the title_id foreign key
            $table->dropForeign(['title_id']);
            $table->dropColumn('title_id');
        });
    }
};
