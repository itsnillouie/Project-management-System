<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\Setting;
use App\Services\ProjectApprovalNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use DataTables;

class ProjectController extends Controller
{
    /**
     * Display a listing of projects for the authenticated user.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->canViewAllSystemProjects()) {
            $allProjects = Project::with(['todos', 'members.user', 'members.designations', 'projectStatus'])
                ->orderByPriority()
                ->get();
            $ownedProjects = collect();
            $memberProjects = $allProjects;
        } elseif ($user->canViewDivisionProjects()) {
            $effectiveDivisionId = $user->getEffectiveDivisionId();
            $allProjects = Project::with(['todos', 'members.user', 'members.designations', 'projectStatus', 'user'])
                ->whereHas('user', function ($query) use ($effectiveDivisionId) {
                    $query->where('division_id', $effectiveDivisionId);
                })
                ->orderByPriority()
                ->get();
            $ownedProjects = collect();
            $memberProjects = $allProjects;
        } elseif ($user->canViewSectionProjects()) {
            $effectiveSectionId = $user->getEffectiveSectionId();
            $allProjects = Project::with(['todos', 'members.user', 'members.designations', 'projectStatus', 'user'])
                ->whereHas('members', function ($query) use ($effectiveSectionId) {
                    $query->where('role', 'manager')
                        ->whereHas('user', function ($userQuery) use ($effectiveSectionId) {
                            $userQuery->where('section_id', $effectiveSectionId);
                        });
                })
                ->orderByPriority()
                ->get();
            $ownedProjects = collect();
            $memberProjects = $allProjects;
        } else {
            // Get projects where user is owner
            $ownedProjects = $user->projects()
                ->with(['todos', 'members.user', 'members.designations', 'projectStatus', 'user'])
                ->orderByPriority()
                ->get();

            // Get projects where user is a member (but not owner)
            $memberProjects = $user->memberProjectsList()
                ->filter(function($project) {
                    return $project && !$project->isOwner(Auth::id());
                });

            // Since memberProjects is a regular Collection, we need to load relationships individually
            $memberProjectsWithRelations = collect();
            foreach ($memberProjects as $project) {
                $projectWithRelations = $project->load(['todos', 'members.user', 'members.designations', 'projectStatus']);
                $memberProjectsWithRelations->push($projectWithRelations);
            }

            // Combine and sort all projects
            $allProjects = $ownedProjects
                ->concat($memberProjectsWithRelations)
                ->filter(function ($project) use ($user) {
                    return $project && $project->canView($user);
                })
                ->sort(function ($a, $b) {
                    $priorityDiff = $this->priorityRank($a->priority) <=> $this->priorityRank($b->priority);
                    if ($priorityDiff !== 0) {
                        return $priorityDiff;
                    }

                    return strcmp(strtolower($a->name), strtolower($b->name));
                })
                ->values();
        }
        
        if ($allProjects->count() === 0) {
            // If no projects exist, create a default project
            $defaultProject = Project::create([
                'name' => 'Personal Tasks',
                'description' => 'Default project for personal tasks',
                'start_date' => now()->toDateString(),
                'target_date' => now()->addYear()->toDateString(),
                'project_owner' => Auth::user()->name,
                'remarks' => 'Default project created automatically',
                'user_id' => Auth::id(),
                'approval_status' => 'approved',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'color' => '#3B82F6',
                'is_active' => true,
            ]);
            
            // Create the manager membership
            ProjectMember::create([
                'project_id' => $defaultProject->id,
                'user_id' => Auth::id(),
                'role' => 'manager',
                'joined_at' => now(),
            ]);
            
            return redirect()->route('todos.index', ['project' => $defaultProject->id]);
        }
        
        return view('projects.index', compact('allProjects', 'ownedProjects', 'memberProjects'));
    }

    /**
     * Get projects data for DataTable.
     */
    public function data()
    {
        $user = Auth::user();

        if ($user->canViewAllSystemProjects()) {
            $allProjects = Project::with(['todos', 'members.user', 'members.designations', 'projectStatus'])
                ->orderByPriority()
                ->get();
        } elseif ($user->canViewDivisionProjects()) {
            $effectiveDivisionId = $user->getEffectiveDivisionId();
            $allProjects = Project::with(['todos', 'members.user', 'members.designations', 'projectStatus', 'user'])
                ->whereHas('user', function ($query) use ($effectiveDivisionId) {
                    $query->where('division_id', $effectiveDivisionId);
                })
                ->orderByPriority()
                ->get();
        } elseif ($user->canViewSectionProjects()) {
            $effectiveSectionId = $user->getEffectiveSectionId();
            $allProjects = Project::with(['todos', 'members.user', 'members.designations', 'projectStatus', 'user'])
                ->whereHas('members', function ($query) use ($effectiveSectionId) {
                    $query->where('role', 'manager')
                        ->whereHas('user', function ($userQuery) use ($effectiveSectionId) {
                            $userQuery->where('section_id', $effectiveSectionId);
                        });
                })
                ->orderByPriority()
                ->get();
        } else {
            // Get projects where user is owner
            $ownedProjects = $user->projects()->with(['todos', 'members.user', 'members.designations', 'projectStatus', 'user'])->orderByPriority()->get();

            // Get projects where user is a member (but not owner)
            $memberProjects = $user->memberProjectsList()
                ->filter(function($project) {
                    return $project && !$project->isOwner(Auth::id());
                });

            // Since memberProjects is a regular Collection, we need to load relationships individually
            // or convert it to a proper Eloquent collection
            $memberProjectsWithRelations = collect();
            foreach ($memberProjects as $project) {
                $projectWithRelations = $project->load(['todos', 'members.user', 'members.designations', 'projectStatus']);
                $memberProjectsWithRelations->push($projectWithRelations);
            }

            // Combine and sort all projects
            $allProjects = $ownedProjects
                ->concat($memberProjectsWithRelations)
                ->filter(function ($project) use ($user) {
                    return $project && $project->canView($user);
                })
                ->sort(function ($a, $b) {
                    $priorityDiff = $this->priorityRank($a->priority) <=> $this->priorityRank($b->priority);
                    if ($priorityDiff !== 0) {
                        return $priorityDiff;
                    }

                    return strcmp(strtolower($a->name), strtolower($b->name));
                })
                ->values();
        }
        
        // Filter out "Personal Tasks" project for DataTable (but keep it in tiles view)
        $filteredProjects = $allProjects->filter(function($project) {
            return $project->name !== 'Personal Tasks';
        });
        
        return DataTables::of($filteredProjects)
            ->addColumn('todos_count', function ($project) {
                return $project->todos->count();
            })
            ->addColumn('members_count', function ($project) {
                return $project->members->count();
            })
            ->addColumn('completion_rate', function ($project) {
                $todos = $project->todos;
                if ($todos->count() === 0) {
                    return '<span class="text-gray-500">No todos</span>';
                }
                
                // Use the same weighted calculation as in the todos view
                $completionRate = $todos->sum(function($todo) { 
                    return ($todo->effective_completion_rate ?? 0) * ($todo->task_weight ?? 10) / 100; 
                });
                $completionRate = round($completionRate, 2);
                
                // Color coding based on completion rate
                if ($completionRate >= 80) {
                    $colorClass = 'text-green-600 font-medium';
                } elseif ($completionRate >= 50) {
                    $colorClass = 'text-yellow-600 font-medium';
                } else {
                    $colorClass = 'text-red-600 font-medium';
                }
                
                return '<span class="' . $colorClass . '">' . $completionRate . '%</span>';
            })
            ->addColumn('is_owner', function ($project) use ($user) {
                return $project->isOwner($user->id);
            })
            ->addColumn('start_date', function ($project) {
                return $project->start_date ? $project->start_date->format('M d, Y') : 'Not set';
            })
            ->addColumn('target_date', function ($project) {
                if (!$project->target_date) {
                    return 'Not set';
                }
                
                $formattedDate = $project->target_date->format('M d, Y');
                
                // Check if target date is overdue
                if ($project->target_date->isPast()) {
                    return $formattedDate . ' <span class="text-red-600 font-medium">(Overdue)</span>';
                }
                
                return $formattedDate;
            })
            ->addColumn('project_owner', function ($project) {
                return $project->project_owner ?: 'Not set';
            })
            ->addColumn('description', function ($project) {
                $description = $project->description ?: 'No description';
                if (strlen($description) > 100) {
                    return substr($description, 0, 100) . '...';
                }
                return $description;
            })
            ->rawColumns(['todos_count', 'members_count', 'completion_rate', 'is_owner', 'start_date', 'target_date', 'project_owner', 'description'])
            ->make(true);
    }

