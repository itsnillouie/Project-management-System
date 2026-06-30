<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('titles')->where('name', 'Command')->update(['name' => 'Command Group']);
        DB::table('titles')->where('name', 'Staff')->update(['name' => 'Team Leader']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('titles')->where('name', 'Command Group')->update(['name' => 'Command']);
        DB::table('titles')->where('name', 'Team Leader')->update(['name' => 'Staff']);
    }
};
