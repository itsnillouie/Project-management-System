<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Project;
use App\Models\Todo;
use App\Models\Subtask;
use App\Models\ProjectType;
use App\Models\ProjectCategory;
use App\Models\ProjectStatus;

class DefaultProjectTasksTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create required data for testing
        ProjectType::create(['name' => 'Test Type', 'is_active' => true]);
        ProjectCategory::create(['name' => 'Test Category', 'is_active' => true]);
        ProjectStatus::create(['name' => 'On Going', 'color' => '#696cff', 'is_active' => true]);
        
        // Create a title that allows CRUD operations (not Command Group or Division Chief)
        $title = \App\Models\Title::create([
            'name' => 'Team Leader',
            'hierarchy_level' => 4,
            'is_active' => true
        ]);
        
        // Create a division
        $division = \App\Models\Division::create([
            'name' => 'Test Division',
            'is_active' => true
        ]);
        
        // Create a section
        $section = \App\Models\Section::create([
            'name' => 'Test Section',
            'division_id' => $division->id,
            'is_active' => true
        ]);
    }

    /**
     * Test that a project is created with default TODOs.
     *
     * @return void
     */
    public function test_project_is_created_with_default_todos()
    {
        $user = User::factory()->create();
        // Give the user permission to perform CRUD operations
        $user->title_id = 1; // Team Leader title
        $user->division_id = 1;
        $user->section_id = 1;
        $user->save();

        $response = $this->actingAs($user)->post(route('projects.store'), [
            'name' => 'Test Project',
            'description' => 'Test project description',
            'start_date' => now()->toDateString(),
            'target_date' => now()->addMonth()->toDateString(),
            'project_owner' => 'Test Division',
            'project_type_id' => 1,
            'project_category_id' => 1,
            'project_status_id' => 1,
            'priority' => 'medium', // Required priority field
            'color' => '#696cff',
            'auto_create_tasks' => '1', // Enable auto-create tasks toggle
        ]);

        // Check that the project was created
        $this->assertDatabaseHas('projects', [
            'name' => 'Test Project',
            'user_id' => $user->id,
        ]);

        // Get the created project
        $project = Project::where('name', 'Test Project')->first();

        // Check that default TODOs were created
        $this->assertDatabaseHas('todos', [
            'project_id' => $project->id,
            'title' => 'SYSTEMS INVESTIGATION',
        ]);

        $this->assertDatabaseHas('todos', [
            'project_id' => $project->id,
            'title' => 'SYSTEMS ANALYSIS AND DESIGN',
        ]);

        $this->assertDatabaseHas('todos', [
            'project_id' => $project->id,
            'title' => 'PROGRAM DEVELOPMENT',
        ]);

        $this->assertDatabaseHas('todos', [
            'project_id' => $project->id,
            'title' => 'System Implementation',
        ]);

        $this->assertDatabaseHas('todos', [
            'project_id' => $project->id,
            'title' => 'System Documentation',
        ]);

        // Check that specific subtasks were created for SYSTEMS INVESTIGATION
        $this->assertDatabaseHas('subtasks', [
            'title' => 'Data Gathering / Identification of Input and Output Requirements',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'Interview Stakeholders',
        ]);

        // Check that specific subtasks were created for SYSTEMS ANALYSIS AND DESIGN
        $this->assertDatabaseHas('subtasks', [
            'title' => 'Analysis of Input and Output Requirements',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'Prepares existing process flow/proposed system process flow',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'Creation of database',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'Prepares File Structure and Data Dictionary',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'Prepares Entity Relationship and Conceptual Data Model',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'Prepares Concept of Operation',
        ]);

        // Check that specific subtasks were created for PROGRAM DEVELOPMENT
        $this->assertDatabaseHas('subtasks', [
            'title' => 'User Interface Design',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'User Login',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'Dashboard',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'Data Entry',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'Report Generation',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'User Maintenance',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'System Maintenance',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'Integration',
        ]);

        // Check that specific subtasks were created for System Implementation
        $this->assertDatabaseHas('subtasks', [
            'title' => 'Pre Implementation',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'System Presentation',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'System Testing/Simulation',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'System Modification',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'Implementation',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'User Acceptance Testing',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'User Training',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'User Acceptance',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'Post Implementation',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'System Monitoring and Evaluation',
        ]);

        // Check that specific subtasks were created for System Documentation
        $this->assertDatabaseHas('subtasks', [
            'title' => 'Documentation',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'User Manual',
        ]);
        $this->assertDatabaseHas('subtasks', [
            'title' => 'Project Fact Sheet',
        ]);

        // Verify the number of TODOs and subtasks
        $this->assertCount(5, $project->todos);
        $this->assertCount(29, Subtask::whereIn('todo_id', $project->todos->pluck('id'))->get()); // 2+6+8+10+3 = 29 subtasks total
    }

    /**
     * Test that a project is created without default TODOs when toggle is disabled.
     *
     * @return void
     */
    public function test_project_is_created_without_default_todos_when_toggle_disabled()
    {
        // Get or create required data (handles case where data might already exist)
        $projectType = ProjectType::firstOrCreate(['name' => 'Test Type'], ['is_active' => true]);
        $projectCategory = ProjectCategory::firstOrCreate(['name' => 'Test Category'], ['is_active' => true]);
        $projectStatus = ProjectStatus::firstOrCreate(['name' => 'On Going'], ['color' => '#696cff', 'is_active' => true]);
        
        $title = \App\Models\Title::firstOrCreate(['name' => 'Team Leader'], ['hierarchy_level' => 4, 'is_active' => true]);
        
        $division = \App\Models\Division::firstOrCreate(['name' => 'Test Division'], ['is_active' => true]);
        
        $section = \App\Models\Section::firstOrCreate(
            ['name' => 'Test Section', 'division_id' => $division->id],
            ['is_active' => true]
        );

        $user = User::factory()->create();
        // Give the user permission to perform CRUD operations
        $user->title_id = $title->id;
        $user->division_id = $division->id;
        $user->section_id = $section->id;
        $user->save();

        $response = $this->actingAs($user)->post(route('projects.store'), [
            'name' => 'Test Project No Tasks',
            'description' => 'Test project without auto-created tasks',
            'start_date' => now()->toDateString(),
            'target_date' => now()->addMonth()->toDateString(),
            'project_owner' => 'Test Division',
            'project_type_id' => $projectType->id,
            'project_category_id' => $projectCategory->id,
            'project_status_id' => $projectStatus->id,
            'priority' => 'medium',
            'color' => '#696cff',
            'auto_create_tasks' => '0', // Disable auto-create tasks toggle
        ]);

        // Check that the project was created
        $this->assertDatabaseHas('projects', [
            'name' => 'Test Project No Tasks',
            'user_id' => $user->id,
        ]);

        // Get the created project
        $project = Project::where('name', 'Test Project No Tasks')->first();

        // Check that no default TODOs were created
        $this->assertCount(0, $project->todos);
    }
}