    /**
     * Show the form for creating a new project.
     */
    public function create()
    {
        $divisions = \App\Models\Division::where('is_active', true)->orderBy('name')->get();
        $users = $this->assignableUsersForCurrentUser();
        $designations = \App\Models\ProjectDesignation::where('is_active', true)->orderBy('name')->get();
        $defaultTasks = \App\Models\DefaultTask::where('is_active', true)->orderBy('order')->with('subtasks')->get();
        
        return view('projects.create', compact('divisions', 'users', 'designations', 'defaultTasks'));
    }

    /**
     * Store a newly created project in storage.
     */
    public function store(Request $request)
    {
        $notificationService = app(ProjectApprovalNotificationService::class);

        $assignableUserIds = $this->assignableUsersForCurrentUser()
            ->pluck('id')
            ->values()
            ->all();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'target_date' => 'required|date|after:start_date',
            'project_owner' => 'required|string|max:255',
            'priority' => 'required|in:low,medium,high',
            'assigned_to' => 'nullable|array',
            'assigned_to.*' => 'exists:users,id',
            'remarks' => 'nullable|string',
            'project_type_id' => 'required|exists:project_types,id',
            'project_category_id' => 'required|exists:project_categories,id',
            'project_status_id' => 'required|exists:project_statuses,id',
            'color' => ['required', 'string', 'size:7', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'dev_tools' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();

        $validated['user_id'] = $user->id;

        // Handle multiple assigned users - store the first one in the assigned_to field
        // and add all selected users as project members
        $assignedUsers = [];
        if (isset($validated['assigned_to']) && is_array($validated['assigned_to']) && !empty($validated['assigned_to'])) {
            $assignedUsers = $validated['assigned_to']; // Keep all users for member creation
            $validated['assigned_to'] = $assignedUsers[0]; // Store first user in assigned_to field
        } else {
            $validated['assigned_to'] = null;
        }

        // Remove approval process - all projects are approved immediately
        $validated['approval_status'] = 'approved';
        $validated['reviewed_by'] = $user->id;
        $validated['reviewed_at'] = now();
        $successMessage = 'Project created successfully!';

        $project = Project::create($validated);

        // Create the manager membership
        ProjectMember::create([
            'project_id' => $project->id,
            'user_id' => Auth::id(),
            'role' => 'manager',
            'joined_at' => now(),
        ]);

        $newlyAssignedMemberIds = [];

        // Add assigned users as project members
        if (!empty($assignedUsers)) {
            foreach ($assignedUsers as $userId) {
                // Only add if not already a member (avoid duplicates)
                if (!ProjectMember::where('project_id', $project->id)->where('user_id', $userId)->exists()) {
                    ProjectMember::create([
                        'project_id' => $project->id,
                        'user_id' => $userId,
                        'role' => 'member',
                        'joined_at' => now(),
                    ]);
                    $newlyAssignedMemberIds[] = (int) $userId;
                }
            }
        }

        // Add selected members if provided
        if ($request->has('members') && is_array($request->members)) {
            foreach ($request->members as $memberData) {
                if (isset($memberData['user_id'])) {
                    $projectMember = ProjectMember::create([
                        'project_id' => $project->id,
                        'user_id' => $memberData['user_id'],
                        'role' => $memberData['role'] ?? 'member',
                        'joined_at' => now(),
                    ]);

                    $designationIds = $memberData['designation_ids'] ?? [];
                    if (empty($designationIds) && isset($memberData['designation_id'])) {
                        $designationIds = [$memberData['designation_id']];
                    }
                    $projectMember->designations()->sync(array_values(array_filter((array) $designationIds)));

                    $newlyAssignedMemberIds[] = (int) $memberData['user_id'];
                }
            }
        }

        $notificationService->notifyProjectCreated($project, $user);
        $notificationService->notifyProjectAssignments($project, $user, $newlyAssignedMemberIds);

        // Check if auto-create is globally enabled or if the form checkbox is checked
        $globalAutoCreateEnabled = Setting::get('auto_create_default_tasks', false);
        $formAutoCreateChecked = $request->has('auto_create_tasks') && $request->auto_create_tasks;
        
        // Create default project TODOs if globally enabled OR if form checkbox is checked
        if ($globalAutoCreateEnabled || $formAutoCreateChecked) {
            $this->createDefaultProjectTasks($project);
        }

        return redirect()->route('todos.index', ['project' => $project->id])->with('success', $successMessage);
    }

    /**
     * Show the form for editing the specified project.
     */
    public function edit(Project $project)
    {
        // Ensure the user owns this project
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        $divisions = \App\Models\Division::where('is_active', true)->orderBy('name')->get();
        return view('projects.edit', compact('project', 'divisions'));
    }

    /**
     * Update the specified project in storage.
     */
    public function update(Request $request, Project $project)
    {
        // Ensure the user owns this project
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        $assignableUserIds = $this->assignableUsersForCurrentUser()
            ->pluck('id')
            ->values()
            ->all();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'target_date' => 'required|date|after:start_date',
            'project_owner' => 'required|string|max:255',
            'remarks' => 'nullable|string',
            'project_type_id' => 'required|exists:project_types,id',
            'project_category_id' => 'required|exists:project_categories,id',
            'project_status_id' => 'required|exists:project_statuses,id',
            'color' => ['required', 'string', 'size:7', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'dev_tools' => 'nullable|string|max:255',
        ]);

        $validated['approval_status'] = 'approved';
        $validated['reviewed_by'] = Auth::id();
        $validated['reviewed_at'] = now();
        $validated['rejection_reason'] = null;

        if (isset($validated['assigned_to']) && is_array($validated['assigned_to'])) {
            $validated['assigned_to'] = count($validated['assigned_to']) > 0
                ? $validated['assigned_to'][0]
                : null;
        }

        $project->update($validated);

        return redirect()->route('projects.index')->with('success', 'Project updated successfully!');
    }

