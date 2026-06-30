<?php

namespace App\Http\Controllers;

use App\Models\Subtask;
use App\Models\Todo;
use App\Services\ProjectApprovalNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubtaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of subtasks for a specific todo.
     */
    public function index(Todo $todo)
    {
        // Ensure user has access to this todo's project
        if (!$todo->project->canView(Auth::user())) {
            abort(403, 'You are not allowed to view this project.');
        }

        $subtasks = $todo->subtasks()->with('assignedUsers', 'createdByUser')->latest()->get();

        return response()->json([
            'success' => true,
            'subtasks' => $subtasks
        ]);
    }

    /**
     * Store a newly created subtask.
     */
    public function store(Request $request)
    {
        $notificationService = app(ProjectApprovalNotificationService::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'status' => 'nullable|in:pending,in_progress,completed',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date',
            'assigned_to' => 'nullable|array',
            'assigned_to.*' => 'exists:users,id',
            'todo_id' => 'required|exists:todos,id',
            'completion_rate' => 'nullable|numeric|min:0|max:100',
            'task_weight' => 'nullable|numeric|min:0|max:100',
            'progress_updated_at' => 'nullable|date',
        ]);

        // Check if user has access to the todo's project
        $todo = Todo::findOrFail($validated['todo_id']);
        if (!$todo->project->canView(Auth::user())) {
            abort(403, 'You are not allowed to view this project.');
        }

        // Get user's role in this project
        if ($todo->project->isOwner(Auth::id()) || Auth::user()->canViewAllProjects()) {
            $userRole = 'manager';
        } else {
            $userMembership = $todo->project->members()->where('user_id', Auth::id())->first();
            $userRole = $userMembership ? $userMembership->role : null;
        }

        $todoAssignedUserIds = $todo->assignedUsers()->pluck('users.id')->map(fn($id) => (int) $id)->toArray();

        if (!empty($validated['assigned_to'])) {
            $invalidAssignedUserIds = array_values(array_diff(array_map('intval', $validated['assigned_to']), $todoAssignedUserIds));
            if (!empty($invalidAssignedUserIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid assigned users for this subtask.',
                    'errors' => [
                        'assigned_to' => ['Only users assigned to the parent todo may be assigned to this subtask.'],
                    ],
                ], 422);
            }
        }

        // Members can only assign subtasks to themselves
        if ($userRole === 'member' && (!empty($validated['assigned_to']) && !in_array(Auth::id(), $validated['assigned_to']))) {
            $validated['assigned_to'] = [Auth::id()];
        }

        $validated['created_by'] = Auth::id();
        $validated['task_weight'] = $validated['task_weight'] ?? 5;
        $validated['progress_updated_at'] = $validated['progress_updated_at'] ?? now();

        $dateErrors = $this->validateSubtaskDateWindow($todo, $validated['start_date'] ?? null, $validated['due_date'] ?? null);
        if (!empty($dateErrors)) {
            return response()->json([
                'success' => false,
                'message' => 'Subtask date validation failed.',
                'errors' => $dateErrors,
            ], 422);
        }

        $weightError = $this->validateSubtaskWeightLimit($todo, (float) $validated['task_weight']);
        if ($weightError !== null) {
            return response()->json([
                'success' => false,
                'message' => 'Subtask weight validation failed.',
                'errors' => [
                    'task_weight' => [$weightError],
                ],
            ], 422);
        }

        $normalizedStatusData = $this->normalizeSubtaskProgressFields(
            $validated['status'] ?? 'pending',
            $validated['completion_rate'] ?? null
        );
        $validated = array_merge($validated, $normalizedStatusData);

        $subtask = Subtask::create($validated);

        // Handle multiple user assignments
        if (!empty($validated['assigned_to'])) {
            $subtask->assignedUsers()->attach($validated['assigned_to']);
            $notificationService->notifySubtaskAssignments($subtask, Auth::user(), $validated['assigned_to']);
        }

        // Recalculate todo completion rate based on subtasks
        $todo = $subtask->todo;
        $this->recalculateTodoFromSubtasks($todo, $validated['progress_updated_at'] ?? null);

        // Load relationships for response
        $subtask->load(['assignedUsers', 'createdByUser']);

        return response()->json([
            'success' => true,
            'message' => 'Subtask created successfully!',
            'subtask' => $subtask
        ]);
    }

    /**
     * Display the specified subtask.
     */
    public function show(Subtask $subtask)
    {
        // Ensure user has access to this subtask's project
        if (!$subtask->todo->project->canView(Auth::user())) {
            abort(403, 'You are not allowed to view this project.');
        }

        $subtask->load(['assignedUsers', 'createdByUser', 'todo']);

        return response()->json([
            'success' => true,
            'subtask' => $subtask
        ]);
    }

    /**
     * Update the specified subtask.
     */
    public function update(Request $request, Subtask $subtask)
    {
        $notificationService = app(ProjectApprovalNotificationService::class);

        // Ensure user has access to this subtask's project
        if (!$subtask->todo->project->canView(Auth::user())) {
            abort(403, 'You are not allowed to view this project.');
        }

        // Get user's role in this project
        if ($subtask->todo->project->isOwner(Auth::id()) || Auth::user()->canViewAllProjects()) {
            $userRole = 'manager';
        } else {
            $userMembership = $subtask->todo->project->members()->where('user_id', Auth::id())->first();
            $userRole = $userMembership ? $userMembership->role : null;
        }

        // Members can only edit subtasks assigned to them OR created by them
        if ($userRole === 'member' &&
            !$subtask->assignedUsers()->where('user_id', Auth::id())->exists() &&
            $subtask->created_by != Auth::id()) {
            abort(403, 'As a member, you can only edit subtasks assigned to you or created by you.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'status' => 'nullable|in:pending,in_progress,completed',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date',
            'completed_at' => 'nullable|date',
            'assigned_to' => 'nullable|array',
            'assigned_to.*' => 'exists:users,id',
            'completion_rate' => 'nullable|numeric|min:0|max:100',
            'task_weight' => 'nullable|numeric|min:0|max:100',
            'progress_updated_at' => 'nullable|date',
        ]);

        $validated['task_weight'] = $validated['task_weight'] ?? (float) ($subtask->task_weight ?? 5);
        if (isset($validated['progress_updated_at']) && $validated['progress_updated_at'] === '') {
            $validated['progress_updated_at'] = null;
        }
        $validated['progress_updated_at'] = $validated['progress_updated_at'] ?? $subtask->progress_updated_at ?? now();

        $dateErrors = $this->validateSubtaskDateWindow(
            $subtask->todo,
            $validated['start_date'] ?? $subtask->start_date,
            $validated['due_date'] ?? $subtask->due_date
        );
        if (!empty($dateErrors)) {
            return response()->json([
                'success' => false,
                'message' => 'Subtask date validation failed.',
                'errors' => $dateErrors,
            ], 422);
        }

        $weightError = $this->validateSubtaskWeightLimit($subtask->todo, (float) $validated['task_weight'], $subtask->id);
        if ($weightError !== null) {
            return response()->json([
                'success' => false,
                'message' => 'Subtask weight validation failed.',
                'errors' => [
                    'task_weight' => [$weightError],
                ],
            ], 422);
        }

        $todoAssignedUserIds = $subtask->todo->assignedUsers()->pluck('users.id')->map(fn($id) => (int) $id)->toArray();

        if (!empty($validated['assigned_to'])) {
            $invalidAssignedUserIds = array_values(array_diff(array_map('intval', $validated['assigned_to']), $todoAssignedUserIds));
            if (!empty($invalidAssignedUserIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid assigned users for this subtask.',
                    'errors' => [
                        'assigned_to' => ['Only users assigned to the parent todo may be assigned to this subtask.'],
                    ],
                ], 422);
            }
        }

        // Members can only assign subtasks to themselves
        if ($userRole === 'member' && (!empty($validated['assigned_to']) && !in_array(Auth::id(), $validated['assigned_to']))) {
            $validated['assigned_to'] = [Auth::id()];
        }

        $normalizedStatusData = $this->normalizeSubtaskProgressFields(
            $validated['status'] ?? $subtask->status,
            $validated['completion_rate'] ?? $subtask->completion_rate,
            $subtask->completed_at,
            $validated['completed_at'] ?? null
        );
        $validated = array_merge($validated, $normalizedStatusData);

        $subtask->update($validated);

        // Handle multiple user assignments
        if (isset($validated['assigned_to'])) {
            $existingAssignedIds = $subtask->assignedUsers()->pluck('users.id')->map(fn ($id) => (int) $id)->all();
            $subtask->assignedUsers()->sync($validated['assigned_to'] ?? []);

            $newlyAssignedIds = array_values(array_diff(
                array_map('intval', $validated['assigned_to'] ?? []),
                $existingAssignedIds
            ));

            if (!empty($newlyAssignedIds)) {
                $notificationService->notifySubtaskAssignments($subtask, Auth::user(), $newlyAssignedIds, true);
            }
        }

        // Recalculate todo completion rate based on subtasks
        $todo = $subtask->todo;
        $this->recalculateTodoFromSubtasks($todo, $validated['progress_updated_at'] ?? null);

        // Load relationships for response
        $subtask->load(['assignedUsers', 'createdByUser']);

        return response()->json([
            'success' => true,
            'message' => 'Subtask updated successfully!',
            'subtask' => $subtask
        ]);
    }

    /**
     * Remove the specified subtask.
     */
    public function destroy(Subtask $subtask)
    {
        // Ensure user has access to this subtask's project
        if (!$subtask->todo->project->canView(Auth::user())) {
            abort(403, 'You are not allowed to view this project.');
        }

        // Get user's role in this project
        if ($subtask->todo->project->isOwner(Auth::id()) || Auth::user()->canViewAllProjects()) {
            $userRole = 'manager';
        } else {
            $userMembership = $subtask->todo->project->members()->where('user_id', Auth::id())->first();
            $userRole = $userMembership ? $userMembership->role : null;
        }

        // Members can only delete subtasks assigned to them OR created by them
        if ($userRole === 'member' &&
            !$subtask->assignedUsers()->where('user_id', Auth::id())->exists() &&
            $subtask->created_by != Auth::id()) {
            abort(403, 'As a member, you can only delete subtasks assigned to you or created by you.');
        }

        $subtask->delete();

        // Recalculate todo completion rate based on remaining subtasks
        $todo = $subtask->todo;
        $this->recalculateTodoFromSubtasks($todo, null);

        return response()->json([
            'success' => true,
            'message' => 'Subtask deleted successfully!'
        ]);
    }

    /**
     * Get the parent todo information for a subtask.
     */
    public function getParentTodo(Subtask $subtask)
    {
        // Ensure user has access to this subtask's project
        if (!$subtask->todo->project->canView(Auth::user())) {
            abort(403, 'You are not allowed to view this project.');
        }

        return response()->json([
            'success' => true,
            'todo' => [
                'id' => $subtask->todo->id,
                'title' => $subtask->todo->title
            ]
        ]);
    }

    private function recalculateTodoFromSubtasks(Todo $todo, ?string $progressUpdatedAt = null): void
    {
        // Fresh query to avoid stale in-memory collections (important after delete)
        $allSubtasks = $todo->subtasks()->get();
        $totalSubtasks = $allSubtasks->count();

        if ($totalSubtasks === 0) {
            if (!in_array($todo->status, ['delay', 'completed'])) {
                $todo->status = 'pending';
                $todo->completion_rate = 0;
            }
            $todo->progress_updated_at = $progressUpdatedAt ?? now();
            $todo->save();
            return;
        }

        // Weighted average calculation — matches the frontend formula
        $totalWeight = (float) $allSubtasks->sum('task_weight');
        if ($totalWeight > 0) {
            $weightedSum = $allSubtasks->reduce(function (float $carry, $subtask): float {
                $rate = (float) ($subtask->completion_rate ?? ($subtask->status === 'completed' ? 100.0 : 0.0));
                $weight = (float) ($subtask->task_weight ?? 0.0);
                return $carry + ($rate * $weight / 100.0);
            }, 0.0);
            $completionRate = ($weightedSum / $totalWeight) * 100.0;
        } else {
            // No weights assigned: fall back to simple count
            $completedCount = $allSubtasks->where('status', 'completed')->count();
            $completionRate = ($completedCount / $totalSubtasks) * 100.0;
        }

        $todo->completion_rate = round($completionRate, 2);

        // Auto-update status unless manually set to 'delay'
        if ($todo->status !== 'delay') {
            if ($completionRate >= 100) {
                $todo->status = 'completed';
            } elseif ($completionRate > 0) {
                $todo->status = 'in_progress';
            } else {
                $todo->status = 'pending';
            }
        }

        $todo->progress_updated_at = $progressUpdatedAt ?? now();
        $todo->save();
    }

    private function validateSubtaskWeightLimit(Todo $todo, float $requestedWeight, ?int $excludeSubtaskId = null): ?string
    {
        $existingWeight = $todo->subtasks()
            ->when($excludeSubtaskId !== null, function ($query) use ($excludeSubtaskId) {
                $query->where('id', '!=', $excludeSubtaskId);
            })
            ->sum('task_weight');

        $newTotalWeight = $existingWeight + $requestedWeight;

        if ($newTotalWeight <= 100) {
            return null;
        }

        $remainingWeight = max(0, 100 - $existingWeight);

        return "Total subtask weight cannot exceed 100%. Current total: {$existingWeight}%, Remaining: {$remainingWeight}%, Requested: {$requestedWeight}%";
    }

    private function validateSubtaskDateWindow(Todo $todo, $startDate, $dueDate): array
    {
        $errors = [];
        $subtaskStartDate = $startDate ? \Carbon\Carbon::parse($startDate)->startOfDay() : null;
        $subtaskDueDate = $dueDate ? \Carbon\Carbon::parse($dueDate)->startOfDay() : null;
        $todoStartDate = $todo->start_date ? $todo->start_date->copy()->startOfDay() : null;
        $todoDueDate = $todo->due_date ? $todo->due_date->copy()->startOfDay() : null;

        if ($subtaskStartDate && $subtaskDueDate && $subtaskStartDate->gt($subtaskDueDate)) {
            $errors['start_date'][] = 'Subtask start date cannot be later than the subtask due date.';
        }

        if ($subtaskStartDate && $todoStartDate && $subtaskStartDate->lt($todoStartDate)) {
            $errors['start_date'][] = 'Subtask start date cannot be earlier than the parent task start date (' . $todo->start_date->format('M d, Y') . ').';
        }

        if ($subtaskDueDate && $todoDueDate && $subtaskDueDate->gt($todoDueDate)) {
            $errors['due_date'][] = 'Subtask due date cannot be later than the parent task due date (' . $todo->due_date->format('M d, Y') . ').';
        }

        if ($subtaskDueDate && $todoStartDate && $subtaskDueDate->lt($todoStartDate)) {
            $errors['due_date'][] = 'Subtask due date must stay within the parent task schedule.';
        }

        if ($subtaskStartDate && $todoDueDate && $subtaskStartDate->gt($todoDueDate)) {
            $errors['start_date'][] = 'Subtask start date must stay within the parent task schedule.';
        }

        return $errors;
    }

    private function normalizeSubtaskProgressFields(string $status, $completionRate, $existingCompletedAt = null, $requestCompletedAt = null): array
    {
        $normalizedRate = $completionRate !== null ? max(0, min(100, (float) $completionRate)) : null;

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
                'completion_rate' => 100,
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

        return [
            'status' => 'in_progress',
            'completion_rate' => $normalizedRate ?? 0,
            'completed_at' => null,
        ];
    }
}
