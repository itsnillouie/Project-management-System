<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\Role;
use App\Models\Section;
use App\Models\Title;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::with(['division', 'section', 'title', 'roles'])
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->orderBy('name')
            ->get();

        // Count user statistics
        $totalUsers = $users->count();
        $activeUsers = $users->where('is_active', true)->count();
        $inactiveUsers = $users->where('is_active', false)->count();

        // Load dropdown data
        $divisions = Division::where('is_active', true)
            ->orderBy('name')
            ->get();

        $sections = Section::where('is_active', true)
            ->orderBy('name')
            ->get();

        $ranks = Title::active()
            ->ranks()
            ->orderedByHierarchy()
            ->get();

        $titles = Title::active()
            ->nonRanks()
            ->orderedByHierarchy()
            ->get();

        $roles = Role::active()
            ->orderBy('name')
            ->get();

        // Needed for Team Member role display
        $roleNameBySlug = Role::active()
            ->orderBy('name')
            ->pluck('name', 'slug')
            ->all();

        // Needed for auto-selecting default roles based on title
        $defaultRoleSlugsByTitleId = $titles
            ->mapWithKeys(fn ($title) => [
                $title->id => User::defaultRoleSlugsForTitleName($title->name)
            ])
            ->all();

        return view('user-management.index', compact(
            'users',
            'divisions',
            'sections',
            'ranks',
            'titles',
            'roles',
            'totalUsers',
            'activeUsers',
            'inactiveUsers',
            'roleNameBySlug',
            'defaultRoleSlugsByTitleId'
        ));
    }

    // VIEW USER
    public function show($id)
    {
        $user = User::with([
            'projects.todos.assignedUsers',
            'projectMemberships.project.todos.assignedUsers',
        ])->findOrFail($id);

        $ownedProjects = $user->projects->map(function ($project) {
            return [
                'project' => $project,
                'role' => 'owner',
            ];
        });

        $memberProjects = $user->projectMemberships
            ->filter(function ($membership) {
                return $membership->project !== null;
            })
            ->map(function ($membership) {
                return [
                    'project' => $membership->project,
                    'role' => $membership->role ?? 'member',
                ];
            });

        $rolePriority = ['owner' => 3, 'admin' => 2, 'member' => 1];
        $allProjects = $ownedProjects->concat($memberProjects);
        $projectsById = [];

        foreach ($allProjects as $item) {
            $projectId = $item['project']->id;
            if (!isset($projectsById[$projectId])) {
                $projectsById[$projectId] = $item;
                continue;
            }

            $existingRole = $projectsById[$projectId]['role'];
            $incomingRole = $item['role'];

            if (($rolePriority[$incomingRole] ?? 0) > ($rolePriority[$existingRole] ?? 0)) {
                $projectsById[$projectId]['role'] = $incomingRole;
            }
        }

        $today = Carbon::today();
        $dueSoonEnd = Carbon::today()->addDays(7);

        $profileProjects = collect(array_values($projectsById))
            ->map(function ($item) use ($user, $today, $dueSoonEnd) {
                $project = $item['project'];
                $role = $item['role'];

                $userTodos = $project->todos
                    ->filter(function ($todo) use ($user) {
                        $isCreator = (int) $todo->user_id === (int) $user->id;
                        $isAssignedLegacy = isset($todo->assigned_to) && (int) $todo->assigned_to === (int) $user->id;
                        $isAssignedManyToMany = $todo->assignedUsers->contains('id', $user->id);

                        return $isCreator || $isAssignedLegacy || $isAssignedManyToMany;
                    })
                    ->values();

                $statusCounts = [
                    'pending' => $userTodos->where('status', 'pending')->count(),
                    'in_progress' => $userTodos->where('status', 'in_progress')->count(),
                    'completed' => $userTodos->where('status', 'completed')->count(),
                ];

                $overdueCount = $userTodos
                    ->filter(function ($todo) use ($today) {
                        return $todo->due_date && $todo->due_date->lt($today) && $todo->status !== 'completed';
                    })
                    ->count();

                $dueSoonCount = $userTodos
                    ->filter(function ($todo) use ($today, $dueSoonEnd) {
                        return $todo->due_date
                            && $todo->due_date->between($today, $dueSoonEnd)
                            && $todo->status !== 'completed';
                    })
                    ->count();

                $weightedCompletion = round($userTodos->sum(function ($todo) {
                    $effectiveRate = $todo->effective_completion_rate ?? 0;
                    $taskWeight = $todo->task_weight ?? 10;

                    return $effectiveRate * $taskWeight / 100;
                }), 2);

                $priorityOrder = ['high' => 1, 'medium' => 2, 'low' => 3];
                $nextCriticalTodo = $userTodos
                    ->where('status', '!=', 'completed')
                    ->sort(function ($a, $b) use ($priorityOrder) {
                        $priorityA = $priorityOrder[$a->priority] ?? 99;
                        $priorityB = $priorityOrder[$b->priority] ?? 99;

                        if ($priorityA !== $priorityB) {
                            return $priorityA <=> $priorityB;
                        }

                        if ($a->due_date && $b->due_date) {
                            return $a->due_date->timestamp <=> $b->due_date->timestamp;
                        }

                        if ($a->due_date) {
                            return -1;
                        }

                        if ($b->due_date) {
                            return 1;
                        }

                        return 0;
                    })
                    ->first();

                $lastUpdatedAt = $userTodos->max('updated_at');

                return [
                    'project' => $project,
                    'role' => $role,
                    'todos' => $userTodos,
                    'status_counts' => $statusCounts,
                    'overdue_count' => $overdueCount,
                    'due_soon_count' => $dueSoonCount,
                    'weighted_completion' => $weightedCompletion,
                    'last_updated_at' => $lastUpdatedAt,
                    'next_critical_todo' => $nextCriticalTodo,
                ];
            })
            ->sortBy(function ($item) {
                return strtolower($item['project']->name);
            })
            ->values();

        // Fetch subtasks directly assigned to this user, grouped by project
        $assignedSubtasks = $user->assignedSubtasks()
            ->with(['todo.project'])
            ->get()
            ->filter(fn($s) => $s->todo?->project !== null)
            ->groupBy(fn($s) => $s->todo->project->id)
            ->map(function ($subtasks) {
                return [
                    'project' => $subtasks->first()->todo->project,
                    'subtasks' => $subtasks->sortBy('title')->values(),
                ];
            })
            ->sortBy(fn($g) => strtolower($g['project']->name))
            ->values();

        $totalSubtasks = $assignedSubtasks->sum(fn($g) => $g['subtasks']->count());
        $completedSubtasks = $assignedSubtasks->sum(fn($g) => $g['subtasks']->where('status', 'completed')->count());
        $personalCompletionRate = $totalSubtasks > 0
            ? round($assignedSubtasks->sum(fn($g) => $g['subtasks']->sum(fn($s) => (float) ($s->completion_rate ?? 0))) / $totalSubtasks, 1)
            : null;

        return view('user-management.show', compact('user', 'profileProjects', 'assignedSubtasks', 'totalSubtasks', 'completedSubtasks', 'personalCompletionRate'));
    }

    // ADD USER
