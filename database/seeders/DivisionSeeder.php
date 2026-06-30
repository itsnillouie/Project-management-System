<?php

namespace Database\Seeders;

use App\Models\Division;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DivisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $divisions = [
            [
                'name' => 'Information Technology Support Division',
                'description' => 'Supports the IT department with technical assistance, system maintenance, and troubleshooting.',
                'is_active' => true,
            ],
            [
                'name' => 'Administrative Resource Management Division',
                'description' => 'Manages administrative tasks, documentations, and records.',
                'is_active' => true,
            ],
            [
                'name' => 'Information Technology Program Management Division',
                'description' => 'Manages IT projects, policies, and procedures.',
                'is_active' => true,
            ],
            [
                'name' => 'Information System Security Division',
                'description' => 'Manages information system security, data protection, and compliance.',
                'is_active' => true,
            ],
            [
                'name' => 'Personnel Training Division',
                'description' => 'Manages training programs, workshops, and seminars.',
                'is_active' => true,
            ],
            [
                'name' => 'Data Management Division',
                'description' => 'Manages data management, storage, and retrieval.',
                'is_active' => true,
            ],
            [
                'name' => 'Systems Management Division',
                'description' => 'Manages systems management, maintenance, and support.',
                'is_active' => true,
            ],
        ];

        foreach ($divisions as $division) {
            Division::firstOrCreate(['name' => $division['name']], $division);
        }
    }
}
