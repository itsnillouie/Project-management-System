<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProjectCategory;

class ProjectCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projectClassifications = [
            [
                'name' => 'Admin',
                'description' => 'Projects for administrative and support functions',
                'color' => '#17a2b8',
                'is_active' => true,
            ],
            [
                'name' => 'Operation',
                'description' => 'Operational projects for daily business activities',
                'color' => '#dc3545',
                'is_active' => true,
            ],
            [
                'name' => 'Support Operations',
                'description' => 'Support operations projects and services',
                'color' => '#ffc107',
                'is_active' => true,
            ],
        ];

        foreach ($projectClassifications as $projectCategory) {
            ProjectCategory::updateOrCreate(
                ['name' => $projectCategory['name']],
                [
                    'description' => $projectCategory['description'],
                    'color' => $projectCategory['color'],
                    'is_active' => $projectCategory['is_active'],
                ]
            );
        }

        ProjectCategory::whereIn('name', ['Enhancement', 'Development'])
            ->update(['is_active' => false]);
    }
}