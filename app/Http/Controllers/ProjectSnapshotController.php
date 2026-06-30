<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectSnapshot;
use App\Models\Todo;
use App\Models\Subtask;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProjectSnapshotController extends Controller
{
    /**
     * Store a newly created snapshot in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'project_id' => ['required', 'exists:projects,id'],
                'week_ending' => ['required', 'date'],
                'overall_completion' => ['nullable', 'numeric', 'min:0', 'max:100'],
                'total_todos' => ['nullable', 'integer', 'min:0'],
                'completed_todos' => ['nullable', 'integer', 'min:0'],
                'in_progress_todos' => ['nullable', 'integer', 'min:0'],
                'pending_todos' => ['nullable', 'integer', 'min:0'],
                'todos_data' => ['nullable'],
                'notes' => ['nullable', 'string']
            ]);

            $project = Project::findOrFail($validated['project_id']);
            $userRole = $this->resolveUserRole($project);
            if (!in_array($userRole, ['lead', 'manager', 'member'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to create snapshots for this project.'
                ], 403);
            }

            $todosData = $request->input('todos_data', []);
            if (is_string($todosData)) {
                $decoded = json_decode($todosData, true);
                $todosData = json_last_error() === JSON_ERROR_NONE ? $decoded : [];
            }

            if (!is_array($todosData)) {
                $todosData = [];
            }

            $snapshotPayload = [
                'todos' => $todosData,
            ];

            $totalTodos = (int) ($validated['total_todos'] ?? count($todosData));
            $completedTodos = (int) ($validated['completed_todos'] ?? 0);
            $inProgressTodos = (int) ($validated['in_progress_todos'] ?? 0);
            $pendingTodos = (int) ($validated['pending_todos'] ?? max($totalTodos - ($completedTodos + $inProgressTodos), 0));

            $snapshot = DB::transaction(function () use ($validated, $snapshotPayload, $totalTodos, $completedTodos, $inProgressTodos, $pendingTodos) {
                return ProjectSnapshot::create([
                    'project_id' => $validated['project_id'],
                    'created_by' => Auth::id(),
                    'week_ending' => Carbon::parse($validated['week_ending'])->toDateString(),
                    'overall_completion' => (float) ($validated['overall_completion'] ?? 0),
                    'total_todos' => $totalTodos,
                    'completed_todos' => $completedTodos,
                    'in_progress_todos' => $inProgressTodos,
                    'pending_todos' => $pendingTodos,
                    'snapshot_data' => $snapshotPayload,
                    'notes' => $validated['notes'] ?? null,
                ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Snapshot created successfully.',
                'snapshot' => $snapshot->load('createdByUser')
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('STORE SNAPSHOT ERROR: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to create snapshot: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all snapshots for a project.
     */
    public function index(Project $project)
    {
        try {
            // Check if user has permission to view snapshots
            $userRole = $this->resolveUserRole($project);
            if (!in_array($userRole, ['lead', 'manager', 'member'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to view snapshots for this project.'
                ], 403);
            }

            $snapshots = ProjectSnapshot::where('project_id', $project->id)
                ->with('createdByUser')
                ->orderBy('week_ending', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'snapshots' => $snapshots
            ]);
        } catch (\Exception $e) {
            Log::error('INDEX SNAPSHOT ERROR: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load snapshots: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get a specific snapshot.
     */
    public function show(ProjectSnapshot $snapshot)
    {
        try {
            // Check if user has permission to view this snapshot
            $userRole = $this->resolveUserRole($snapshot->project);
            if (!in_array($userRole, ['lead', 'manager', 'member'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to view this snapshot.'
                ], 403);
            }

            return response()->json([
                'success' => true,
                'snapshot' => $snapshot->load('createdByUser', 'project')
            ]);
        } catch (\Exception $e) {
            Log::error('SHOW SNAPSHOT ERROR: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load snapshot details: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get the latest snapshot for a project.
     */
    public function latest(Project $project)
    {
        try {
            $latestSnapshot = ProjectSnapshot::where('project_id', $project->id)
                ->orderBy('week_ending', 'desc')
                ->first();

            return response()->json([
                'success' => true,
                'snapshot' => $latestSnapshot
            ]);
        } catch (\Exception $e) {
            Log::error('LATEST SNAPSHOT ERROR: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load latest snapshot: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a snapshot.
     */
    public function destroy(ProjectSnapshot $snapshot)
    {
        try {
            // Check if user has permission to delete (only owner or admin)
            $userRole = $this->resolveUserRole($snapshot->project);
            if (!in_array($userRole, ['lead', 'manager'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to delete this snapshot.'
                ], 403);
            }

            $snapshot->delete();

            return response()->json([
                'success' => true,
                'message' => 'Snapshot deleted successfully.'
            ]);

        } catch (\Exception $e) {
            Log::error('DELETE SNAPSHOT ERROR: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete snapshot: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get snapshots grouped by monthly weeks for a project.
     * This method calculates weeks based on the month (1st-7th = Week 1, 8th-14th = Week 2, etc.)
     */
    public function monthlySnapshots(Project $project)
    {
        try {
            $userRole = $this->resolveUserRole($project);
            if (!in_array($userRole, ['lead', 'manager', 'member'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to view snapshots for this project.'
                ], 403);
            }

            $month = request('month', date('Y-m'));
            $monthlyData = $this->generateMonthlySnapshotData($project, $month);

            return response()->json([
                'success' => true,
                'data' => $monthlyData
            ]);
        } catch (\Exception $e) {
            Log::error('MONTHLY SNAPSHOT ERROR: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load monthly snapshots: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate monthly snapshot data with weekly breakdown.
     * Weeks are calculated based on the month:
     * - Week 1: Days 1-7
     * - Week 2: Days 8-14
     * - Week 3: Days 15-21
     * - Week 4: Days 22-28
     * - Week 5: Days 29-end of month
     */
    private function generateMonthlySnapshotData(Project $project, string $yearMonth): array
    {
        [$year, $month] = explode('-', $yearMonth);
        $startDate = \Carbon\Carbon::createFromDate($year, $month, 1);
        $endDate = $startDate->copy()->endOfMonth();

        // Get all todos for the project
        $todos = $project->todos()->with(['statusHistory', 'assignedUsers'])->get();

        // Calculate week boundaries for the month
        $weeks = $this->calculateMonthlyWeeks($startDate, $endDate);

        $snapshotData = [];

        foreach ($weeks as $weekNumber => $weekRange) {
            $weekStart = $weekRange['start'];
            $weekEnd = $weekRange['end'];

            $weekTodos = [];

            foreach ($todos as $todo) {
                // Get the status at the end of this week
                $statusAtWeekEnd = $this->getStatusAtDate($todo, $weekEnd);

                // If no history exists, use the current status if the todo was created before the week end
                if ($statusAtWeekEnd === null && $todo->created_at <= $weekEnd) {
                    $statusAtWeekEnd = $todo->status;
                }

                // Skip todos that weren't created yet
                if ($statusAtWeekEnd === null) {
                    continue;
                }

                // Get completion rate at week end
                $completionRate = $this->getCompletionRateAtDate($todo, $weekEnd, $statusAtWeekEnd);

                $weekTodos[] = [
                    'id' => $todo->id,
                    'title' => $todo->title,
                    'status' => $statusAtWeekEnd,
                    'status_text' => $this->getStatusText($statusAtWeekEnd),
                    'completion_rate' => $completionRate,
                    'task_weight' => $todo->task_weight ?? 10,
                    'assigned_to' => $todo->assignedUsers->pluck('name')->join(', '),
                    'due_date' => $todo->due_date ? $todo->due_date->toDateString() : null,
                    'start_date' => $todo->start_date ? $todo->start_date->toDateString() : null,
                ];
            }

            // Calculate week statistics
            $totalTodos = count($weekTodos);
            $completedTodos = count(array_filter($weekTodos, fn($t) => $t['status'] === 'completed'));
            $inProgressTodos = count(array_filter($weekTodos, fn($t) => $t['status'] === 'in_progress'));
            $pendingTodos = count(array_filter($weekTodos, fn($t) => $t['status'] === 'pending'));
            $delayedTodos = count(array_filter($weekTodos, fn($t) => $t['status'] === 'delay'));

            // Calculate overall completion based on weighted completion
            $totalWeight = array_sum(array_column($weekTodos, 'task_weight'));
            $weightedCompletion = array_sum(array_map(fn($t) => $t['completion_rate'] * $t['task_weight'] / 100, $weekTodos));
            $overallCompletion = $totalWeight > 0 ? ($weightedCompletion / $totalWeight) * 100 : 0;

            $snapshotData[] = [
                'week_number' => $weekNumber,
                'week_label' => 'Week ' . $weekNumber,
                'start_date' => $weekStart->toDateString(),
                'end_date' => $weekEnd->toDateString(),
                'overall_completion' => round($overallCompletion, 2),
                'total_todos' => $totalTodos,
                'completed_todos' => $completedTodos,
                'in_progress_todos' => $inProgressTodos,
                'pending_todos' => $pendingTodos,
                'delayed_todos' => $delayedTodos,
                'todos' => $weekTodos,
            ];
        }

        return [
            'month' => $yearMonth,
            'month_name' => $startDate->format('F Y'),
            'weeks' => $snapshotData,
        ];
    }

    /**
     * Calculate week boundaries for a month.
     * Week 1: Days 1-7, Week 2: Days 8-14, etc.
     */
    private function calculateMonthlyWeeks(\Carbon\Carbon $startDate, \Carbon\Carbon $endDate): array
    {
        $weeks = [];
        $currentDay = 1;
        $weekNumber = 1;

        while ($currentDay <= $startDate->daysInMonth) {
            $weekStart = $startDate->copy()->setDay($currentDay);
            $weekEndDay = min($currentDay + 6, $startDate->daysInMonth);
            $weekEnd = $startDate->copy()->setDay($weekEndDay)->endOfDay();

            $weeks[$weekNumber] = [
                'start' => $weekStart->startOfDay(),
                'end' => $weekEnd,
            ];

            $currentDay += 7;
            $weekNumber++;
        }

        return $weeks;
    }

    /**
     * Get the status of a todo at a specific date from history.
     */
    private function getStatusAtDate($todo, \Carbon\Carbon $date): ?string
    {
        $history = $todo->statusHistory()
            ->where('changed_at', '<=', $date->endOfDay())
            ->orderBy('changed_at', 'desc')
            ->first();

        return $history ? $history->new_status : null;
    }

    /**
     * Get the completion rate at a specific date.
     */
    private function getCompletionRateAtDate($todo, \Carbon\Carbon $date, string $status): float
    {
        if ($status === 'completed') {
            return 100.00;
        }

        if ($status === 'pending') {
            return 0.00;
        }

        // For in_progress and delay, we'll use the current completion rate
        // In a more sophisticated system, you might want to track completion rate changes over time
        return $todo->completion_rate ?? 0.00;
    }

    /**
     * Get the display text for a status.
     */
    private function getStatusText(string $status): string
    {
        return match ($status) {
            'completed' => 'Complete',
            'in_progress' => 'In-progress',
            'delay' => 'Delay',
            'pending' => 'Pending',
            default => 'Unknown',
        };
    }

    private function resolveUserRole(Project $project): ?string
    {
        $user = Auth::user();

        // Privileged users can always view/manage snapshots
        if ($user->canViewAllSystemProjects()) {
            return 'manager';
        }

        // Division chiefs can access projects within their division
        if ($user->canViewDivisionProjects() && $project->user && $project->user->division_id === $user->division_id) {
            return 'manager';
        }

        // Section chiefs can access projects within their section
        if ($user->canViewSectionProjects()) {
            $memberSectionId = $project->members()
                ->whereHas('user', fn($q) => $q->where('section_id', $user->section_id))
                ->exists();
            if ($memberSectionId) {
                return 'member';
            }
        }

        return $project->members()
            ->where('user_id', $user->id)
            ->value('role');
    }
}
