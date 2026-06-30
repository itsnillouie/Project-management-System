<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\ProjectStatus;
use App\Models\ProjectType;
use App\Models\Subtask;
use App\Models\Todo;
use App\Models\User;
use Illuminate\Database\Seeder;

class CurrentProjectsSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::where('email', 'superadmin@todoapp.com')->first();
        $completedStatusId = ProjectStatus::where('name', 'Completed')->value('id');
        $ongoingStatusId = ProjectStatus::where('name', 'Ongoing')->value('id');
        $mobileBasedTypeId = ProjectType::where('name', 'Mobile Based')->value('id');
        $standaloneTypeId = ProjectType::where('name', 'Standalone')->value('id');
        $supportOperationsCategoryId = ProjectCategory::where('name', 'Support Operations')->value('id');

        if (! $superAdmin || ! $completedStatusId || ! $ongoingStatusId || ! $mobileBasedTypeId || ! $standaloneTypeId || ! $supportOperationsCategoryId) {
            $this->command->error('Current projects seeder requires superadmin, Completed/Ongoing statuses, Mobile Based/Standalone project types, and Support Operations project category to exist.');
            return;
        }

        $projects = [
            'Personal Tasks' => [
                'description' => 'Default project for personal tasks',
                'start_date' => '2026-05-25',
                'target_date' => '2027-05-25',
                'project_owner' => 'Super Admin',
                'remarks' => 'Default project created automatically',
                'priority' => 'medium',
                'user_id' => $superAdmin->id,
                'project_type_id' => null,
                'project_category_id' => null,
                'project_status_id' => $ongoingStatusId,
                'approval_status' => 'approved',
                'reviewed_by' => $superAdmin->id,
                'reviewed_at' => '2026-05-25 01:03:46',
                'color' => '#3B82F6',
                'assigned_to' => null,
                'dev_tools' => null,
            ],
            'WELLNESS APP' => [
                'description' => null,
                'start_date' => '2025-09-01',
                'target_date' => '2026-05-31',
                'project_owner' => 'Information Technology Management Service',
                'remarks' => null,
                'priority' => 'medium',
                'user_id' => $superAdmin->id,
                'project_type_id' => $mobileBasedTypeId,
                'project_category_id' => $supportOperationsCategoryId,
                'project_status_id' => $completedStatusId,
                'approval_status' => 'approved',
                'reviewed_by' => $superAdmin->id,
                'reviewed_at' => '2026-05-25 01:08:52',
                'color' => '#696cff',
                'assigned_to' => null,
                'dev_tools' => null,
            ],
            'Online IAS Desk Information System (OIASDIS)' => [
                'description' => "A web-based information system specifically designed to facilitate public engagement with the PNP. Its primary function is to serve as a comprehensive platform for the collection of reports and information from concerned citizens and external stakeholders regarding both complaints against PNP personnel and compliments acknowledging exemplary service and dedication.\n\nThis portal operates with two distinct components: a public-facing system readily accessible for direct use by citizens and external stakeholders to submit their reports, and the \"I Am Speaking Admin Portal,\" which is exclusively utilized by IAS personnel for monitoring, processing, and management of all submitted reports.",
                'start_date' => '2025-06-01',
                'target_date' => '2026-04-30',
                'project_owner' => 'Information Technology Management Service',
                'remarks' => null,
                'priority' => 'medium',
                'user_id' => $superAdmin->id,
                'project_type_id' => $standaloneTypeId,
                'project_category_id' => $supportOperationsCategoryId,
                'project_status_id' => $ongoingStatusId,
                'approval_status' => 'approved',
                'reviewed_by' => $superAdmin->id,
                'reviewed_at' => '2026-05-25 01:08:52',
                'color' => '#696cff',
                'assigned_to' => null,
                'dev_tools' => null,
            ],
            'Internal Disciplinary Mechanism Information System  (IDMIS)' => [
                'description' => 'A web-based information system for monitoring the status and/or progress of all the programs and activities as executed by the approach committees under the PNP Internal Disciplinary Mechanism: Preventive, Punitive, Restorative.',
                'start_date' => '2025-01-01',
                'target_date' => '2026-06-30',
                'project_owner' => 'Information Technology Management Service',
                'remarks' => null,
                'priority' => 'medium',
                'user_id' => $superAdmin->id,
                'project_type_id' => $standaloneTypeId,
                'project_category_id' => $supportOperationsCategoryId,
                'project_status_id' => $ongoingStatusId,
                'approval_status' => 'approved',
                'reviewed_by' => $superAdmin->id,
                'reviewed_at' => '2026-05-25 01:08:52',
                'color' => '#696cff',
                'assigned_to' => null,
                'dev_tools' => null,
            ],
        ];

        foreach ($projects as $name => $projectData) {
            Project::updateOrCreate(['name' => $name], $projectData);
        }

        $projectMap = Project::whereIn('name', array_keys($projects))->get()->keyBy('name');

        $this->seedTaskSet($projectMap['WELLNESS APP'], $this->wellnessTaskSet($superAdmin->id));
        $this->seedTaskSet($projectMap['Online IAS Desk Information System (OIASDIS)'], $this->completedTaskSet($superAdmin->id));
        $this->seedTaskSet($projectMap['Internal Disciplinary Mechanism Information System  (IDMIS)'], $this->idmisTaskSet($superAdmin->id));

        $this->command->info('Current projects seeded successfully.');
    }

    private function seedTaskSet(Project $project, array $taskDefinitions): void
    {
        foreach ($taskDefinitions as $todoDefinition) {
            $todo = Todo::updateOrCreate(
                ['title' => $todoDefinition['title'], 'project_id' => $project->id],
                [
                    'description' => $todoDefinition['description'],
                    'priority' => $todoDefinition['priority'],
                    'status' => $todoDefinition['status'],
                    'due_date' => $todoDefinition['due_date'],
                    'user_id' => $todoDefinition['user_id'],
                    'project_id' => $project->id,
                    'completion_rate' => $todoDefinition['completion_rate'],
                    'task_weight' => $todoDefinition['task_weight'],
                    'remarks' => $todoDefinition['remarks'],
                    'completed_at' => $todoDefinition['completed_at'],
                ]
            );

            foreach ($todoDefinition['subtasks'] as $subtaskDefinition) {
                Subtask::updateOrCreate(
                    ['title' => $subtaskDefinition['title'], 'todo_id' => $todo->id],
                    [
                        'description' => $subtaskDefinition['description'],
                        'priority' => $subtaskDefinition['priority'],
                        'status' => $subtaskDefinition['status'],
                        'due_date' => $subtaskDefinition['due_date'],
                        'todo_id' => $todo->id,
                        'created_by' => $subtaskDefinition['created_by'],
                        'completion_rate' => $subtaskDefinition['completion_rate'],
                        'task_weight' => $subtaskDefinition['task_weight'],
                        'remarks' => $subtaskDefinition['remarks'],
                        'completed_at' => $subtaskDefinition['completed_at'],
                    ]
                );
            }
        }
    }

    private function wellnessTaskSet(int $userId): array
    {
        return [
            [
                'title' => 'SYSTEMS INVESTIGATION',
                'description' => 'Conduct initial systems investigation and analysis',
                'due_date' => '2025-09-21',
                'priority' => 'medium',
                'status' => 'completed',
                'completed_at' => '2025-09-21 00:00:00',
                'user_id' => $userId,
                'completion_rate' => '0.00',
                'task_weight' => '10.00',
                'remarks' => null,
                'subtasks' => [
                    ['title' => 'Data Gathering / Identification of Input and Output Requirements', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2025-09-21', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-09-21 00:00:00'],
                    ['title' => 'Interview Stakeholders', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2025-09-21', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-09-21 00:00:00'],
                ],
            ],
            [
                'title' => 'SYSTEMS ANALYSIS AND DESIGN',
                'description' => 'Perform detailed systems analysis and design',
                'due_date' => '2025-09-26',
                'priority' => 'medium',
                'status' => 'completed',
                'completed_at' => '2026-05-25 00:00:00',
                'user_id' => $userId,
                'completion_rate' => '0.00',
                'task_weight' => '10.00',
                'remarks' => null,
                'subtasks' => [
                    ['title' => 'Analysis of Input and Output Requirements', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2025-09-22', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-05-25 00:00:00'],
                    ['title' => 'Prepares existing process flow/proposed system process flow', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2025-09-22', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-05-25 00:00:00'],
                    ['title' => 'Creation of database', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2025-09-22', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-05-25 00:00:00'],
                    ['title' => 'Prepares File Structure and Data Dictionary', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2025-09-22', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-05-25 00:00:00'],
                    ['title' => 'Prepares Entity Relationship and Conceptual Data Model', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2025-09-22', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-05-25 00:00:00'],
                    ['title' => 'Prepares Concept of Operation', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2025-09-22', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-05-25 00:00:00'],
                ],
            ],
            [
                'title' => 'PROGRAM DEVELOPMENT',
                'description' => 'Develop the software programs and applications',
                'due_date' => '2026-03-31',
                'priority' => 'medium',
                'status' => 'completed',
                'completed_at' => '2026-03-25 00:00:00',
                'user_id' => $userId,
                'completion_rate' => '0.00',
                'task_weight' => '55.00',
                'remarks' => null,
                'subtasks' => [
                    ['title' => 'User Interface Design', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-25 00:00:00'],
                    ['title' => 'User Login', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-25 00:00:00'],
                    ['title' => 'Dashboard', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-25 00:00:00'],
                    ['title' => 'Data Entry', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-25 00:00:00'],
                    ['title' => 'Report Generation', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-25 00:00:00'],
                    ['title' => 'User Maintenance', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-25 00:00:00'],
                    ['title' => 'System Maintenance', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-25 00:00:00'],
                    ['title' => 'Integration', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-25 00:00:00'],
                ],
            ],
            [
                'title' => 'System Implementation',
                'description' => 'Implement the system in production environment',
                'due_date' => '2026-05-31',
                'priority' => 'medium',
                'status' => 'pending',
                'completed_at' => null,
                'user_id' => $userId,
                'completion_rate' => '0.00',
                'task_weight' => '5.00',
                'remarks' => null,
                'subtasks' => [
                    ['title' => 'Pre Implementation', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                    ['title' => 'System Presentation', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                    ['title' => 'System Testing/Simulation', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                    ['title' => 'System Modification', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                    ['title' => 'Implementation', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                    ['title' => 'User Acceptance Testing', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                    ['title' => 'User Training', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                    ['title' => 'User Acceptance', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                    ['title' => 'Post Implementation', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                    ['title' => 'System Monitoring and Evaluation', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                ],
            ],
            [
                'title' => 'System Documentation',
                'description' => 'Create comprehensive system documentation',
                'due_date' => '2026-05-07',
                'priority' => 'medium',
                'status' => 'completed',
                'completed_at' => '2026-05-06 00:00:00',
                'user_id' => $userId,
                'completion_rate' => '0.00',
                'task_weight' => '10.00',
                'remarks' => null,
                'subtasks' => [
                    ['title' => 'Documentation', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-07', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-05-06 00:00:00'],
                    ['title' => 'User Manual', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-07', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-05-06 00:00:00'],
                    ['title' => 'Project Fact Sheet', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-07', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-05-06 00:00:00'],
                ],
            ],
            [
                'title' => 'System Modification',
                'description' => null,
                'due_date' => '2026-05-07',
                'priority' => 'medium',
                'status' => 'completed',
                'completed_at' => '2026-05-07 00:00:00',
                'user_id' => $userId,
                'completion_rate' => '0.00',
                'task_weight' => '10.00',
                'remarks' => null,
                'subtasks' => [],
            ],
        ];
    }

    private function completedTaskSet(int $userId): array
    {
        return [
            [
                'title' => 'SYSTEMS INVESTIGATION',
                'description' => 'Conduct initial systems investigation and analysis',
                'due_date' => '2025-09-21',
                'priority' => 'medium',
                'status' => 'completed',
                'completed_at' => '2025-12-31 00:00:00',
                'user_id' => $userId,
                'completion_rate' => '0.00',
                'task_weight' => '10.00',
                'remarks' => null,
                'subtasks' => [
                    ['title' => 'Data Gathering / Identification of Input and Output Requirements', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2025-09-21', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                    ['title' => 'Interview Stakeholders', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2025-09-21', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                ],
            ],
            [
                'title' => 'SYSTEMS ANALYSIS AND DESIGN',
                'description' => 'Perform detailed systems analysis and design',
                'due_date' => '2025-09-26',
                'priority' => 'medium',
                'status' => 'completed',
                'completed_at' => '2025-12-31 00:00:00',
                'user_id' => $userId,
                'completion_rate' => '0.00',
                'task_weight' => '10.00',
                'remarks' => null,
                'subtasks' => [
                    ['title' => 'Analysis of Input and Output Requirements', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2025-09-22', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                    ['title' => 'Prepares existing process flow/proposed system process flow', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2025-09-22', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                    ['title' => 'Creation of database', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2025-09-22', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                    ['title' => 'Prepares File Structure and Data Dictionary', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2025-09-22', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                    ['title' => 'Prepares Entity Relationship and Conceptual Data Model', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2025-09-22', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                    ['title' => 'Prepares Concept of Operation', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2025-09-22', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                ],
            ],
            [
                'title' => 'PROGRAM DEVELOPMENT',
                'description' => 'Develop the software programs and applications',
                'due_date' => '2026-03-31',
                'priority' => 'medium',
                'status' => 'completed',
                'completed_at' => '2026-03-31 00:00:00',
                'user_id' => $userId,
                'completion_rate' => '0.00',
                'task_weight' => '55.00',
                'remarks' => null,
                'subtasks' => [
                    ['title' => 'User Interface Design', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-31 00:00:00'],
                    ['title' => 'User Login', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-31 00:00:00'],
                    ['title' => 'Dashboard', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-31 00:00:00'],
                    ['title' => 'Data Entry', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-31 00:00:00'],
                    ['title' => 'Report Generation', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-31 00:00:00'],
                    ['title' => 'User Maintenance', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-31 00:00:00'],
                    ['title' => 'System Maintenance', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-31 00:00:00'],
                    ['title' => 'Integration', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-31 00:00:00'],
                ],
            ],
            [
                'title' => 'System Implementation',
                'description' => 'Implement the system in production environment',
                'due_date' => '2026-05-31',
                'priority' => 'medium',
                'status' => 'completed',
                'completed_at' => '2026-03-31 00:00:00',
                'user_id' => $userId,
                'completion_rate' => '0.00',
                'task_weight' => '5.00',
                'remarks' => null,
                'subtasks' => [
                    ['title' => 'Pre Implementation', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-31 00:00:00'],
                    ['title' => 'System Presentation', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-31 00:00:00'],
                    ['title' => 'System Testing/Simulation', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-31 00:00:00'],
                    ['title' => 'System Modification', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-31 00:00:00'],
                    ['title' => 'Implementation', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-31 00:00:00'],
                    ['title' => 'User Acceptance Testing', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-31 00:00:00'],
                    ['title' => 'User Training', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-31 00:00:00'],
                    ['title' => 'User Acceptance', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-31 00:00:00'],
                    ['title' => 'Post Implementation', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-31 00:00:00'],
                    ['title' => 'System Monitoring and Evaluation', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-03-31 00:00:00'],
                ],
            ],
            [
                'title' => 'System Documentation',
                'description' => 'Create comprehensive system documentation',
                'due_date' => '2026-04-30',
                'priority' => 'medium',
                'status' => 'completed',
                'completed_at' => '2026-04-30 00:00:00',
                'user_id' => $userId,
                'completion_rate' => '0.00',
                'task_weight' => '10.00',
                'remarks' => null,
                'subtasks' => [
                    ['title' => 'Documentation', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-04-30', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-04-30 00:00:00'],
                    ['title' => 'User Manual', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-04-30', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-04-30 00:00:00'],
                    ['title' => 'Project Fact Sheet', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-04-30', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2026-04-30 00:00:00'],
                ],
            ],
            [
                'title' => 'System Modification',
                'description' => null,
                'due_date' => '2026-04-30',
                'priority' => 'medium',
                'status' => 'completed',
                'completed_at' => '2026-03-31 00:00:00',
                'user_id' => $userId,
                'completion_rate' => '0.00',
                'task_weight' => '10.00',
                'remarks' => null,
                'subtasks' => [],
            ],
        ];
    }

    private function idmisTaskSet(int $userId): array
    {
        return [
            [
                'title' => 'SYSTEMS INVESTIGATION',
                'description' => 'Conduct initial systems investigation and analysis',
                'due_date' => '2025-09-21',
                'priority' => 'medium',
                'status' => 'in_progress',
                'completed_at' => null,
                'user_id' => $userId,
                'completion_rate' => '0.00',
                'task_weight' => '10.00',
                'remarks' => null,
                'subtasks' => [
                    ['title' => 'Data Gathering / Identification of Input and Output Requirements', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2025-09-21', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                    ['title' => 'Interview Stakeholders', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2025-09-21', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                ],
            ],
            [
                'title' => 'SYSTEMS ANALYSIS AND DESIGN',
                'description' => 'Perform detailed systems analysis and design',
                'due_date' => '2025-09-26',
                'priority' => 'medium',
                'status' => 'completed',
                'completed_at' => '2025-12-31 00:00:00',
                'user_id' => $userId,
                'completion_rate' => '0.00',
                'task_weight' => '10.00',
                'remarks' => null,
                'subtasks' => [
                    ['title' => 'Analysis of Input and Output Requirements', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2025-09-22', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                    ['title' => 'Prepares existing process flow/proposed system process flow', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2025-09-22', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                    ['title' => 'Creation of database', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2025-09-22', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                    ['title' => 'Prepares File Structure and Data Dictionary', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2025-09-22', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                    ['title' => 'Prepares Entity Relationship and Conceptual Data Model', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2025-09-22', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                    ['title' => 'Prepares Concept of Operation', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2025-09-22', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                ],
            ],
            [
                'title' => 'PROGRAM DEVELOPMENT',
                'description' => 'Develop the software programs and applications',
                'due_date' => '2026-03-31',
                'priority' => 'medium',
                'status' => 'in_progress',
                'completed_at' => null,
                'user_id' => $userId,
                'completion_rate' => '0.00',
                'task_weight' => '55.00',
                'remarks' => null,
                'subtasks' => [
                    ['title' => 'User Interface Design', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                    ['title' => 'User Login', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                    ['title' => 'Dashboard', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                    ['title' => 'Data Entry', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                    ['title' => 'Report Generation', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                    ['title' => 'User Maintenance', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                    ['title' => 'System Maintenance', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                    ['title' => 'Integration', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-03-31', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                ],
            ],
            [
                'title' => 'System Implementation',
                'description' => 'Implement the system in production environment',
                'due_date' => '2026-05-31',
                'priority' => 'medium',
                'status' => 'completed',
                'completed_at' => '2025-12-31 00:00:00',
                'user_id' => $userId,
                'completion_rate' => '0.00',
                'task_weight' => '5.00',
                'remarks' => null,
                'subtasks' => [
                    ['title' => 'Pre Implementation', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                    ['title' => 'System Presentation', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                    ['title' => 'System Testing/Simulation', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                    ['title' => 'System Modification', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                    ['title' => 'Implementation', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                    ['title' => 'User Acceptance Testing', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                    ['title' => 'User Training', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                    ['title' => 'User Acceptance', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                    ['title' => 'Post Implementation', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                    ['title' => 'System Monitoring and Evaluation', 'description' => null, 'priority' => 'medium', 'status' => 'completed', 'due_date' => '2026-05-31', 'created_by' => $userId, 'completion_rate' => '100.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => '2025-12-31 00:00:00'],
                ],
            ],
            [
                'title' => 'System Documentation',
                'description' => 'Create comprehensive system documentation',
                'due_date' => '2026-06-30',
                'priority' => 'medium',
                'status' => 'in_progress',
                'completed_at' => null,
                'user_id' => $userId,
                'completion_rate' => '0.00',
                'task_weight' => '10.00',
                'remarks' => null,
                'subtasks' => [
                    ['title' => 'Documentation', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-06-30', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                    ['title' => 'User Manual', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-06-30', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                    ['title' => 'Project Fact Sheet', 'description' => null, 'priority' => 'medium', 'status' => 'pending', 'due_date' => '2026-06-30', 'created_by' => $userId, 'completion_rate' => '0.00', 'task_weight' => '10.00', 'remarks' => 'Auto-created from default project task', 'completed_at' => null],
                ],
            ],
            [
                'title' => 'System Modification',
                'description' => null,
                'due_date' => '2026-06-30',
                'priority' => 'medium',
                'status' => 'in_progress',
                'completed_at' => null,
                'user_id' => $userId,
                'completion_rate' => '0.00',
                'task_weight' => '10.00',
                'remarks' => null,
                'subtasks' => [],
            ],
        ];
    }
}