    /**
     * Remove the specified project from storage.
     */
    public function destroy(Project $project)
    {
        // Ensure the user owns this project
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted successfully!');
    }


    /**
     * Get project activities for dropdown.
     */
    public function getProjectActivities()
    {
        $activities = \App\Models\ProjectActivity::all();
        
        return response()->json($activities);
    }

    /**
     * Create default project TODOs for every new project.
     */
    private function createDefaultProjectTasks(Project $project)
    {
        // Get default tasks from database
        $defaultTasks = \App\Models\DefaultTask::where('is_active', true)
            ->orderBy('order')
            ->with('subtasks')
            ->get();

        // If no default tasks exist in database, use the hardcoded ones
        if ($defaultTasks->isEmpty()) {
            $this->createDefaultProjectTasksFromLegacy($project);
            return;
        }

        // Calculate task weight for each task (distributed evenly)
        $totalTasks = $defaultTasks->count();
        $taskWeight = round(100 / $totalTasks, 2);

        // Create tasks and subtasks from database
        foreach ($defaultTasks as $defaultTask) {
            // Create the TODO
            $todo = \App\Models\Todo::create([
                'title' => $defaultTask->title,
                'description' => $defaultTask->description,
                'priority' => 'medium',
                'status' => 'pending',
                'start_date' => $project->start_date,
                'due_date' => $project->target_date,
                'user_id' => Auth::id(),
                'project_id' => $project->id,
                'completion_rate' => 0.00,
                'task_weight' => $taskWeight,
                'remarks' => 'Auto-created default project task',
            ]);

            // Create subtasks for this TODO
            foreach ($defaultTask->subtasks as $defaultSubtask) {
                \App\Models\Subtask::create([
                    'title' => $defaultSubtask->title,
                    'description' => $defaultSubtask->description,
                    'priority' => 'medium',
                    'status' => 'pending',
                    'due_date' => $project->target_date,
                    'todo_id' => $todo->id,
                    'completion_rate' => 0.00,
                    'task_weight' => 10.00,
                    'remarks' => 'Auto-created from default project task',
                    'created_by' => Auth::id(),
                ]);
            }
        }
    }

