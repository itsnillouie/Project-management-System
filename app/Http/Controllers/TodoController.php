<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use App\Models\TodoStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use App\Models\Project; // Added this import for the new validation
use App\Services\ProjectApprovalNotificationService;
use Carbon\Carbon;

class TodoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $projectId = $request->query('project');

        if (!$projectId) {
            // Redirect to project selection if no project is specified
            return redirect()->route('projects.index');
        }

        // Find the project and check if user is a member (not just owner)
        $project = Project::findOrFail($projectId);

        // Check if user can view this project
        if (!$project->canView(Auth::user())) {
            abort(403, 'You are not allowed to view this project.');
        }

        // Get user's role in this project
        if ($project->canManage(Auth::id()) || Auth::user()->canViewAllProjects()) {
            $userRole = 'manager';
        } else {
            $userMembership = $project->members()->where('user_id', Auth::id())->first();
            $userRole = $userMembership ? $userMembership->role : null;
        }

        // Filter todos based on user role
        if ($userRole === 'manager' || $userRole === 'lead') {
            // Managers and leads can see all todos
            $todos = $project->todos()->with(['projectActivity', 'assignedUsers'])->withCount('subtasks')->latest()->get();
        } else {
            // Regular members can see todos assigned to them OR created by them
            // Todo assignments are now handled via the todo_user pivot table.
            $todos = $project->todos()->with(['projectActivity', 'assignedUsers'])->withCount('subtasks')->where(function ($query) {
                $query->where('user_id', Auth::id())
                    ->orWhereHas('assignedUsers', function ($subQuery) {
                        $subQuery->where('user_id', Auth::id());
                    });
            })->latest()->get();
        }

        // Only show project members for assignment, plus the current user
        $projectMembers = $project->members()->with(['user', 'designations'])->get();
        $assignableUsers = $projectMembers->map(function ($member) {
            return (object) [
                'id' => $member->user->id,
                'name' => $member->user->name,
                'designation' => $member->designations->pluck('name')->join(', ') ?: null,
                'user' => $member->user,
            ];
        });

        $assignableUsers->push((object) [
            'id' => Auth::user()->id,
            'name' => Auth::user()->name,
            'designation' => null,
            'user' => Auth::user(),
        ]);

        $assignableUsers = $assignableUsers->unique('id')->sortBy('name')->values();

        // Get subtasks based on user role
        if ($userRole === 'manager' || $userRole === 'lead') {
            // Managers and leads can see all subtasks in the project
            $subtasks = \App\Models\Subtask::whereHas('todo', function ($query) use ($project) {
                $query->where('project_id', $project->id);
            })->with(['todo', 'assignedUsers', 'createdByUser'])->latest()->get();
        } else {
            // Regular members can see subtasks assigned to them OR created by them
            // This includes both the old single assignment and the new many-to-many assignment
            $subtasks = \App\Models\Subtask::whereHas('todo', function ($query) use ($project) {
                $query->where('project_id', $project->id);
            })->where(function ($subQuery) {
                $subQuery->where('assigned_to', Auth::id())  // Old single assignment
                    ->orWhere('created_by', Auth::id()) // Created by them
                    ->orWhereHas('assignedUsers', function ($userQuery) {  // New many-to-many assignment
                        $userQuery->where('user_id', Auth::id());
                    });
            })->with(['todo', 'assignedUsers', 'createdByUser'])->latest()->get();
        }

        // Get project activities for the select dropdown
        $projectActivities = \App\Models\ProjectActivity::where('is_active', true)->orderBy('name')->get();

        return view('todos.index', compact('todos', 'assignableUsers', 'project', 'userRole', 'subtasks', 'projectActivities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $notificationService = app(ProjectApprovalNotificationService::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'status' => 'nullable|in:pending,delay,in_progress,completed',
            'start_date' => 'nullable|date|after_or_equal:today',
            'due_date' => 'nullable|date',
            'remarks' => 'nullable|string',
            'assigned_to' => 'nullable|array',
            'assigned_to.*' => 'exists:users,id',
            'project_id' => 'required|exists:projects,id',
            'project_activity_id' => 'nullable|exists:project_activities,id',
            'completion_rate' => 'nullable|numeric|min:0|max:100',
            'task_weight' => 'nullable|numeric|min:0|max:100',
            'progress_updated_at' => 'nullable|date',
        ]);

        // Validate total task weight for the project
        $requestedTaskWeight = $validated['task_weight'] ?? 10;
        $project = Project::findOrFail($validated['project_id']);

        // Calculate current total task weight for the project
        $currentTotalWeight = $project->todos()->sum('task_weight');
        $newTotalWeight = $currentTotalWeight + $requestedTaskWeight;

        if ($newTotalWeight > 100) {
            $remainingWeight = 100 - $currentTotalWeight;

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => "Task weight validation failed",
                    'errors' => [
                        'task_weight' => [
                            "Total task weight would exceed 100%. Current total: {$currentTotalWeight}%, Remaining: {$remainingWeight}%, Requested: {$requestedTaskWeight}%"
                        ]
                    ]
                ], 422);
            }

            return redirect()->back()
                ->withInput()
                ->withErrors([
                    'task_weight' => "Total task weight would exceed 100%. Current total: {$currentTotalWeight}%, Remaining: {$remainingWeight}%, Requested: {$requestedTaskWeight}%"
                ]);
        }

        $validated['user_id'] = Auth::id();
        $validated['task_weight'] = $validated['task_weight'] ?? 10;
        $validated['progress_updated_at'] = $validated['progress_updated_at'] ?? now();
        $validated = array_merge($validated, $this->normalizeTodoProgressFields(
            $validated['status'] ?? 'pending',
            $validated['completion_rate'] ?? null,
            null,
            $validated['completed_at'] ?? null
        ));

        $todo = Todo::create($validated);

        // Record initial status in history
        TodoStatusHistory::recordChange(
            $todo,
            null,
            $todo->status,
            Auth::id(),
            'Todo created'
        );

        // Handle multiple user assignments
        if (!empty($validated['assigned_to'])) {
            $todo->assignedUsers()->attach($validated['assigned_to']);
            $notificationService->notifyTodoAssignments($todo, Auth::user(), $validated['assigned_to']);
        }

        // Check if this is an AJAX request
        if ($request->ajax()) {
            // Load the relationships for the new todo
            $todo->load(['assignedUsers', 'user', 'projectActivity']);

            return response()->json([
                'success' => true,
                'message' => 'Todo created successfully!',
                'todo' => $todo
            ], 201);
        }

        return redirect()->back()->with('success', 'Todo created successfully!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Todo $todo)
    {
        try {
            $notificationService = app(ProjectApprovalNotificationService::class);

            // Ensure the user is a member of the project
            if (!$todo->project->canView(Auth::user())) {
                abort(403, 'You are not allowed to view this project.');
            }

            // Get user's role in this project
            if ($todo->project->canManage(Auth::id()) || Auth::user()->canViewAllProjects()) {
                $userRole = 'manager';
            } else {
                $userMembership = $todo->project->members()->where('user_id', Auth::id())->first();
                $userRole = $userMembership ? $userMembership->role : null;
            }

            // Members can only edit todos assigned to them OR created by them
            if (
                $userRole === 'member' &&
                !$todo->assignedUsers()->where('user_id', Auth::id())->exists() &&
                $todo->user_id != Auth::id()
            ) {
                abort(403, 'As a member, you can only edit todos assigned to you or created by you.');
            }

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'priority' => 'required|in:low,medium,high',
                'status' => 'nullable|in:pending,delay,in_progress,completed',
                'start_date' => 'nullable|date',
                'due_date' => 'nullable|date',
                'completed_at' => 'nullable|date',
                'remarks' => 'nullable|string',
                'assigned_to' => 'nullable|array',
                'assigned_to.*' => 'exists:users,id',
                'project_activity_id' => 'nullable|exists:project_activities,id',
                'completion_rate' => 'nullable|numeric|min:0|max:100',
                'task_weight' => 'nullable|numeric|min:0|max:100',
                'progress_updated_at' => 'nullable|date',
            ]);

            // Validate total task weight for the project (only if task_weight is being updated)
            if (isset($validated['task_weight'])) {
                $requestedTaskWeight = $validated['task_weight'];
                $currentTodoWeight = $todo->task_weight;

                // Calculate current total task weight for the project (excluding current todo)
                $currentTotalWeight = $todo->project->todos()->where('id', '!=', $todo->id)->sum('task_weight');
                $newTotalWeight = $currentTotalWeight + $requestedTaskWeight;

                if ($newTotalWeight > 100) {
                    $remainingWeight = 100 - $currentTotalWeight;

                    if ($request->ajax()) {
                        return response()->json([
                            'success' => false,
                            'message' => "Task weight validation failed",
                            'errors' => [
                                'task_weight' => [
                                    "Total task weight would exceed 100%. Current total (excluding this todo): {$currentTotalWeight}%, Remaining: {$remainingWeight}%, Requested: {$requestedTaskWeight}%"
                                ]
                            ]
                        ], 422);
                    }

                    return redirect()->back()
                        ->withInput()
                        ->withErrors([
                            'task_weight' => "Total task weight would exceed 100%. Current total (excluding this todo): {$currentTotalWeight}%, Remaining: {$remainingWeight}%, Requested: {$requestedTaskWeight}%"
                        ]);
                }
            }

            $oldStatus = $todo->status;
            
            // Convert empty string to null for completed_at
            if (isset($validated['completed_at']) && $validated['completed_at'] === '') {
                $validated['completed_at'] = null;
            }
            if (isset($validated['progress_updated_at']) && $validated['progress_updated_at'] === '') {
                $validated['progress_updated_at'] = null;
            }
            $validated['progress_updated_at'] = $validated['progress_updated_at'] ?? $todo->progress_updated_at ?? now();
            
            $validated = array_merge($validated, $this->normalizeTodoProgressFields(
                $validated['status'] ?? $todo->status,
                $validated['completion_rate'] ?? $todo->completion_rate,
                $todo->completed_at,
                $validated['completed_at'] ?? null
            ));

            $todo->update($validated);

            // Clamp subtask dates when the parent todo's date range changes.
            // Subtasks whose start_date falls before the new todo start, or whose
            // due_date falls after the new todo due date, are nudged back in range.
            if (array_key_exists('start_date', $validated) || array_key_exists('due_date', $validated)) {
                $newTodoStart = $todo->start_date ? Carbon::parse($todo->start_date) : null;
                $newTodoEnd   = $todo->due_date   ? Carbon::parse($todo->due_date)   : null;

                foreach ($todo->subtasks()->get() as $subtask) {
                    $updates = [];

                    if ($newTodoStart && $subtask->start_date && Carbon::parse($subtask->start_date)->lt($newTodoStart)) {
                        $updates['start_date'] = $newTodoStart->format('Y-m-d');
                    }

                    if ($newTodoEnd && $subtask->due_date && Carbon::parse($subtask->due_date)->gt($newTodoEnd)) {
                        $updates['due_date'] = $newTodoEnd->format('Y-m-d');
                    }

                    // After clamping, ensure subtask due_date is not before its own start_date.
                    $effectiveStart = isset($updates['start_date']) ? Carbon::parse($updates['start_date']) : ($subtask->start_date ? Carbon::parse($subtask->start_date) : null);
                    $effectiveEnd   = isset($updates['due_date'])   ? Carbon::parse($updates['due_date'])   : ($subtask->due_date   ? Carbon::parse($subtask->due_date)   : null);

                    if ($effectiveStart && $effectiveEnd && $effectiveEnd->lt($effectiveStart)) {
                        $updates['due_date'] = $effectiveStart->format('Y-m-d');
                    }

                    if (!empty($updates)) {
                        $subtask->update($updates);
                    }
                }
            }

            // Keep subtasks in sync when parent todo status is explicitly controlled.
            if ($todo->status === 'completed') {
                $todo->subtasks()->update([
                    'status' => 'completed',
                    'completion_rate' => 100,
                    'completed_at' => $todo->completed_at ?? now(),
                    'progress_updated_at' => $validated['progress_updated_at'] ?? now(),
                ]);
            } elseif ($todo->status === 'pending') {
                $todo->subtasks()->update([
                    'status' => 'pending',
                    'completion_rate' => 0,
                    'completed_at' => null,
                    'progress_updated_at' => $validated['progress_updated_at'] ?? now(),
                ]);
            }

            // Record status change in history if status changed
            if ($oldStatus !== $todo->status) {
                TodoStatusHistory::recordChange(
                    $todo,
                    $oldStatus,
                    $todo->status,
                    Auth::id(),
                    'Status updated via edit'
                );
            }

            // Handle multiple user assignments
            if (isset($validated['assigned_to'])) {
                $existingAssignedIds = $todo->assignedUsers()->pluck('users.id')->map(fn ($id) => (int) $id)->all();
                $todo->assignedUsers()->sync($validated['assigned_to'] ?? []);

                $newlyAssignedIds = array_values(array_diff(
                    array_map('intval', $validated['assigned_to'] ?? []),
                    $existingAssignedIds
                ));

                if (!empty($newlyAssignedIds)) {
                    $notificationService->notifyTodoAssignments($todo, Auth::user(), $newlyAssignedIds, true);
                }
            }

            // Check if this is an AJAX request
            if ($request->ajax()) {
                // Load the relationships for the updated todo
                $todo->load(['assignedUsers', 'user', 'project', 'projectActivity']);

                return response()->json([
                    'id' => $todo->id,
                    'title' => $todo->title,
                    'description' => $todo->description,
                    'priority' => $todo->priority,
                    'status' => $todo->status,
                    'start_date' => $todo->start_date,
                    'due_date' => $todo->due_date,
                    'completed_at' => $todo->completed_at,
                    'completion_rate' => $todo->completion_rate,
                    'task_weight' => $todo->task_weight,
                    'remarks' => $todo->remarks,
                    'project_id' => $todo->project_id,
                    'project_activity' => $todo->projectActivity,
                    'project_activity_id' => $todo->project_activity_id,
                    'assigned_users' => $todo->assignedUsers,
                    'user' => $todo->user,
                    'created_at' => $todo->created_at,
                    'updated_at' => $todo->updated_at,
                    'sync_signal' => 'todo-updated' // Signal for real-time sync
                ])->header('X-Todo-Updated', $todo->id);
            }

            return redirect()->back()->with('success', 'Todo updated successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            Log::error('Todo update error: ' . $e->getMessage(), ['todo_id' => $todo->id]);
            if ($request->ajax()) {
                return response()->json([
                    'message' => 'An error occurred: ' . $e->getMessage()
                ], 500);
            }
            throw $e;
        }
    }

    /**
     * Display the specified todo.
     */
    public function show(Todo $todo)
    {
        // Ensure the user is a member of the project
        if (!$todo->project->canView(Auth::user())) {
            abort(403, 'You are not allowed to view this project.');
        }

        // Get user's role in this project
        if ($todo->project->canManage(Auth::id()) || Auth::user()->canViewAllProjects()) {
            $userRole = 'manager';
        } else {
            $userMembership = $todo->project->members()->where('user_id', Auth::id())->first();
            $userRole = $userMembership ? $userMembership->role : null;
        }

        // Members can only view todos assigned to them OR created by them
        if (
            $userRole === 'member' &&
            !$todo->assignedUsers()->where('user_id', Auth::id())->exists() &&
            $todo->user_id != Auth::id()
        ) {
            abort(403, 'As a member, you can only view todos assigned to you or created by you.');
        }

        // Load relationships for API response
        $todo->load(['project', 'projectActivity', 'assignedUsers', 'user', 'subtasks.assignedUsers']);

        return response()->json([
            'success' => true,
            'todo' => [
                'id' => $todo->id,
                'title' => $todo->title,
                'description' => $todo->description,
                'priority' => $todo->priority,
                'status' => $todo->status,
                'start_date' => $todo->start_date,
                'due_date' => $todo->due_date,
                'completed_at' => $todo->completed_at,
                'completion_rate' => $todo->completion_rate,
                'task_weight' => $todo->task_weight,
                'remarks' => $todo->remarks,
                'project_id' => $todo->project_id,
                'project_activity' => $todo->projectActivity,
                'assigned_users' => $todo->assignedUsers,
                'user' => $todo->user,
                'subtasks' => $todo->subtasks,
                'created_at' => $todo->created_at,
                'updated_at' => $todo->updated_at,
            ],
            'id' => $todo->id,
            'title' => $todo->title,
            'description' => $todo->description,
            'priority' => $todo->priority,
            'status' => $todo->status,
            'start_date' => $todo->start_date,
            'due_date' => $todo->due_date,
            'completed_at' => $todo->completed_at,
            'completion_rate' => $todo->completion_rate,
            'task_weight' => $todo->task_weight,
            'remarks' => $todo->remarks,
            'project_id' => $todo->project_id,
            'project_activity' => $todo->projectActivity,
            'assigned_users' => $todo->assignedUsers,
            'user' => $todo->user,
            'subtasks' => $todo->subtasks,
            'created_at' => $todo->created_at,
            'updated_at' => $todo->updated_at
        ]);
    }

    private function normalizeTodoProgressFields(string $status, $completionRate, $existingCompletedAt, $requestCompletedAt = null): array
    {
        $normalizedRate = $completionRate !== null ? max(0, min(100, (float) $completionRate)) : null;
        
        // If a completion date is being set, automatically set status to 'completed'
        if ($requestCompletedAt) {
            return [
                'status' => 'completed',
                'completion_rate' => $normalizedRate ?? 100,
                'completed_at' => $requestCompletedAt,
            ];
        }

        if ($status === 'completed') {
            return [
                'status' => 'completed',
                'completion_rate' => $normalizedRate ?? 100,
                'completed_at' => $existingCompletedAt ?? now(),
            ];
        }

        if ($status === 'pending') {
            return [
                'status' => 'pending',
                'completion_rate' => 0,
                'completed_at' => null,
            ];
        }

        if ($status === 'delay') {
            return [
                'status' => 'delay',
                'completion_rate' => $normalizedRate ?? 0,
                'completed_at' => null,
            ];
        }

        return [
            'status' => 'in_progress',
            'completion_rate' => $normalizedRate ?? 0,
            'completed_at' => null,
        ];
    }

    /**
     * Update the completion date of a todo.
     */
    public function updateCompletionDate(Request $request, Todo $todo)
    {
        if (!$todo->project->canView(Auth::user())) {
            abort(403, 'You are not allowed to view this project.');
        }

        $validated = $request->validate([
            'completed_at' => 'nullable|date',
        ]);

        $todo->completed_at = $validated['completed_at'];
        if ($validated['completed_at']) {
            $todo->status = 'completed';
            $todo->completion_rate = 100.00;
        } else {
            $todo->status = 'in_progress';
            $todo->completion_rate = 0.00;
        }
        $todo->save();

        return response()->json([
            'success' => true,
            'message' => 'Completion date updated successfully.',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo)
    {
        // Ensure the user is a member of the project
        if (!$todo->project->canView(Auth::user())) {
            abort(403, 'You are not allowed to view this project.');
        }

        // Get user's role in this project
        if ($todo->project->canManage(Auth::id()) || Auth::user()->canViewAllProjects()) {
            $userRole = 'manager';
        } else {
            $userMembership = $todo->project->members()->where('user_id', Auth::id())->first();
            $userRole = $userMembership ? $userMembership->role : null;
        }

        // Members can only delete todos assigned to them OR created by them
        if (
            $userRole === 'member' &&
            !$todo->assignedUsers()->where('user_id', Auth::id())->exists() &&
            $todo->user_id != Auth::id()
        ) {
            abort(403, 'As a member, you can only delete todos assigned to you or created by you.');
        }

        $projectId = $todo->project_id;
        $todo->delete();

        return redirect()->route('todos.index', ['project' => $projectId])->with('success', 'Todo deleted successfully!');
    }

    /**
     * Toggle the completion status of a todo.
     */
    public function toggleComplete(Todo $todo, Request $request)
    {
        $hasStatusColumn = Schema::hasColumn('todos', 'status');
        $hasCompletedColumn = Schema::hasColumn('todos', 'completed');

        // Ensure the user is a member of the project
        if (!$todo->project->canView(Auth::user())) {
            abort(403, 'You are not allowed to view this project.');
        }

        // Get user's role in this project
        if ($todo->project->canManage(Auth::id()) || Auth::user()->canViewAllProjects()) {
            $userRole = 'manager';
        } else {
            $userMembership = $todo->project->members()->where('user_id', Auth::id())->first();
            $userRole = $userMembership ? $userMembership->role : null;
        }

        // Members can only change status of todos assigned to them OR created by them
        if (
            $userRole === 'member' &&
            !$todo->assignedUsers()->where('user_id', Auth::id())->exists() &&
            $todo->user_id != Auth::id()
        ) {
            abort(403, 'As a member, you can only change the status of todos assigned to you or created by you.');
        }

        // If a specific status is provided, use it; otherwise, cycle through
        if ($request->has('status')) {
            $newStatus = $request->input('status');
            if (in_array($newStatus, ['pending', 'delay', 'in_progress', 'completed'])) {
                $updateData = [];

                if ($hasStatusColumn) {
                    $updateData['status'] = $newStatus;
                }

                if ($hasCompletedColumn) {
                    $updateData['completed'] = $newStatus === 'completed';
                }

                // Auto-update completion rate based on new status
                if ($newStatus === 'completed') {
                    // Don't auto-set completion rate to 100% - let the user set the actual completion rate
                    // Only set completion rate if it's explicitly provided in the request
                    if ($request->has('completion_rate')) {
                        $updateData['completion_rate'] = $request->input('completion_rate');
                    } else {
                        // Keep the existing completion rate if not explicitly changed
                        $updateData['completion_rate'] = $todo->completion_rate;
                    }
                    // Set completion date to start date if available, otherwise current date
                    $updateData['completed_at'] = $todo->start_date ?? now();

                    // Handle remarks and image upload for completion
                    if ($request->has('remarks')) {
                        $updateData['remarks'] = $request->input('remarks');
                        Log::info('Remarks received: ' . $request->input('remarks'));
                    }

                    if ($request->hasFile('completion_image')) {
                        Log::info('File upload detected');
                        $image = $request->file('completion_image');
                        Log::info('File details: ' . $image->getClientOriginalName() . ' - Size: ' . $image->getSize());

                        // Enhanced validation with custom error messages
                        try {
                            $request->validate([
                                'completion_image' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
                            ], [
                                'completion_image.image' => 'The uploaded file must be an image.',
                                'completion_image.mimes' => 'Only JPEG, PNG, JPG, and GIF files are allowed.',
                                'completion_image.max' => 'The image file size must not exceed 2MB.'
                            ]);
                        } catch (\Illuminate\Validation\ValidationException $e) {
                            if ($request->ajax()) {
                                return response()->json([
                                    'success' => false,
                                    'message' => 'Image validation failed',
                                    'errors' => $e->errors()
                                ], 422);
                            }
                            throw $e;
                        }

                        $imageName = time() . '_' . $todo->id . '.' . $image->getClientOriginalExtension();

                        // Store image using Laravel's storage system
                        $path = $image->storeAs('completion_images', $imageName, 'public');
                        $updateData['completion_image'] = $imageName;
                        Log::info('File stored as: ' . $imageName . ' at path: ' . $path);
                    } else {
                        Log::info('No file upload detected');
                        Log::info('Request files: ' . json_encode($request->allFiles()));
                        Log::info('Request all data: ' . json_encode($request->all()));
                    }
                } elseif ($newStatus === 'pending') {
                    $updateData['completion_rate'] = 0.00;
                    $updateData['completed_at'] = null;
                    // Clear completion data when reverting to pending
                    $updateData['remarks'] = null;
                    $updateData['completion_image'] = null;
                } else {
                    $updateData['completed_at'] = null;
                }

                // Handle clear_completion_data flag
                if ($request->has('clear_completion_data') && $request->input('clear_completion_data') == '1') {
                    $updateData['remarks'] = null;
                    $updateData['completion_image'] = null;
                }

                // Auto-adjust due date when task is in progress
                if ($newStatus === 'in_progress' && !$todo->due_date) {
                    // Set due date to 7 days from now if not set
                    $updateData['due_date'] = now()->addDays(7);
                }

                $todo->update($updateData);

                // Record status change in history
                if ($hasStatusColumn && $todo->status !== $newStatus) {
                    // Refresh to get the updated status
                    $todo->refresh();
                }
                TodoStatusHistory::recordChange(
                    $todo,
                    $todo->status,
                    $newStatus,
                    Auth::id(),
                    'Status changed via toggle'
                );
            }
        } else {
            // Default behavior: cycle through statuses
            $currentStatus = $hasStatusColumn
                ? $todo->status
                : (($hasCompletedColumn && $todo->completed) ? 'completed' : 'pending');

            switch ($currentStatus) {
                case 'pending':
                    $nextStatus = 'in_progress';
                    $updateData = ['completed_at' => null];
                    if ($hasStatusColumn) {
                        $updateData['status'] = $nextStatus;
                    }
                    if ($hasCompletedColumn) {
                        $updateData['completed'] = false;
                    }
                    
                    // Auto-adjust due date when task is in progress
                    if (!$todo->due_date) {
                        $updateData['due_date'] = now()->addDays(7);
                    }
                    
                    $todo->update($updateData);
                    break;
                case 'in_progress':
                    $nextStatus = 'completed';
                    // Set completion date to start date if available, otherwise current date
                    $updateData = ['completion_rate' => 100.00, 'completed_at' => $todo->start_date ?? now()];
                    if ($hasStatusColumn) {
                        $updateData['status'] = $nextStatus;
                    }
                    if ($hasCompletedColumn) {
                        $updateData['completed'] = true;
                    }
                    $todo->update($updateData);
                    break;
                case 'delay':
                    $nextStatus = 'in_progress';
                    $updateData = ['completed_at' => null];
                    if ($hasStatusColumn) {
                        $updateData['status'] = $nextStatus;
                    }
                    if ($hasCompletedColumn) {
                        $updateData['completed'] = false;
                    }
                    
                    // Auto-adjust due date when task is in progress
                    if (!$todo->due_date) {
                        $updateData['due_date'] = now()->addDays(7);
                    }
                    
                    $todo->update($updateData);
                    break;
                case 'completed':
                    $nextStatus = 'pending';
                    $updateData = ['completion_rate' => 0.00, 'completed_at' => null];
                    if ($hasStatusColumn) {
                        $updateData['status'] = $nextStatus;
                    }
                    if ($hasCompletedColumn) {
                        $updateData['completed'] = false;
                    }
                    $todo->update($updateData);
                    // Clear completion data when reverting to pending
                    $todo->update(['remarks' => null, 'completion_image' => null]);
                    break;
            }

            // Record status change in history for cycled status
            TodoStatusHistory::recordChange(
                $todo,
                $currentStatus,
                $nextStatus ?? $newStatus,
                Auth::id(),
                'Status changed via toggle'
            );
        }

        // Check if this is an AJAX request
        if ($request->ajax()) {
            // Refresh the todo data to get the latest information
            $todo->refresh();
            return response()->json([
                'success' => true,
                'message' => 'Todo status updated successfully!',
                'todo' => $todo
            ]);
        }

        return redirect()->route('todos.index', ['project' => $todo->project_id])->with('success', 'Todo status updated successfully!');
    }
}
