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
            if (!Schema::hasColumn('titles', 'abbreviation')) {
                $table->string('abbreviation', 20)->nullable()->after('name');
            }
        });

        $rankNameMap = [
            'POLICE GENERAL PGEN' => ['name' => 'POLICE GENERAL', 'abbreviation' => 'PGEN'],
            'POLICE LIEUTENANT GENERAL PLTGEN' => ['name' => 'POLICE LIEUTENANT GENERAL', 'abbreviation' => 'PLTGEN'],
            'POLICE MAJOR GENERAL PMGEN' => ['name' => 'POLICE MAJOR GENERAL', 'abbreviation' => 'PMGEN'],
            'POLICE BRIGADIER GENERAL PBGEN' => ['name' => 'POLICE BRIGADIER GENERAL', 'abbreviation' => 'PBGEN'],
            'POLICE COLONEL PCOL' => ['name' => 'POLICE COLONEL', 'abbreviation' => 'PCOL'],
            'POLICE LIEUTENANT COLONEL PLTCOL' => ['name' => 'POLICE LIEUTENANT COLONEL', 'abbreviation' => 'PLTCOL'],
            'POLICE MAJOR PMAJ' => ['name' => 'POLICE MAJOR', 'abbreviation' => 'PMAJ'],
            'POLICE CAPTAIN PCPT' => ['name' => 'POLICE CAPTAIN', 'abbreviation' => 'PCPT'],
            'POLICE LIEUTENANT PLT' => ['name' => 'POLICE LIEUTENANT', 'abbreviation' => 'PLT'],
            'Police Executive Master Sergeant PEMS' => ['name' => 'Police Executive Master Sergeant', 'abbreviation' => 'PEMS'],
            'Police Chief Master Sergeant PCMS' => ['name' => 'Police Chief Master Sergeant', 'abbreviation' => 'PCMS'],
            'Police Senior Master Sergeant PSMS' => ['name' => 'Police Senior Master Sergeant', 'abbreviation' => 'PSMS'],
            'Police Master Sergeant PMSg' => ['name' => 'Police Master Sergeant', 'abbreviation' => 'PMSg'],
            'Police Staff Sergeant PSSg' => ['name' => 'Police Staff Sergeant', 'abbreviation' => 'PSSg'],
            'Police Corporal PCpl' => ['name' => 'Police Corporal', 'abbreviation' => 'PCpl'],
            'Patrolman/Patrolwoman Pat' => ['name' => 'Patrolman/Patrolwoman', 'abbreviation' => 'Pat'],
            'NON-UNIFORMED PERSONNEL NUP' => ['name' => 'NON-UNIFORMED PERSONNEL', 'abbreviation' => 'NUP'],
        ];

        foreach ($rankNameMap as $oldName => $mapped) {
            DB::table('titles')
                ->where('name', $oldName)
                ->update([
                    'name' => $mapped['name'],
                    'abbreviation' => $mapped['abbreviation'],
                ]);

            DB::table('titles')
                ->where('name', $mapped['name'])
                ->whereNull('abbreviation')
                ->update(['abbreviation' => $mapped['abbreviation']]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('titles', function (Blueprint $table) {
            if (Schema::hasColumn('titles', 'abbreviation')) {
                $table->dropColumn('abbreviation');
            }
        });
    }
};
