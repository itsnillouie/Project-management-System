<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use App\Models\User;
use App\Models\Category;
use Carbon\Carbon;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get some users to create tasks for
        $users = User::where('is_superadmin', false)->take(5)->get();
        $categories = Category::all();
        
        if ($users->isEmpty()) {
            $this->command->info('No users found. Please run UserSeeder first.');
            return;
        }
        
        if ($categories->isEmpty()) {
            $this->command->info('No categories found. Please run CategorySeeder first.');
            return;
        }

        $sampleTasks = [
            [
                'title' => 'Review project documentation',
                'description' => 'Go through the project requirements and update documentation accordingly.',
                'status' => 'pending',
                'priority' => 'high',
                'category_name' => 'Documentation',
                'completion_rate' => 0,
                'due_date' => Carbon::now()->addDays(3),
            ],
            [
                'title' => 'Prepare presentation slides',
                'description' => 'Create slides for the upcoming team meeting presentation.',
                'status' => 'in_progress',
                'priority' => 'urgent',
                'category_name' => 'Design',
                'completion_rate' => 65,
                'due_date' => Carbon::now()->addDays(1),
            ],
            [
                'title' => 'Update team contact list',
                'description' => 'Verify and update contact information for all team members.',
                'status' => 'completed',
                'priority' => 'medium',
                'category_name' => 'Administrative',
                'completion_rate' => 100,
                'due_date' => Carbon::now()->subDays(2),
                'completion_notes' => 'All contacts verified and updated successfully.',
            ],
            [
                'title' => 'Research new technologies',
                'description' => 'Investigate new frameworks and tools that could improve our development process.',
                'status' => 'pending',
                'priority' => 'low',
                'category_name' => 'Research',
                'completion_rate' => 0,
                'due_date' => Carbon::now()->addDays(7),
            ],
            [
                'title' => 'Code review for feature branch',
                'description' => 'Review the latest feature branch and provide feedback.',
                'status' => 'in_progress',
                'priority' => 'high',
                'category_name' => 'Development',
                'completion_rate' => 40,
                'due_date' => Carbon::now()->addDays(2),
            ],
            [
                'title' => 'Update system documentation',
                'description' => 'Update the system architecture documentation with recent changes.',
                'status' => 'pending',
                'priority' => 'medium',
                'category_name' => 'Documentation',
                'completion_rate' => 0,
                'due_date' => Carbon::now()->addDays(5),
            ],
            [
                'title' => 'Plan team building activity',
                'description' => 'Organize a team building event for next month.',
                'status' => 'completed',
                'priority' => 'low',
                'category_name' => 'Administrative',
                'completion_rate' => 100,
                'due_date' => Carbon::now()->subDays(1),
                'completion_notes' => 'Activity planned for next Friday. All team members confirmed attendance.',
            ],
            [
                'title' => 'Optimize database queries',
                'description' => 'Review and optimize slow database queries in the application.',
                'status' => 'pending',
                'priority' => 'high',
                'category_name' => 'Development',
                'completion_rate' => 0,
                'due_date' => Carbon::now()->addDays(4),
            ],
            [
                'title' => 'Setup monitoring tools',
                'description' => 'Configure application monitoring and alerting systems.',
                'status' => 'in_progress',
                'priority' => 'urgent',
                'category_name' => 'Maintenance',
                'completion_rate' => 80,
                'due_date' => Carbon::now()->addDays(1),
            ],
            [
                'title' => 'Write unit tests',
                'description' => 'Add comprehensive unit tests for the new authentication module.',
                'status' => 'pending',
                'priority' => 'medium',
                'category_name' => 'Testing',
                'completion_rate' => 0,
                'due_date' => Carbon::now()->addDays(6),
            ],
        ];

        foreach ($sampleTasks as $taskData) {
            // Randomly assign creator and assignee
            $creator = $users->random();
            $assignee = $users->random();
            
            // Find category by name
            $category = $categories->where('name', $taskData['category_name'])->first();
            
            Task::create([
                'title' => $taskData['title'],
                'description' => $taskData['description'],
                'status' => $taskData['status'],
                'priority' => $taskData['priority'],
                'category_id' => $category ? $category->id : null,
                'completion_rate' => $taskData['completion_rate'],
                'created_by' => $creator->id,
                'assigned_to' => $assignee->id,
                'due_date' => $taskData['due_date'],
                'completion_notes' => $taskData['completion_notes'] ?? null,
            ]);
        }

        $this->command->info('Sample tasks created successfully!');
    }
}
