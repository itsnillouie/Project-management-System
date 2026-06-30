<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProjectType;

class ProjectTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projectTypes = [
            [
                'name' => 'Web Based',
                'description' => 'Projects are web based',
                'color' => '#007bff',
                'is_active' => true,
            ],
            [
                'name' => 'Lan Based',
                'description' => 'LAN-based projects',
                'color' => '#28a745',
                'is_active' => true,
            ],
            [
                'name' => 'Mobile Based',
                'description' => 'Mobile-based projects',
                'color' => '#9479c5',
                'is_active' => true,
            ],
            [
                'name' => 'Standalone',
                'description' => 'Standalone projects',
                'color' => '#fd7e14',
                'is_active' => true,
            ]
        ];

        foreach ($projectTypes as $projectType) {
            ProjectType::updateOrCreate(
                ['name' => $projectType['name']],
                [
                    'description' => $projectType['description'],
                    'color' => $projectType['color'],
                    'is_active' => $projectType['is_active'],
                ]
            );
        }
    }
}