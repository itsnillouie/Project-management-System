<?php

namespace Database\Seeders;

use App\Models\Section;
use App\Models\Division;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get divisions
        $itDivision = Division::where('name', 'Information Technology Support Division')->first();
        $armDivision = Division::where('name', 'Administrative Resource Management Division')->first();
        $itpmDivision = Division::where('name', 'Information Technology Program Management Division')->first();
        $isDivision = Division::where('name', 'Information System Security Division')->first();
        $ptDivision = Division::where('name', 'Personnel Training Division')->first();
        $dmDivision = Division::where('name', 'Data Management Division')->first();
        $smDivision = Division::where('name', 'Systems Management Division')->first();

        // Skip if divisions don't exist
        if (!$itDivision || !$armDivision || !$itpmDivision || !$isDivision || !$ptDivision || !$dmDivision || !$smDivision) {
            $this->command->info('Divisions not found. Please run DivisionSeeder first.');
            return;
        }

        $sections = [
            // IT Division Sections
            [
                'name' => 'Software Development',
                'description' => 'Handles application development and programming tasks.',
                'division_id' => $itDivision->id,
                'is_active' => true,
            ],
            [
                'name' => 'System Administration',
                'description' => 'Manages server infrastructure and system maintenance.',
                'division_id' => $itDivision->id,
                'is_active' => true,
            ],
            [
                'name' => 'Network Security',
                'description' => 'Oversees cybersecurity and network protection.',
                'division_id' => $itDivision->id,
                'is_active' => true,
            ],

            // HR Division Sections
            [
                'name' => 'Recruitment',
                'description' => 'Handles talent acquisition and hiring processes.',
                'division_id' => $armDivision->id,
                'is_active' => true,
            ],
            [
                'name' => 'Employee Relations',
                'description' => 'Manages employee welfare and workplace relations.',
                'division_id' => $armDivision->id,
                'is_active' => true,
            ],

            // Finance Division Sections
            [
                'name' => 'Accounting',
                'description' => 'Handles financial records and bookkeeping.',
                'division_id' => $itpmDivision->id,
                'is_active' => true,
            ],
            [
                'name' => 'Budget Planning',
                'description' => 'Manages financial planning and budget allocation.',
                'division_id' => $itpmDivision->id,
                'is_active' => true,
            ],

            // Operations Division Sections
            [
                'name' => 'Process Improvement',
                'description' => 'Focuses on operational efficiency and optimization.',
                'division_id' => $isDivision->id,
                'is_active' => true,
            ],
            [
                'name' => 'Quality Assurance',
                'description' => 'Ensures quality standards and compliance.',
                'division_id' => $isDivision->id,
                'is_active' => true,
            ],

            // Marketing Division Sections
            [
                'name' => 'Digital Marketing',
                'description' => 'Handles online marketing and social media campaigns.',
                'division_id' => $ptDivision->id,
                'is_active' => true,
            ],
            [
                'name' => 'Brand Management',
                'description' => 'Manages brand identity and corporate communications.',
                'division_id' => $ptDivision->id,
                'is_active' => true,
            ],
            [
                'name' => 'Data Management',
                'description' => 'Manages data management, storage, and retrieval.',
                'division_id' => $dmDivision->id,
                'is_active' => true,
            ],
            [
                'name' => 'Systems Management',
                'description' => 'Manages systems management, maintenance, and support.',
                'division_id' => $smDivision->id,
                'is_active' => true,
            ],
        ];

        foreach ($sections as $section) {
            Section::firstOrCreate(
                ['name' => $section['name'], 'division_id' => $section['division_id']],
                $section
            );
        }
    }
}
