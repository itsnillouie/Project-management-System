<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProjectActivity;

class ProjectActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $activities = [
            [
                'name' => 'System Investigation',
                'code' => 'SI',
                'description' => 'Initial investigation and requirements gathering phase',
                'is_active' => true,
            ],
            [
                'name' => 'Systems Analysis & Design',
                'code' => 'SAD',
                'description' => 'System analysis and design phase including architecture planning',
                'is_active' => true,
            ],
            [
                'name' => 'Program Development',
                'code' => 'PD',
                'description' => 'Core programming and development activities',
                'is_active' => true,
            ],
            
            [
                'name' => 'System Implementation',
                'code' => 'SIM',
                'description' => 'Implementation and deployment of the system',
                'is_active' => true,
            ],
            [
                'name' => 'System Documentation',
                'code' => 'SD',
                'description' => 'Documentation creation and maintenance activities',
                'is_active' => true,
            ],
        ];

        foreach ($activities as $activity) {
            ProjectActivity::create($activity);
        }
    }
}
