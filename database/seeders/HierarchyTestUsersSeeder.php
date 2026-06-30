<?php

namespace Database\Seeders;

use App\Models\Division;
use App\Models\Section;
use App\Models\Title;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class HierarchyTestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $commandTitleId = Title::where('name', 'Command Group')->value('id');
        $divisionChiefTitleId = Title::where('name', 'Division Chief')->value('id');
        $sectionChiefTitleId = Title::where('name', 'Section Chief')->value('id');
        $staffTitleId = Title::where('name', 'Team Leader')->value('id');

        $itDivisionId = Division::where('name', 'Information Technology Support Division')->value('id');
        $softwareSectionId = Section::where('name', 'Software Development')->value('id');

        if (!$commandTitleId || !$divisionChiefTitleId || !$sectionChiefTitleId || !$staffTitleId) {
            $this->command->error('Missing titles. Please run TitleSeeder first.');
            return;
        }

        if (!$itDivisionId || !$softwareSectionId) {
            $this->command->error('Missing division/section. Please run DivisionSeeder and SectionSeeder first.');
            return;
        }

        $users = [
            [
                'email' => 'commander@todoapp.com',
                'name' => 'Commander John Smith',
                'first_name' => 'Commander',
                'last_name' => 'Smith',
                'title_id' => $commandTitleId,
                'division_id' => $itDivisionId,
                'section_id' => $softwareSectionId,
                'is_superadmin' => false,
            ],
            [
                'email' => 'division.chief@todoapp.com',
                'name' => 'Diana Division',
                'first_name' => 'Diana',
                'last_name' => 'Division',
                'title_id' => $divisionChiefTitleId,
                'division_id' => $itDivisionId,
                'section_id' => null,
                'is_superadmin' => false,
            ],
            [
                'email' => 'section.chief@todoapp.com',
                'name' => 'Sam Section',
                'first_name' => 'Sam',
                'last_name' => 'Section',
                'title_id' => $sectionChiefTitleId,
                'division_id' => $itDivisionId,
                'section_id' => $softwareSectionId,
                'is_superadmin' => false,
            ],
            [
                'email' => 'staff@todoapp.com',
                'name' => 'Stacy Staff',
                'first_name' => 'Stacy',
                'last_name' => 'Staff',
                'title_id' => $staffTitleId,
                'division_id' => $itDivisionId,
                'section_id' => $softwareSectionId,
                'is_superadmin' => false,
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                array_merge($userData, [
                    'password' => Hash::make('password'),
                    'is_active' => true,
                ])
            );
        }

        $this->command->info('Hierarchy test users ready. Password: password');
    }
}
