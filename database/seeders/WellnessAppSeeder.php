<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\ProjectStatus;
use App\Models\ProjectType;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WellnessAppSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ownerId = User::where('email', 'superadmin@todoapp.com')->value('id');
        $projectStatusId = ProjectStatus::where('name', 'Ongoing')->value('id');
        $projectTypeId = ProjectType::where('name', 'Mobile Based')->value('id');
        $projectCategoryId = ProjectCategory::where('name', 'Support Operations')->value('id');

        if (!$ownerId || !$projectStatusId) {
            $this->command->error('WELLNESS APP seeder requires Super Admin and Ongoing project status to exist.');
            return;
        }

        Project::updateOrCreate(
            ['name' => 'WELLNESS APP'],
            [
                'description' => 'WELLNESS APP is the current project for staff wellness and health monitoring.',
                'user_id' => $ownerId,
                'start_date' => Carbon::today()->subDays(7)->toDateString(),
                'target_date' => Carbon::today()->addMonths(3)->toDateString(),
                'project_owner' => 'Super Admin',
                'priority' => 'high',
                'project_status_id' => $projectStatusId,
                'approval_status' => 'approved',
                'color' => '#22C55E',
                'project_type_id' => $projectTypeId,
                'project_category_id' => $projectCategoryId,
            ]
        );

        $this->command->info('WELLNESS APP project seeded.');
    }
}
