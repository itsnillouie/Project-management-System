<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Title;

class TitleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Organizational titles (is_rank = false)
        $titles = [
            [
                'name' => 'Command Group',
                'description' => 'Highest level of authority and decision making',
                'hierarchy_level' => 1,
                'is_active' => true,
                'is_rank' => false,
            ],
            [
                'name' => 'Division Chief',
                'description' => 'Manages and oversees division operations',
                'hierarchy_level' => 2,
                'is_active' => true,
                'is_rank' => false,
            ],
            [
                'name' => 'Section Chief',
                'description' => 'Manages and oversees section operations',
                'hierarchy_level' => 3,
                'is_active' => true,
                'is_rank' => false,
            ],
            [
                'name' => 'Team Leader',
                'description' => 'Team leader and member personnel',
                'hierarchy_level' => 4,
                'is_active' => true,
                'is_rank' => false,
            ],
            [
                'name' => 'Member',
                'description' => 'Regular member in hierarchy',
                'hierarchy_level' => 5,
                'is_active' => true,
                'is_rank' => false,
            ],
        ];

        foreach ($titles as $title) {
            Title::updateOrCreate(['name' => $title['name']], $title);
        }

        // Police ranks (is_rank = true)
        $ranks = [
            ['name' => 'POLICE GENERAL',               'abbreviation' => 'PGEN'],
            ['name' => 'POLICE LIEUTENANT GENERAL',     'abbreviation' => 'PLTGEN'],
            ['name' => 'POLICE MAJOR GENERAL',          'abbreviation' => 'PMGEN'],
            ['name' => 'POLICE BRIGADIER GENERAL',      'abbreviation' => 'PBGEN'],
            ['name' => 'POLICE COLONEL',                'abbreviation' => 'PCOL'],
            ['name' => 'POLICE LIEUTENANT COLONEL',     'abbreviation' => 'PLTCOL'],
            ['name' => 'POLICE MAJOR',                  'abbreviation' => 'PMAJ'],
            ['name' => 'POLICE CAPTAIN',                'abbreviation' => 'PCPT'],
            ['name' => 'POLICE LIEUTENANT',             'abbreviation' => 'PLT'],
            ['name' => 'Police Executive Master Sergeant', 'abbreviation' => 'PEMS'],
            ['name' => 'Police Chief Master Sergeant',  'abbreviation' => 'PCMS'],
            ['name' => 'Police Senior Master Sergeant', 'abbreviation' => 'PSMS'],
            ['name' => 'Police Master Sergeant',        'abbreviation' => 'PMSg'],
            ['name' => 'Police Staff Sergeant',         'abbreviation' => 'PSSg'],
            ['name' => 'Police Corporal',               'abbreviation' => 'PCpl'],
            ['name' => 'Patrolman/Patrolwoman',         'abbreviation' => 'Pat'],
            ['name' => 'NON-UNIFORMED PERSONNEL',       'abbreviation' => 'NUP'],
        ];

        foreach ($ranks as $rank) {
            Title::updateOrCreate(['name' => $rank['name']], [
                'abbreviation'    => $rank['abbreviation'],
                'description'     => $rank['name'] . ' rank',
                'hierarchy_level' => 99,
                'is_active'       => true,
                'is_rank'         => true,
            ]);
        }

        $this->command->info('Titles and ranks seeded successfully!');
    }
}
