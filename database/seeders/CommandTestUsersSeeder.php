<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Title;
use App\Models\Division;
use App\Models\Section;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CommandTestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get titles
        $commandTitle = Title::where('name', 'Command Group')->first();
        $sectionChiefTitle = Title::where('name', 'Section Chief')->first();
        
        // Get divisions
        $itDivision = Division::where('name', 'Information Technology')->first();
        $hrDivision = Division::where('name', 'Human Resources')->first();
        $financeDivision = Division::where('name', 'Finance')->first();
        
        // Get sections
        $softwareDevSection = Section::where('name', 'Software Development')->first();
        $recruitmentSection = Section::where('name', 'Recruitment')->first();
        $accountingSection = Section::where('name', 'Accounting')->first();

        // Create Command user
        if ($commandTitle) {
            User::create([
                'name' => 'Commander John Smith',
                'email' => 'commander@todoapp.com',
                'password' => Hash::make('password'),
                'title_id' => $commandTitle->id,
                'is_superadmin' => false,
            ]);
        }

        // Create Section Chiefs
        if ($sectionChiefTitle && $itDivision && $softwareDevSection) {
            User::create([
                'name' => 'Sarah Johnson',
                'email' => 'sarah.johnson@todoapp.com',
                'password' => Hash::make('password'),
                'title_id' => $sectionChiefTitle->id,
                'division_id' => $itDivision->id,
                'section_id' => $softwareDevSection->id,
                'is_superadmin' => false,
            ]);
        }

        if ($sectionChiefTitle && $hrDivision && $recruitmentSection) {
            User::create([
                'name' => 'Michael Brown',
                'email' => 'michael.brown@todoapp.com',
                'password' => Hash::make('password'),
                'title_id' => $sectionChiefTitle->id,
                'division_id' => $hrDivision->id,
                'section_id' => $recruitmentSection->id,
                'is_superadmin' => false,
            ]);
        }

        if ($sectionChiefTitle && $financeDivision && $accountingSection) {
            User::create([
                'name' => 'Emily Davis',
                'email' => 'emily.davis@todoapp.com',
                'password' => Hash::make('password'),
                'title_id' => $sectionChiefTitle->id,
                'division_id' => $financeDivision->id,
                'section_id' => $accountingSection->id,
                'is_superadmin' => false,
            ]);
        }
    }
}
