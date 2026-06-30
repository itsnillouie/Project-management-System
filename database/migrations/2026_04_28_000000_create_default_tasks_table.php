<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('default_tasks')) {
            Schema::create('default_tasks', function (Blueprint $table) {
                $table->id();
                $table->string('title')->unique();
                $table->text('description')->nullable();
                $table->integer('order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            Schema::create('default_subtasks', function (Blueprint $table) {
                $table->id();
                $table->foreignId('default_task_id')->constrained('default_tasks')->onDelete('cascade');
                $table->string('title');
                $table->text('description')->nullable();
                $table->integer('order')->default(0);
                $table->timestamps();
            });

            // Seed default tasks
            $this->seedDefaultTasks();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('default_subtasks');
        Schema::dropIfExists('default_tasks');
    }

    private function seedDefaultTasks()
    {
        $defaultTodos = [
            [
                'title' => 'SYSTEMS INVESTIGATION',
                'description' => 'Conduct initial systems investigation and analysis',
                'subtasks' => [
                    'Data Gathering / Identification of Input and Output Requirements',
                    'Interview Stakeholders'
                ]
            ],
            [
                'title' => 'SYSTEMS ANALYSIS AND DESIGN',
                'description' => 'Perform detailed systems analysis and design',
                'subtasks' => [
                    'Analysis of Input and Output Requirements',
                    'Prepares existing process flow/proposed system process flow',
                    'Creation of database',
                    'Prepares File Structure and Data Dictionary',
                    'Prepares Entity Relationship and Conceptual Data Model',
                    'Prepares Concept of Operation'
                ]
            ],
            [
                'title' => 'PROGRAM DEVELOPMENT',
                'description' => 'Develop the software programs and applications',
                'subtasks' => [
                    'User Interface Design',
                    'User Login',
                    'Dashboard',
                    'Data Entry',
                    'Report Generation',
                    'User Maintenance',
                    'System Maintenance',
                    'Integration'
                ]
            ],
            [
                'title' => 'System Implementation',
                'description' => 'Implement the system in production environment',
                'subtasks' => [
                    'Pre Implementation',
                    'System Presentation',
                    'System Testing/Simulation',
                    'System Modification',
                    'Implementation',
                    'User Acceptance Testing',
                    'User Training',
                    'User Acceptance',
                    'Post Implementation',
                    'System Monitoring and Evaluation'
                ]
            ],
            [
                'title' => 'System Documentation',
                'description' => 'Create comprehensive system documentation',
                'subtasks' => [
                    'Documentation',
                    'User Manual',
                    'Project Fact Sheet'
                ]
            ]
        ];

        $order = 0;
        foreach ($defaultTodos as $todoData) {
            $task = \DB::table('default_tasks')->insertGetId([
                'title' => $todoData['title'],
                'description' => $todoData['description'],
                'order' => $order++,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $subtaskOrder = 0;
            foreach ($todoData['subtasks'] as $subtaskTitle) {
                \DB::table('default_subtasks')->insert([
                    'default_task_id' => $task,
                    'title' => $subtaskTitle,
                    'description' => null,
                    'order' => $subtaskOrder++,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
};