    private function createDefaultProjectTasksFromLegacy(Project $project)
    {
        // Define the default TODOs with specific subtasks (Legacy - used if no default tasks in DB)
        $defaultTodos = [
            'SYSTEMS INVESTIGATION' => [
                'description' => 'Conduct initial systems investigation and analysis',
                'subtasks' => [
                    'Data Gathering / Identification of Input and Output Requirements',
                    'Interview Stakeholders'
                ]
            ],
            'SYSTEMS ANALYSIS AND DESIGN' => [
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
            'PROGRAM DEVELOPMENT' => [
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
            'System Implementation' => [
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
            'System Documentation' => [
                'description' => 'Create comprehensive system documentation',
                'subtasks' => [
                    'Documentation',
                    'User Manual',
                    'Project Fact Sheet'
                ]
            ]
        ];

        // Calculate task weight for each TODO (distributed evenly)
        $totalTodos = count($defaultTodos);
        $taskWeight = round(100 / $totalTodos, 2);

        // Create TODOs and subtasks
        foreach ($defaultTodos as $todoTitle => $todoData) {
            // Create the TODO
            $todo = \App\Models\Todo::create([
                'title' => $todoTitle,
                'description' => $todoData['description'],
                'priority' => 'medium',
                'status' => 'pending',
                'start_date' => $project->start_date,
                'due_date' => $project->target_date,
                'user_id' => Auth::id(),
                'project_id' => $project->id,
                'completion_rate' => 0.00,
                'task_weight' => $taskWeight,
                'remarks' => 'Auto-created default project task',
            ]);

            // Create subtasks for this TODO
            if (!empty($todoData['subtasks'])) {
                foreach ($todoData['subtasks'] as $subtaskTitle) {
                    \App\Models\Subtask::create([
                        'title' => $subtaskTitle,
                        'description' => '',
                        'priority' => 'medium',
                        'status' => 'pending',
                        'due_date' => $project->target_date,
                        'todo_id' => $todo->id,
                        'completion_rate' => 0.00,
                        'task_weight' => 10.00,
                        'remarks' => 'Auto-created from default project task',
                        'created_by' => Auth::id(),
                    ]);
                }
            }
        }
    }

    private function priorityRank(?string $priority): int
    {
        return match ($priority) {
            'high' => 1,
            'medium' => 2,
            'low' => 3,
            default => 4,
        };
    }

    /**
     * Active assignable users lower than Division Chief hierarchy level.
     */
    private function assignableUsersForCurrentUser()
    {
        $currentUser = Auth::user();
        $divisionChiefLevel = $this->divisionChiefHierarchyLevel();

        return \App\Models\User::with('title')
            ->where('is_active', true)
            ->whereHas('title', function ($query) use ($divisionChiefLevel) {
                $query->where('hierarchy_level', '>', $divisionChiefLevel);
            })
            ->orderBy('name')
            ->get()
            ->filter(function ($candidate) use ($currentUser) {
                return $currentUser->canAssignTo($candidate);
            })
            ->values();
    }

    private function divisionChiefHierarchyLevel(): int
    {
        return (int) (\App\Models\Title::where('name', 'Division Chief')->value('hierarchy_level') ?? 2);
    }

}
