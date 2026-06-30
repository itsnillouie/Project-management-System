<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Todo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GanttChartController extends Controller
{
    /**
     * Display the Gantt chart.
     */
    public function index()
    {
        return view('gantt-chart.gantt-chart');
    }

    /**
     * Display the Gantt chart for a specific project.
     */
    public function show(Project $project)
    {
        $user = Auth::user();

        if (!$project->canView($user)) {
            abort(403, 'Unauthorized');
        }

        return view('gantt-chart.gantt-chart', ['projectId' => $project->id]);
    }

    /**
     * Get list of all projects for the user.
     */
    public function getProjects(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        if ($user->canViewAllSystemProjects()) {
            $allProjects = Project::select('id', 'name', 'start_date', 'target_date')
                ->orderBy('name')
                ->get();
        } elseif ($user->canViewDivisionProjects()) {
            $effectiveDivisionId = $user->getEffectiveDivisionId();
            $allProjects = Project::select('projects.id', 'projects.name', 'projects.start_date', 'projects.target_date')
                ->whereHas('user', function ($query) use ($effectiveDivisionId) {
                    $query->where('division_id', $effectiveDivisionId);
                })
                ->orderBy('name')
                ->get();
        } elseif ($user->canViewSectionProjects()) {
            $effectiveSectionId = $user->getEffectiveSectionId();
            $allProjects = Project::select('projects.id', 'projects.name', 'projects.start_date', 'projects.target_date')
                ->whereHas('members', function ($query) use ($effectiveSectionId) {
                    $query->where('role', 'manager')
                        ->whereHas('user', function ($userQuery) use ($effectiveSectionId) {
                            $userQuery->where('section_id', $effectiveSectionId);
                        });
                })
                ->orderBy('name')
                ->get();
        } else {
            $ownedProjects = $user->projects()
                ->select('id', 'name', 'start_date', 'target_date')
                ->get();

            $memberProjects = $user->memberProjectsList()
                ->filter(function ($project) use ($user) {
                    return $project && !$project->isOwner($user->id);
                })
                ->map(function ($project) {
                    return $project->only('id', 'name', 'start_date', 'target_date');
                })
                ->values();

            $allProjects = $ownedProjects->concat($memberProjects);
        }

        return response()->json([
            'projects' => $allProjects,
            'count' => $allProjects->count(),
        ]);
    }

    public function getData(Request $request, ?Project $project = null)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $projectId = $request->query('projectId') ?? $request->route('project');

        if ($projectId && !$project) {
            $project = Project::findOrFail($projectId);
        }

        if ($project) {
            if (!$project->canView($user)) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            $allProjects = collect([
                $project->load(['todos.subtasks', 'todos.assignedUsers', 'todos.user', 'projectStatus']),
            ]);
        } else {
            if ($user->canViewAllSystemProjects()) {
                $allProjects = Project::with(['todos.subtasks', 'todos.assignedUsers', 'todos.user', 'projectStatus'])->get();
            } elseif ($user->canViewDivisionProjects()) {
                $effectiveDivisionId = $user->getEffectiveDivisionId();
                $allProjects = Project::with(['todos.subtasks', 'todos.assignedUsers', 'todos.user', 'projectStatus'])
                    ->whereHas('user', function ($query) use ($effectiveDivisionId) {
                        $query->where('division_id', $effectiveDivisionId);
                    })
                    ->get();
            } elseif ($user->canViewSectionProjects()) {
                $effectiveSectionId = $user->getEffectiveSectionId();
                $allProjects = Project::with(['todos.subtasks', 'todos.assignedUsers', 'todos.user', 'projectStatus'])
                    ->whereHas('members', function ($query) use ($effectiveSectionId) {
                        $query->where('role', 'manager')
                            ->whereHas('user', function ($userQuery) use ($effectiveSectionId) {
                                $userQuery->where('section_id', $effectiveSectionId);
                            });
                    })
                    ->get();
            } else {
                $ownedProjects = $user->projects()->with(['todos.subtasks', 'todos.assignedUsers', 'todos.user', 'projectStatus'])->get();

                $memberProjects = $user->memberProjectsList()
                    ->filter(function ($queryProject) use ($user) {
                        return $queryProject && !$queryProject->isOwner($user->id);
                    })
                    ->values();

                $memberProjectsWithRelations = collect();
                foreach ($memberProjects as $queryProject) {
                    $queryProjectWithRelations = $queryProject->load(['todos.subtasks', 'todos.assignedUsers', 'todos.user', 'projectStatus']);
                    $memberProjectsWithRelations->push($queryProjectWithRelations);
                }

                $allProjects = $ownedProjects->concat($memberProjectsWithRelations);
            }
        }

        $todos = collect();
        foreach ($allProjects as $queryProject) {
            if ($user->canViewAllSystemProjects() || $user->canViewDivisionProjects() || $user->canViewSectionProjects() || $queryProject->isOwner($user->id)) {
                $projectTodos = $queryProject->todos()->with(['subtasks', 'assignedUsers', 'user'])->get();
            } else {
                $userMembership = $queryProject->members()->where('user_id', $user->id)->first();
                $userRole = $userMembership ? $userMembership->role : null;

                if ($userRole === 'admin') {
                    $projectTodos = $queryProject->todos()->with(['subtasks', 'assignedUsers', 'user'])->get();
                } else {
                    $projectTodos = $queryProject->todos()
                        ->with(['subtasks', 'assignedUsers', 'user'])
                        ->where(function ($query) use ($user) {
                            $query->where('user_id', $user->id)
                                ->orWhereHas('assignedUsers', function ($subQuery) use ($user) {
                                    $subQuery->where('user_id', $user->id);
                                });
                        })
                        ->get();
                }
            }

            $todos = $todos->concat($projectTodos);
        }

        $ganttData = $this->convertToGanttFormat($allProjects, $todos);

        return response()->json($ganttData);
    }
    /**
     * Get Gantt chart data for all projects (public endpoint).
     */
    public function getAllData(Request $request)
    {
        return $this->getData($request);
    }

    /**
     * Convert projects and todos to Gantt chart format for Frappe Gantt.
     */
    private function convertToGanttFormat($projects, $todos)
        {
            $tasks = [];
            
            // Add projects as parent tasks and todos as child tasks
            foreach ($projects as $project) {
                // Ensure dates are Carbon instances
                $projectStart = $project->start_date 
                    ? Carbon::parse($project->start_date)->format('Y-m-d') 
                    : Carbon::now()->format('Y-m-d');
                $projectEnd = $project->target_date 
                    ? Carbon::parse($project->target_date)->format('Y-m-d') 
                    : Carbon::now()->addMonths(3)->format('Y-m-d');
                
                // Add project task
                $tasks[] = [
                    'id' => 'project-' . $project->id,
                    'name' => $project->name,
                    'start' => $projectStart,
                    'end' => $projectEnd,
                    'progress' => $this->calculateProjectProgress($project),
                    'custom_class' => 'project-bar'
                ];
                
                // Add todos as subtasks
                $projectTodos = $todos->where('project_id', $project->id);
                foreach ($projectTodos as $todo) {
                        // Create proper start and end dates for todos
                    // Use todo.start_date when available, otherwise fall back to created_at or the project start
                    $startDate = $todo->start_date 
                        ? Carbon::parse($todo->start_date)->format('Y-m-d') 
                        : ($todo->created_at ? Carbon::parse($todo->created_at)->format('Y-m-d') : $projectStart);
                    $endDate = $todo->due_date 
                        ? Carbon::parse($todo->due_date)->format('Y-m-d') 
                        : $projectEnd;
                    
                    // Ensure end date is at least 1 day after start date
                    if (Carbon::parse($endDate)->lessThanOrEqualTo(Carbon::parse($startDate))) {
                        $endDate = Carbon::parse($startDate)->addDay()->format('Y-m-d');
                    }
                    
                    // Get assignee name(s) - join all assigned users
                    $assigneeName = 'Unassigned';
                    if ($todo->assignedUsers && $todo->assignedUsers->count() > 0) {
                        $assigneeNames = $todo->assignedUsers->pluck('name')->toArray();
                        $assigneeName = implode(', ', $assigneeNames);
                    } elseif ($todo->user) {
                        // Fallback to the todo creator if no assigned users
                        $assigneeName = $todo->user->name;
                    }
                    
                    $tasks[] = [
                        'id' => 'todo-' . $todo->id,
                        'name' => $todo->title,
                        'start' => $startDate,
                        'end' => $endDate,
                        'progress' => $this->calculateTaskProgress($todo),
                        'dependencies' => 'project-' . $project->id,
                        'custom_class' => $this->getTaskStatusClass($todo),
                        'resource' => $assigneeName,
                        'priority' => $todo->priority ?? 'Medium',
                        'remarks' => $todo->remarks ?? ''
                    ];
                    
                    // Add subtasks for this todo
                    if ($todo->subtasks && $todo->subtasks->count() > 0) {
                        foreach ($todo->subtasks as $subtask) {
                            $subtaskStartDate = $subtask->start_date 
                                ? Carbon::parse($subtask->start_date)->format('Y-m-d') 
                                : $startDate;
                            $subtaskEndDate = $subtask->due_date 
                                ? Carbon::parse($subtask->due_date)->format('Y-m-d') 
                                : $endDate;
                            
                            // Ensure end date is at least 1 day after start date
                            if (Carbon::parse($subtaskEndDate)->lessThanOrEqualTo(Carbon::parse($subtaskStartDate))) {
                                $subtaskEndDate = Carbon::parse($subtaskStartDate)->addDay()->format('Y-m-d');
                            }
                            
                            // Get subtask assignee names
                            $subtaskAssigneeName = 'Unassigned';
                            if ($subtask->assignedUsers && $subtask->assignedUsers->count() > 0) {
                                $subtaskAssigneeNames = $subtask->assignedUsers->pluck('name')->toArray();
                                $subtaskAssigneeName = implode(', ', $subtaskAssigneeNames);
                            }
                            
                            $tasks[] = [
                                'id' => 'subtask-' . $subtask->id,
                                'name' => $subtask->title,
                                'start' => $subtaskStartDate,
                                'end' => $subtaskEndDate,
                                'progress' => $subtask->completion_rate ?? 0,
                                'dependencies' => 'todo-' . $todo->id,
                                'custom_class' => $this->getTaskStatusClass($subtask),
                                'resource' => $subtaskAssigneeName,
                                'priority' => $subtask->priority ?? 'Medium',
                                'remarks' => $subtask->remarks ?? ''
                            ];
                        }
                    }
                }
            }

            // Calculate statistics from the todos collection
            $stats = [
                'total_tasks' => $todos->count(),
                'completed' => $todos->where('status', 'completed')->count(),
                'in_progress' => $todos->where('status', 'in_progress')->count(),
                'pending' => $todos->where('status', 'pending')->count(),
                'overdue' => $todos->filter(function($todo) {
                    return $todo->due_date && Carbon::parse($todo->due_date)->isPast() && $todo->status !== 'completed';
                })->count()
            ];

            return [
                'tasks' => $tasks,
                'stats' => $stats
            ];
        }

        /**
         * Calculate project progress based on todos.
         */
        private function calculateProjectProgress($project)
        {
            $todos = $project->todos;
            if ($todos->isEmpty()) {
                return 0;
            }
            
            $totalProgress = $todos->sum(function($todo) {
                return $this->calculateTaskProgress($todo);
            });
            
            // Return as integer percentage (0-100)
            return (int)($totalProgress / $todos->count());
        }

        /**
         * Calculate task progress.
         */
        private function calculateTaskProgress($todo)
        {
            // Check status first (for backwards compatibility and reliability)
            if ($todo->status === 'completed') {
                return 100;
            }
            
            // Use completion_rate if available
            if ($todo->completion_rate !== null && $todo->completion_rate >= 0) {
                return (int)$todo->completion_rate;
            }
            
            // Fallback to status checking
            if ($todo->status === 'in_progress') {
                return 50;  // Default for in-progress tasks
            }
            
            // Default for pending
            return 0;
        }

        /**
         * Get CSS class for task status.
         */
        private function getTaskStatusClass($todo)
        {
            $isOverdue = $todo->due_date 
                && Carbon::parse($todo->due_date)->isPast() 
                && $todo->status !== 'completed';
            
            // Use status field which is more reliable
            if ($todo->status === 'completed') {
                return 'status-completed';
            } elseif ($todo->status === 'in_progress') {
                return 'status-progress';
            } elseif ($isOverdue) {
                return 'status-overdue';
            }
            
            // Default to pending
            return 'status-pending';
        }

        /**
         * Update task dates via drag-and-drop.
         */
        public function updateTask(Request $request)
        {
            $request->validate([
                'id' => 'required|string',
                'start' => 'required|date',
                'end' => 'required|date',
            ]);

            try {
                $todoId = str_replace('todo-', '', $request->id);
                $todo = Todo::findOrFail($todoId);
                
                // Check if user can edit this task
                $user = Auth::user();
                if (!$todo->project || !$todo->project->canManage($user->id)) {
                    return response()->json(['error' => 'Unauthorized'], 403);
                }

                $todo->update([
                    'start_date' => $request->start,
                    'due_date' => $request->end,
                ]);

                return response()->json(['success' => true]);
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }
    }
