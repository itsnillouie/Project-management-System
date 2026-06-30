<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProjectStatus;

class ProjectStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projectStatuses = [
            [
                'name' => 'Ongoing',
                'color' => '#3B82F6', // Blue
                'description' => 'Project is currently active and in progress',
                'is_active' => true,
            ],
            [
                'name' => 'Completed',
                'color' => '#10B981', // Green
                'description' => 'Project has been completed successfully',
                'is_active' => true,
            ],
            [
                'name' => 'On Hold',
                'color' => '#F59E0B', // Yellow/Orange
                'description' => 'Project is temporarily paused or suspended',
                'is_active' => true,
            ],
        ];

        foreach ($projectStatuses as $status) {
            ProjectStatus::updateOrCreate(
                ['name' => $status['name']],
                [
                    'color' => $status['color'],
                    'description' => $status['description'],
                    'is_active' => $status['is_active'],
                ]
            );
        }
    }
}