public function store(Request $request)
{
    // Validate input
    $validated = $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'rank_id' => 'nullable|exists:titles,id',
        'division_id' => 'nullable|exists:divisions,id',
        'section_id' => 'nullable|exists:sections,id',
        'title_id' => 'nullable|exists:titles,id',
        'password' => 'required|string|min:6', 
        'roles' => 'nullable|array',
        'roles.*' => 'string|exists:roles,slug',
    ]);

    // Create user (new users start active)
    $newUser = User::create([
        'first_name' => $validated['first_name'],
        'last_name' => $validated['last_name'],
        'name' => $validated['first_name'] . ' ' . $validated['last_name'],
        'email' => $validated['email'],
        'rank_id' => $validated['rank_id'] ?? null,
        'division_id' => $validated['division_id'] ?? null,
        'section_id' => $validated['section_id'] ?? null,
        'title_id' => $validated['title_id'] ?? null,
        'password' => bcrypt($validated['password']),
        'is_active' => 1,
    ]);

        $roles = $newUser->roleSlugsWithTitleDefaults($validated['roles'] ?? []);
        $newUser->syncRolesBySlugsWithLog($roles);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'User added successfully!']);
        }

        // Redirect back to user list
        return redirect()->route('users.index')->with('success', 'User added successfully!');
    }

    // EDIT USER
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Validate input
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'rank_id' => 'nullable|exists:titles,id',
            'division_id' => 'nullable|exists:divisions,id',
            'section_id' => 'nullable|exists:sections,id',
            'title_id' => 'nullable|exists:titles,id',
            'roles' => 'nullable|array',
            'roles.*' => 'string|exists:roles,slug',
        ]);

        // Update user
        $user->update($validated);
        $submittedRoles = $validated['roles'] ?? [];

        // Prevent a Personnel Officer from removing their own personnel role
        if (
            auth()->id() === $user->id
            && $user->hasRole('module.personnel.manage')
            && !in_array('module.personnel.manage', $submittedRoles, true)
        ) {
            $submittedRoles[] = 'module.personnel.manage';
        }

        $roles = $user->roleSlugsWithTitleDefaults($submittedRoles);
        $user->syncRolesBySlugsWithLog($roles);

        // Redirect back to user list
        return redirect()->route('users.index')->with('success', 'User updated successfully!');
    }

    // INACTIVATE USER
    public function inactivate(User $user)
    {
        $user->is_active = 0; // Assuming you have an 'is_active' column in your users table
        $user->save();
        return redirect()->back()->with('success', 'User inactivated successfully.');
    }

    public function activate(User $user)
    {
        $user->is_active = 1; // Assuming you have an 'is_active' column in your users table
        $user->save();

        if (request()->ajax()) {
            return response()->json(['success' => true, 'is_active' => $user->is_active]);
        }

        return redirect()->back()->with('success', 'User activated successfully.');
    }

    public function export()
    {
        $users = User::with(['division', 'section', 'title'])->get();

        $fileName = 'users_export_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = [
            'ID',
            'First Name',
            'Last Name',
            'Name',
            'Email',
            'Division',
            'Section',
            'Title',
            'Is Superadmin',
            'Is Active',
            'Created At',
            'Updated At'
        ];

        $callback = function () use ($users, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($users as $user) {
                fputcsv($file, [
                    $user->id,
                    $user->first_name ?? '',
                    $user->last_name ?? '',
                    $user->name ?? '',
                    $user->email ?? '',
                    optional($user->division)->name ?? '',
                    optional($user->section)->name ?? '',
                    optional($user->title)->name ?? '',
                    $user->is_superadmin ? 'Yes' : 'No',
                    $user->is_active ? 'Active' : 'Inactive',
                    $user->created_at ? $user->created_at->toDateTimeString() : '',
                    $user->updated_at ? $user->updated_at->toDateTimeString() : '',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // USER TABLE
    public function table()
    {
        $users = User::all();
        return view('user-management.partials.table', compact('users'));
    }
}  