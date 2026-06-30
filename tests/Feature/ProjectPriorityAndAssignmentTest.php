<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Project;
use App\Models\ProjectType;
use App\Models\ProjectCategory;
use App\Models\ProjectStatus;

class ProjectPriorityAndAssignmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create required data for testing
        ProjectType::create(['name' => 'Test Type', 'is_active' => true]);
        ProjectCategory::create(['name' => 'Test Category', 'is_active' => true]);
        ProjectStatus::create(['name' => 'On Going', 'color' => '#696cff', 'is_active' => true]);
        
        // Create titles that allow CRUD operations
        $teamLeaderTitle = \App\Models\Title::create([
            'name' => 'Team Leader',
            'hierarchy_level' => 4,
            'is_active' => true
        ]);
        
        $sectionChiefTitle = \App\Models\Title::create([
            'name' => 'Section Chief',
            'hierarchy_level' => 3,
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
     * Test that a project is created with priority and assigned_to fields.
     *
     * @return void
     */
    public function test_project_is_created_with_priority_and_assignment()
    {
        $user = User::factory()->create();
        $assignedUser = User::factory()->create();
        
        // Give the user permission to perform CRUD operations
        $user->is_active = true;
        $user->save();
        
        // Give the assigned user permission to perform CRUD operations
        $assignedUser->is_active = true;
        $assignedUser->save();

        $response = $this->actingAs($user)->post(route('projects.store'), [
            'name' => 'Test Project with Priority',
            'description' => 'Test project with priority and assignment',
            'start_date' => now()->toDateString(),
            'target_date' => now()->addMonth()->toDateString(),
            'project_owner' => 'Test Division',
            'priority' => 'high',
            'assigned_to' => [$assignedUser->id],
            'project_type_id' => 1,
            'project_category_id' => 1,
            'project_status_id' => 1,
            'color' => '#696cff',
        ]);

        // Check that the project was created
        $this->assertDatabaseHas('projects', [
            'name' => 'Test Project with Priority',
            'user_id' => $user->id,
            'priority' => 'high',
            'assigned_to' => $assignedUser->id,
        ]);

        // Get the created project
        $project = Project::where('name', 'Test Project with Priority')->first();

        // Verify the project has the correct priority and assignment
        $this->assertEquals('high', $project->priority);
        $this->assertEquals($assignedUser->id, $project->assigned_to);
        $this->assertEquals($user->id, $project->user_id);
    }


    /**
     * Test that validation fails for invalid priority.
     *
     * @return void
     */
    public function test_validation_fails_for_invalid_priority()
    {
        $user = User::factory()->create();
        
        // Give the user permission to perform CRUD operations
        $user->is_active = true;
        $user->save();

        $response = $this->actingAs($user)->post(route('projects.store'), [
            'name' => 'Test Project',
            'description' => 'Test project',
            'start_date' => now()->toDateString(),
            'target_date' => now()->addMonth()->toDateString(),
            'project_owner' => 'Test Division',
            'priority' => 'invalid_priority',
            'project_type_id' => 1,
            'project_category_id' => 1,
            'project_status_id' => 1,
            'color' => '#696cff',
        ]);

        // Check that validation fails
        $response->assertSessionHasErrors(['priority']);
        
        // Check that the project was not created
        $this->assertDatabaseMissing('projects', [
            'name' => 'Test Project',
        ]);
    }

    /**
     * Test that validation fails for invalid assigned_to user.
     *
     * @return void
     */
    public function test_validation_fails_for_invalid_assigned_to()
    {
        $user = User::factory()->create();
        
        // Give the user permission to perform CRUD operations
        $user->is_active = true;
        $user->save();

        $response = $this->actingAs($user)->post(route('projects.store'), [
            'name' => 'Test Project',
            'description' => 'Test project',
            'start_date' => now()->toDateString(),
            'target_date' => now()->addMonth()->toDateString(),
            'project_owner' => 'Test Division',
            'priority' => 'medium',
            'assigned_to' => 99999, // Non-existent user
            'project_type_id' => 1,
            'project_category_id' => 1,
            'project_status_id' => 1,
            'color' => '#696cff',
        ]);

        // Check that validation fails
        $response->assertSessionHasErrors(['assigned_to']);
        
        // Check that the project was not created
        $this->assertDatabaseMissing('projects', [
            'name' => 'Test Project',
        ]);
    }
}