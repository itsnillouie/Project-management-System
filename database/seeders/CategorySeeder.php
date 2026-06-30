<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Development',
                'description' => 'Software development and programming tasks',
                'color' => '#3B82F6', // Blue
            ],
            [
                'name' => 'Design',
                'description' => 'UI/UX design and creative tasks',
                'color' => '#8B5CF6', // Purple
            ],
            [
                'name' => 'Testing',
                'description' => 'Quality assurance and testing tasks',
                'color' => '#10B981', // Green
            ],
            [
                'name' => 'Documentation',
                'description' => 'Writing and maintaining documentation',
                'color' => '#F59E0B', // Orange
            ],
            [
                'name' => 'Research',
                'description' => 'Research and analysis tasks',
                'color' => '#EF4444', // Red
            ],
            [
                'name' => 'Meeting',
                'description' => 'Meetings and collaboration tasks',
                'color' => '#6B7280', // Gray
            ],
            [
                'name' => 'Administrative',
                'description' => 'Administrative and organizational tasks',
                'color' => '#84CC16', // Lime
            ],
            [
                'name' => 'Maintenance',
                'description' => 'System maintenance and updates',
                'color' => '#F97316', // Orange
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }

        $this->command->info('Categories seeded successfully!');
    }
}
