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
        Schema::table('titles', function (Blueprint $table) {
            $table->boolean('is_rank')->default(false)->after('is_active');
        });

        // Mark police rank titles as is_rank = true
        // Non-rank titles are: Command Group, Division Chief, Section Chief, Team Leader, Member
        DB::table('titles')
            ->whereNotIn('name', ['Command Group', 'Division Chief', 'Section Chief', 'Team Leader', 'Member'])
            ->update(['is_rank' => true]);
    }

    public function down(): void
    {
        Schema::table('titles', function (Blueprint $table) {
            $table->dropColumn('is_rank');
        });
    }
};
