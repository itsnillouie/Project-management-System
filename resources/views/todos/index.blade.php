@php use Illuminate\Support\Facades\Storage; @endphp
@extends('layouts/contentNavbarLayoutPMS')

@section('title', 'Todos - ' . $project->name . ' - Todo App')

@section('vendor-style')
    @vite('resources/assets/vendor/libs/apex-charts/apex-charts.scss')
@endsection

@section('vendor-script')
    @vite('resources/assets/vendor/libs/apex-charts/apexcharts.js')
@endsection

@section('page-script')
    @vite('resources/assets/js/dashboards-analytics.js')
    @vite('resources/js/todos.js')
@endsection

@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        #projectTodosCard .project-todos-title,
        #projectTodosCard .project-todos-summary {
            font-size: 1.25rem;
            line-height: 1.2;
            font-weight: 600;
        }

        #projectTodosCard .project-overall-strip {
            margin-top: 1rem;
            padding: 0.9rem 1.2rem;
            border: 1px solid #dfe3ef;
            border-radius: 0.75rem;
            background: #f5f6fa;
        }

        #projectTodosCard .project-overall-strip .strip-label {
            font-size: 0.85rem;
            line-height: 1.2;
            color: #7a8196;
            font-weight: 600;
            margin-bottom: 0.15rem;
        }

        #projectTodosCard .project-overall-strip .strip-value {
            font-size: 2rem;
            line-height: 1;
            font-weight: 700;
            margin: 0;
        }

        #projectTodosCard .project-overall-strip .strip-value-left {
            color: #5f66ff;
        }

        #projectTodosCard .project-overall-strip .strip-value-right {
            color: #19c2de;
        }

        #projectTodosCard .project-overall-strip .strip-subtext {
            font-size: 0.85rem;
            color: #7a8196;
            font-weight: 600;
        }

        #projectTodosCard .table-responsive {
            width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
        }

        #projectTodosCard #todosTable {
            width: 100%;
            margin-bottom: 0;
            table-layout: auto;
        }

        #projectTodosCard #todosTable th,
        #projectTodosCard #todosTable td {
            vertical-align: middle;
            padding: 0.7rem 0.65rem;
            font-size: 0.92rem;
        }

        #projectTodosCard #todosTable th {
            white-space: nowrap;
            font-weight: 700;
            text-align: center;
        }

        #projectTodosCard #todosTable td {
            white-space: nowrap;
        }

        #projectTodosCard #todosTable .todo-status-select {
            min-width: 120px;
        }

        #projectTodosCard #todosTable td:nth-child(2),
        #projectTodosCard #todosTable td:nth-child(4),
        #projectTodosCard #todosTable td:nth-child(5),
        #projectTodosCard #todosTable td:nth-child(9) {
            white-space: normal;
            overflow-wrap: anywhere;
        }

        @media (max-width: 1399.98px) {
            #projectTodosCard #todosTable th,
            #projectTodosCard #todosTable td {
                padding: 0.6rem 0.5rem;
                font-size: 0.86rem;
            }
        }

        @media (max-width: 1199.98px) {
            #projectTodosCard #todosTable {
                min-width: 1200px;
            }
        }

        @media (max-width: 991.98px) {
            #projectTodosCard #todosTable {
                min-width: 1050px;
            }
        }

        /* Snapshot table responsive styles - make it fit without horizontal scroll */
        .snapshot-week-section {
            overflow: hidden;
        }
        
        .snapshot-week-section .table-responsive {
            width: 100%;
            overflow-x: visible;
            overflow-y: visible;
        }

        .snapshot-week-section .snapshot-table {
            width: 100%;
            margin-bottom: 0;
            table-layout: fixed;
            background-color: #d7d7d9;
        }

        .snapshot-week-section .snapshot-table th,
        .snapshot-week-section .snapshot-table td {
            vertical-align: middle;
            padding: 0.7rem 0.5rem;
            font-size: 0.85rem;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .snapshot-week-section .snapshot-table th {
            font-weight: 700;
            text-align: center;
            background-color: #c7c7c9;
        }

        /* Set specific column widths to make everything fit */
        .snapshot-week-section .snapshot-table th:nth-child(1),
        .snapshot-week-section .snapshot-table td:nth-child(1) {
            width: 18%;
        }
        
        .snapshot-week-section .snapshot-table th:nth-child(2),
        .snapshot-week-section .snapshot-table td:nth-child(2) {
            width: 10%;
        }
        
        .snapshot-week-section .snapshot-table th:nth-child(3),
        .snapshot-week-section .snapshot-table td:nth-child(3) {
            width: 8%;
        }
        
        .snapshot-week-section .snapshot-table th:nth-child(4),
        .snapshot-week-section .snapshot-table td:nth-child(4) {
            width: 10%;
        }
        
        .snapshot-week-section .snapshot-table th:nth-child(5),
        .snapshot-week-section .snapshot-table td:nth-child(5) {
            width: 9%;
        }
        
        .snapshot-week-section .snapshot-table th:nth-child(6),
        .snapshot-week-section .snapshot-table td:nth-child(6) {
            width: 11%;
        }
        
        .snapshot-week-section .snapshot-table th:nth-child(7),
        .snapshot-week-section .snapshot-table td:nth-child(7) {
            width: 14%;
        }
        
        .snapshot-week-section .snapshot-table th:nth-child(8),
        .snapshot-week-section .snapshot-table td:nth-child(8) {
            width: 10%;
        }
        
        .snapshot-week-section .snapshot-table th:nth-child(9),
        .snapshot-week-section .snapshot-table td:nth-child(9) {
            width: 10%;
        }

        /* Allow text wrapping for longer content */
        .snapshot-week-section .snapshot-table td:nth-child(1),
        .snapshot-week-section .snapshot-table td:nth-child(7) {
            white-space: normal;
        }

        /* Make badges and status text fit */
        .snapshot-week-section .snapshot-table .badge {
            white-space: nowrap;
            display: inline-block;
        }

        /* Snapshots list table styling */
        #snapshotsList .table-responsive {
            overflow-x: auto;
            overflow-y: visible;
        }

        #snapshotsList .table {
            width: 100%;
            margin-bottom: 0;
            table-layout: auto;
            font-size: 0.9rem;
        }

        #snapshotsList .table th,
        #snapshotsList .table td {
            vertical-align: middle;
            padding: 0.75rem 0.6rem;
            border-bottom: 1px solid #dee2e6;
        }

        #snapshotsList .table th {
            font-weight: 600;
            text-align: center;
            background-color: #f8f9fa;
            white-space: nowrap;
            line-height: 1.3;
        }

        #snapshotsList .table td {
            text-align: center;
        }

        #snapshotsList .table td:nth-child(2),
        #snapshotsList .table td:nth-child(7) {
            text-align: left;
        }

        #snapshotsList .badge {
            display: inline-block;
            padding: 0.35em 0.65em;
            font-size: 0.85em;
            white-space: nowrap;
        }

        #snapshotsList .btn-sm {
            padding: 0.4rem 0.5rem;
            font-size: 0.8rem;
            margin: 0 2px;
        }

        #snapshotsList .d-flex.gap-1 {
            justify-content: center;
            gap: 0.3rem !important;
        }

        /* Mobile responsive layout for snapshot tables */
        @media (max-width: 767px) {
            .snapshot-week-section .snapshot-table {
                display: block;
                width: 100%;
            }
            
            .snapshot-week-section .snapshot-table thead {
                display: none;
            }
            
            .snapshot-week-section .snapshot-table tbody {
                display: block;
                width: 100%;
            }
            
            .snapshot-week-section .snapshot-table tr {
                display: block;
                margin-bottom: 1rem;
                border: 1px solid #e0e0e0;
                border-radius: 0.375rem;
                padding: 1rem;
                background-color: #fff;
            }
            
            .snapshot-week-section .snapshot-table td {
                display: block;
                width: 100%;
                padding: 0.5rem 0;
                border: none;
                text-align: left !important;
                margin-bottom: 0.5rem;
            }
            
            .snapshot-week-section .snapshot-table td::before {
                content: attr(data-label);
                font-weight: 700;
                color: #6c757d;
                display: block;
                margin-bottom: 0.25rem;
                font-size: 0.875rem;
                text-transform: uppercase;
                letter-spacing: 0.01em;
            }
            
            .snapshot-week-section .snapshot-table td:last-child {
                margin-bottom: 0;
            }
        }
    </style>
    
    @php
        // Calculate overall completion rate for the project
        $totalWeightedCompletion = 0;
        $totalWeight = 0;
        $todosList = [];
        foreach($todos as $todo) {
            $completionRate = $todo->effective_completion_rate ?? 0;
            $weight = $todo->task_weight ?? 10;
            $totalWeightedCompletion += ($completionRate * $weight / 100);
            $totalWeight += $weight;
            
            // Store todo data for the modal table
            $todosList[] = [
                'id' => $todo->id,
                'title' => $todo->title,
                'status' => $todo->status,
                'status_text' => $todo->status_text,
                'priority' => $todo->priority,
                'completion_rate' => $completionRate,
                'task_weight' => $weight,
                'weighted_completion' => ($completionRate * $weight / 100),
                'assigned_to' => $todo->assignedUsers->pluck('name')->implode(', '),
                'assigned_users' => $todo->assignedUsers->map(function ($user) {
                    return [
                        'id' => $user->id,
                        'name' => $user->name,
                    ];
                })->toArray(),
                'start_date' => $todo->start_date ? $todo->start_date->format('Y-m-d') : null,
                'due_date' => $todo->due_date ? $todo->due_date->format('M d, Y') : 'No due date',
                'completed_at' => $todo->completed_at ? $todo->completed_at->format('M d, Y') : '',
                'completed_at_raw' => $todo->completed_at ? $todo->completed_at->format('Y-m-d') : null,
                'created_at' => $todo->created_at->format('Y-m-d')
            ];
        }
        $overallCompletion = $totalWeight > 0 ? ($totalWeightedCompletion / $totalWeight) * 100 : 0;
        $todoStatusOptions = [
            'delay' => 'Delay',
            'pending' => 'Pending',
            'in_progress' => 'In-progress',
            'completed' => 'Complete',
        ];
        
        // Calculate stats for snapshot modal
        $totalTodos = $todos->count();
        $completedTodos = $todos->where('status', 'completed')->count();
        $inProgressTodos = $todos->where('status', 'in_progress')->count();
        $pendingTodos = $todos->where('status', 'pending')->count();
        $currentTotalWeight = $todos->sum('task_weight');
        $remainingWeight = 100 - $currentTotalWeight;
    @endphp
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            <div class="d-flex align-items-center">
                <i class="bx bx-check-circle me-2"></i>
                <div class="flex-grow-1">
                    {{ session('success') }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible" role="alert">
            <div class="d-flex align-items-center">
                <i class="bx bx-error-circle me-2"></i>
                <div class="flex-grow-1">
                    {{ session('error') }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    <!-- Project Header -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex align-items-start justify-content-between">
                <div class="flex-grow-1">
                    <!-- Project Name and Color -->
                    <div class="d-flex align-items-center mb-3">
                        <div class="d-flex align-items-center me-3">
                            <div class="rounded-circle me-2"
                                style="width: 20px; height: 20px; background-color: {{ $project->color }}; border: 2px solid #e9ecef;">
                            </div>
                            <h2 class="h4 mb-0 text-dark">{{ $project->name }}</h2>
                        </div>
                        @if($userRole)
                            <span
                                class="badge bg-label-{{ $userRole === 'owner' ? 'danger' : ($userRole === 'admin' ? 'primary' : 'warning') }} fs-6">
                                {{ ucfirst($userRole) }}
                            </span>
                        @endif
                    </div>

                    <!-- Project Description -->
                    @if($project->description)
                        <div class="mb-3">
                            <p class="text-muted mb-0">{{ $project->description }}</p>
                        </div>
                    @endif

                    <!-- Project Details Row -->
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <i class="bx bx-calendar text-primary me-2"></i>
                                <div>
                                    <small class="text-muted d-block">Start Date</small>
                                    <span
                                        class="fw-medium">{{ $project->start_date ? $project->start_date->format('M d, Y') : 'Not set' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <i class="bx bx-calendar-check text-primary me-2"></i>
                                <div>
                                    <small class="text-muted d-block">End Date</small>
                                    <span
                                        class="fw-medium">{{ $project->target_date ? $project->target_date->format('M d, Y') : 'Not set' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <i class="bx bx-trending-up text-primary me-2"></i>
                                <div>
                                    <small class="text-muted d-block">Progress</small>
                                    <span class="fw-medium projectProgressDisplay">{{ number_format($overallCompletion, 2) }}%</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <i class="bx bx-palette text-primary me-2"></i>
                                <div>
                                    <small class="text-muted d-block">Project Color</small>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded me-2"
                                            style="width: 16px; height: 16px; background-color: {{ $project->color }};">
                                        </div>
                                        <span class="fw-medium text-capitalize">{{ ucfirst($project->color) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- View Controls - Always Visible -->
    <div class="mb-6 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
            @if(auth()->user()->canPerformCRUD())
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTodoModal">
                <i class="bx bx-plus me-1"></i> Create New Todo
            </button>
            @if($userRole === 'member')
                <small class="text-muted">(Can only assign to yourself)</small>
            @endif
            @endif
        </div>

        <!-- Navigation Links - Right Side -->
        <div class="d-flex align-items-center gap-3">
            @if(auth()->user()->canPerformCRUD())
            <button type="button" class="btn btn-outline-info btn-sm" onclick="openSnapshotModal()">
                <i class="bx bx-camera me-1"></i>Take Week Snapshot
            </button>
            @endif
            @if($userRole === 'lead' || $userRole === 'manager')
                <button type="button" class="btn btn-outline-info btn-sm" onclick="loadSnapshots()" data-bs-toggle="modal" data-bs-target="#snapshotsListModal">
                    <i class="bx bx-show me-1"></i>View Snapshots
                </button>
            @endif
            <a href="{{ route('gantt-chart.show', $project) }}" class="btn btn-outline-success btn-sm">
                <i class="bx bx-bar-chart-alt-2 me-1"></i>View Gantt Chart
            </a>
            <a href="{{ request('from') === 'dashboard' ? route('dashboard-project-management') : route('projects.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bx bx-arrow-back me-1"></i>{{ request('from') === 'dashboard' ? 'Back to Dashboard' : 'Back to Projects' }}
            </a>
            @if(auth()->user()->canPerformCRUD() && ($userRole === 'admin' || $userRole === 'owner'))
                <a href="{{ route('project-members.index', $project) }}" class="btn btn-outline-primary btn-sm">
                    <i class="bx bx-group me-1"></i>Manage Members
                </a>
                <a href="{{ route('projects.edit', $project) }}" class="btn btn-outline-primary btn-sm">
                    <i class="bx bx-edit me-1"></i>Edit Project
                </a>
            @endif
        </div>
    </div>

    <!-- Snapshot Modal -->
    <div class="modal fade" id="snapshotModal" tabindex="-1" aria-labelledby="snapshotModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="snapshotModalLabel">Take Week Progress Snapshot</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info mb-4">
                        <div class="d-flex align-items-center">
                            <i class="bx bx-info-circle me-2 fs-4"></i>
                            <div>
                                <strong>Capture weekly progress</strong>
                                <p class="mb-0">This will create a snapshot of all todos with their current completion rates and task weights. This helps track project progress over time.</p>
                            </div>
                        </div>
                    </div>

                    <form id="snapshotForm">
                        @csrf
                        <input type="hidden" name="project_id" value="{{ $project->id }}">

                        <!-- Form Fields Section -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="snapshot_week_ending" class="form-label fw-bold">Current Date <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control" name="week_ending" id="snapshot_week_ending" required readonly>
                                <div class="form-text">Current date and time of snapshot creation</div>
                            </div>
                            <div class="col-md-6">
                                <label for="snapshot_notes" class="form-label fw-bold">Notes (Optional)</label>
                                <textarea class="form-control" name="notes" id="snapshot_notes" rows="2"
                                    placeholder="Add any notes about this week's progress..."></textarea>
                            </div>
                        </div>

                        <!-- Statistics Cards -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="card-title mb-0 text-white">Overall Completion</h6>
                                                <h2 class="mb-0" id="snapshotOverallCompletion">{{ number_format($overallCompletion, 2) }}%</h2>
                                            </div>
                                            <i class="bx bx-trending-up fs-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="card-title mb-0 text-white">Total Todos</h6>
                                                <h2 class="mb-0" id="snapshotTotalTodos">{{ $totalTodos }}</h2>
                                            </div>
                                            <i class="bx bx-list-ul fs-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="card-title mb-0 text-white">Completed</h6>
                                                <h2 class="mb-0" id="snapshotCompletedTodos">{{ $completedTodos }}</h2>
                                            </div>
                                            <i class="bx bx-check-circle fs-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="card-title mb-0 text-white">In Progress</h6>
                                                <h2 class="mb-0" id="snapshotInProgressTodos">{{ $inProgressTodos }}</h2>
                                            </div>
                                            <i class="bx bx-time fs-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mt-4">
                                <div class="card bg-secondary text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="card-title mb-0 text-white">Pending</h6>
                                                <h2 class="mb-0" id="snapshotPendingTodos">{{ $pendingTodos }}</h2>
                                            </div>
                                            <i class="bx bx-hourglass fs-1"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Current Todos Table -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0">Current Todos</h6>
                                <span class="badge bg-secondary">{{ count($todosList) }} Total</span>
                            </div>
                            @php
                                // Helper function to get week key from a date
                                function getWeekKeyFromDate($date) {
                                    if (!$date) return 'no-date';
                                    try {
                                        if (is_string($date)) {
                                            $date = \Carbon\Carbon::parse($date);
                                        }
                                        return $date->startOfWeek(\Carbon\Carbon::MONDAY)->format('Y-m-d');
                                    } catch (\Exception $e) {
                                        return 'no-date';
                                    }
                                }

                                $weeklySnapshotGroups = [];
                                foreach($todos as $todo) {
                                    // Use start_date for grouping (the week the todo is planned to start)
                                    // If no start_date, fall back to due_date
                                    $startWeekKey = getWeekKeyFromDate($todo->start_date ?? $todo->due_date);
                                    
                                    // Get the completion week (when the todo was actually completed)
                                    $completionWeekKey = getWeekKeyFromDate($todo->completed_at);
                                    
                                    if ($todo->status === 'completed' && $todo->completed_at) {
                                        // For completed todos:
                                        // 1. Always show in the completion week as "completed"
                                        if (!isset($weeklySnapshotGroups[$completionWeekKey])) {
                                            $weeklySnapshotGroups[$completionWeekKey] = [];
                                        }
                                        $weeklySnapshotGroups[$completionWeekKey][] = [
                                            'id' => $todo->id,
                                            'title' => $todo->title,
                                            'status' => 'completed',
                                            'status_text' => 'Complete',
                                            'priority' => $todo->priority,
                                            'completion_rate' => 100,
                                            'task_weight' => $todo->task_weight ?? 10,
                                            'weighted_completion' => ($todo->task_weight ?? 10),
                                            'assigned_to' => $todo->assignedUsers->pluck('name')->implode(', '),
                                            'due_date' => $todo->due_date ? $todo->due_date->format('M d, Y') : 'No due date',
                                            'completed_at' => $todo->completed_at ? $todo->completed_at->format('M d, Y') : '',
                                            'created_at' => $todo->created_at->format('Y-m-d')
                                        ];
                                        
                                        // 2. If completed in a different week than start date, also show in start week as "in_progress"
                                        if ($startWeekKey !== 'no-date' && $startWeekKey !== $completionWeekKey) {
                                            if (!isset($weeklySnapshotGroups[$startWeekKey])) {
                                                $weeklySnapshotGroups[$startWeekKey] = [];
                                            }
                                            $weeklySnapshotGroups[$startWeekKey][] = [
                                                'id' => $todo->id,
                                                'title' => $todo->title,
                                                'status' => 'in_progress',
                                                'status_text' => 'In-progress',
                                                'priority' => $todo->priority,
                                                'completion_rate' => $todo->effective_completion_rate ?? 0,
                                                'task_weight' => $todo->task_weight ?? 10,
                                                'weighted_completion' => (($todo->effective_completion_rate ?? 0) * ($todo->task_weight ?? 10) / 100),
                                                'assigned_to' => $todo->assignedUsers->pluck('name')->implode(', '),
                                                'due_date' => $todo->due_date ? $todo->due_date->format('M d, Y') : 'No due date',
                                                'completed_at' => '',
                                                'created_at' => $todo->created_at->format('Y-m-d')
                                            ];
                                        }
                                    } elseif ($todo->status === 'in_progress' || $todo->status === 'pending') {
                                        // For in-progress and pending todos, show in their start date week
                                        if ($startWeekKey !== 'no-date') {
                                            if (!isset($weeklySnapshotGroups[$startWeekKey])) {
                                                $weeklySnapshotGroups[$startWeekKey] = [];
                                            }
                                            $weeklySnapshotGroups[$startWeekKey][] = [
                                                'id' => $todo->id,
                                                'title' => $todo->title,
                                                'status' => $todo->status,
                                                'status_text' => $todo->status_text,
                                                'priority' => $todo->priority,
                                                'completion_rate' => $todo->effective_completion_rate ?? 0,
                                                'task_weight' => $todo->task_weight ?? 10,
                                                'weighted_completion' => (($todo->effective_completion_rate ?? 0) * ($todo->task_weight ?? 10) / 100),
                                                'assigned_to' => $todo->assignedUsers->pluck('name')->implode(', '),
                                                'due_date' => $todo->due_date ? $todo->due_date->format('M d, Y') : 'No due date',
                                                'completed_at' => '',
                                                'created_at' => $todo->created_at->format('Y-m-d')
                                            ];
                                        } else {
                                            // Fallback to no-date group if no due date
                                            if (!isset($weeklySnapshotGroups['no-date'])) {
                                                $weeklySnapshotGroups['no-date'] = [];
                                            }
                                            $weeklySnapshotGroups['no-date'][] = [
                                                'id' => $todo->id,
                                                'title' => $todo->title,
                                                'status' => $todo->status,
                                                'status_text' => $todo->status_text,
                                                'priority' => $todo->priority,
                                                'completion_rate' => $todo->effective_completion_rate ?? 0,
                                                'task_weight' => $todo->task_weight ?? 10,
                                                'weighted_completion' => (($todo->effective_completion_rate ?? 0) * ($todo->task_weight ?? 10) / 100),
                                                'assigned_to' => $todo->assignedUsers->pluck('name')->implode(', '),
                                                'due_date' => $todo->due_date ? $todo->due_date->format('M d, Y') : 'No due date',
                                                'completed_at' => '',
                                                'created_at' => $todo->created_at->format('Y-m-d')
                                            ];
                                        }
                                    } else {
                                        // For todos with no status or other statuses
                                        if (!isset($weeklySnapshotGroups['no-date'])) {
                                            $weeklySnapshotGroups['no-date'] = [];
                                        }
                                        $weeklySnapshotGroups['no-date'][] = [
                                            'id' => $todo->id,
                                            'title' => $todo->title,
                                            'status' => $todo->status,
                                            'status_text' => $todo->status_text,
                                            'priority' => $todo->priority,
                                            'completion_rate' => $todo->effective_completion_rate ?? 0,
                                            'task_weight' => $todo->task_weight ?? 10,
                                            'weighted_completion' => (($todo->effective_completion_rate ?? 0) * ($todo->task_weight ?? 10) / 100),
                                            'assigned_to' => $todo->assignedUsers->pluck('name')->implode(', '),
                                            'due_date' => $todo->due_date ? $todo->due_date->format('M d, Y') : 'No due date',
                                            'completed_at' => '',
                                            'created_at' => $todo->created_at->format('Y-m-d')
                                        ];
                                    }
                                }

                                $dateWeekKeys = array_filter(array_keys($weeklySnapshotGroups), fn($k) => $k !== 'no-date');
                                sort($dateWeekKeys);
                                $sortedWeekKeys = $dateWeekKeys;
                                if (isset($weeklySnapshotGroups['no-date'])) {
                                    $sortedWeekKeys[] = 'no-date';
                                }
                            @endphp

                            <div class="snapshot-week-list" id="snapshotTodosTableBody" style="max-height: 400px; overflow-y: auto;">
                                @foreach($sortedWeekKeys as $index => $weekKey)
                                    @php
                                        $weekLabel = 'Week ' . ($index + 1);
                                        $collapseId = 'snapshotWeekSection' . ($index + 1);
                                        $isNoDate = $weekKey === 'no-date';
                                    @endphp
                                    <div class="snapshot-week-section mb-2 border rounded overflow-hidden" data-week-key="{{ $weekKey }}">
                                        <div class="d-flex align-items-center justify-content-between px-3 py-2" style="background-color: #c7c7c9; color: #111;">
                                            <button type="button"
                                                    class="btn btn-link text-start text-decoration-none d-flex align-items-center p-0 snapshot-week-toggle"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#{{ $collapseId }}"
                                                    aria-expanded="true"
                                                    aria-controls="{{ $collapseId }}"
                                                    style="color: #111;">
                                                <span class="fw-bold">{{ $weekLabel }}@if($isNoDate) <small class="ms-2 text-muted">(No completion date)</small>@endif</span>
                                                <i class="bx bx-chevron-down fs-5 ms-2"></i>
                                            </button>
                                            <button type="button"
                                                    class="btn btn-sm btn-info"
                                                    onclick="takeWeekSnapshot('{{ $weekKey }}', '{{ $weekLabel }}', this)">
                                                <i class="bx bx-camera me-1"></i>Take Snapshot
                                            </button>
                                        </div>

                                        <div class="collapse show" id="{{ $collapseId }}">
                                            <div class="table-responsive">
                                                <table class="table table-sm mb-0 snapshot-table">
                                                    <thead>
                                                        <tr>
                                                            <th>Title</th>
                                                            <th>Status</th>
                                                            <th>Priority</th>
                                                            <th>Completion Rate</th>
                                                            <th>Task Weight</th>
                                                            <th>Weighted Completion</th>
                                                            <th>Assigned To</th>
                                                            <th>Due Date</th>
                                                            <th>Completion Date</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($weeklySnapshotGroups[$weekKey] as $todo)
                                                            <tr data-todo-id="{{ $todo['id'] }}">
                                                                <td class="fw-medium">{{ $todo['title'] }}</td>
                                                                <td>
                                                                    <span class="badge
                                                                        @if($todo['status'] === 'completed') bg-label-success
                                                                        @elseif($todo['status'] === 'in_progress') bg-label-primary
                                                                        @else bg-label-warning
                                                                        @endif">
                                                                        {{ $todo['status_text'] }}
                                                                    </span>
                                                                </td>
                                                                <td>
                                                                    <span class="badge
                                                                        @if($todo['priority'] === 'high') bg-label-danger
                                                                        @elseif($todo['priority'] === 'medium') bg-label-warning
                                                                        @else bg-label-success
                                                                        @endif">
                                                                        {{ ucfirst($todo['priority']) }}
                                                                    </span>
                                                                </td>
                                                                <td class="text-center">{{ number_format($todo['completion_rate'], 2) }}%</td>
                                                                <td class="text-center">{{ number_format($todo['task_weight'], 2) }}%</td>
                                                                <td class="text-center fw-bold">{{ number_format($todo['weighted_completion'], 2) }}%</td>
                                                                <td>{{ $todo['assigned_to'] ?: 'Not assigned' }}</td>
                                                                <td>{{ $todo['due_date'] }}</td>
                                                                <td>{{ $todo['completed_at'] ?: 'Not completed' }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @if(count($todosList) == 0)
                                <div class="text-center py-4">
                                    <p class="text-muted mb-0">No todos found for this project.</p>
                                </div>
                            @endif
                        </div>

                        <div class="alert alert-warning" id="snapshotWarning" style="display: none;">
                            <i class="bx bx-error-circle me-2"></i>
                            <span id="snapshotWarningMessage"></span>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Exit</button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Snapshots Modal -->
    <div class="modal fade" id="snapshotsListModal" tabindex="-1" aria-labelledby="snapshotsListModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="snapshotsListModalLabel">Weekly Progress Snapshots</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="snapshotsList">
                        <div class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Loading snapshots...</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info" id="compareSnapshotsBtn" onclick="compareSelectedSnapshots()" disabled>
                        <i class="bx bx-git-compare me-1"></i>Compare Snapshots
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Snapshot Details Modal -->
    <div class="modal fade" id="snapshotDetailsModal" tabindex="-1" aria-labelledby="snapshotDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="snapshotDetailsModalLabel">Snapshot Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="snapshotDetailsContent">
                    <!-- Content will be loaded dynamically -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="snapshotComparisonModal" tabindex="-1" aria-labelledby="snapshotComparisonModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="snapshotComparisonModalLabel">Compare Snapshots</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="snapshotComparisonContent">
                    <div class="text-center py-4 text-muted">Select two snapshots to compare.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="card" id="projectTodosCard">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title project-todos-title m-0 me-2">Project Todos</h5>
        </div>
        <div class="card-body">
            @if($userRole === 'member')
                <div class="alert alert-info alert-dismissible" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="bx bx-info-circle me-2"></i>
                        <div class="flex-grow-1">
                            <strong>Member View:</strong> You can see tasks assigned to you and tasks you created.
                            Contact a project admin or owner to request access to all project tasks.
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            @endif

            @if($todos->count() > 0)
                <div class="table-responsive mb-3">
                    <table id="todosTable" class="table table-striped table-hover">
                        <thead class="table-light">
                                <th class="text-center">Status</th>
                                <th>Title</th>
                                <th class="text-center">Priority</th>
                                <th class="text-center">Activity</th>
                                <th>Assigned To</th>
                                <th>Due Date</th>
                                <th class="text-center">Progress</th>
                                <th class="text-center">Weight</th>
                                <th class="text-center">Subtasks</th>
                                <th class="text-center">Actions</th>
                        </thead>
                        <tbody>
                            @foreach($todos as $todo)
                                <tr data-todo-id="{{ $todo->id }}" data-due-date="{{ $todo->due_date ? $todo->due_date->format('Y-m-d') : '' }}">
                                    <td class="text-center" data-label="Status">
                                        {{-- Read-only status badge (status is editable only inside Edit Todo modal) --}}
                                        <span class="badge
                                            @if($todo->status === 'completed') bg-label-success
                                            @elseif($todo->status === 'in_progress') bg-label-primary
                                            @elseif($todo->status === 'delay') bg-label-danger
                                            @else bg-label-warning
                                            @endif">
                                            @if($todo->status === 'completed') Complete
                                            @elseif($todo->status === 'in_progress') In-progress
                                            @elseif($todo->status === 'delay') Delay
                                            @else Pending
                                            @endif
                                        </span>
                                        {{-- Hidden form kept for JS compatibility (handleTodoStatusChange / refreshTodoRow) --}}
                                        <form action="{{ route('todos.toggle', $todo) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('PUT')
                                            <select name="status"
                                                class="form-select form-select-sm fw-semibold todo-status-select @if($todo->status === 'completed') border-success text-success @elseif($todo->status === 'in_progress') border-primary text-primary @elseif($todo->status === 'delay') border-danger text-danger @else border-warning text-warning @endif"
                                                style="min-width: 135px;"
                                                onchange="handleTodoStatusChange(this)"
                                                @if(!auth()->user()->canPerformCRUD()) disabled @endif>
                                                @foreach($todoStatusOptions as $statusValue => $statusLabel)
                                                    <option value="{{ $statusValue }}" @selected($todo->status === $statusValue)>{{ $statusLabel }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </td>
                                    <td data-label="Title">
                                        <div class="fw-medium {{ $todo->status === 'completed' ? 'text-decoration-line-through text-muted' : '' }}">
                                            {{ $todo->title }}
                                        </div>
                                        @if($todo->description)
                                            <div class="text-muted small text-truncate" style="max-width: 200px;">
                                                {{ $todo->description }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-center" data-label="Priority">
                                        <span class="badge 
                                            @if($todo->priority === 'high') bg-label-danger
                                            @elseif($todo->priority === 'medium') bg-label-warning
                                            @else bg-label-success
                                            @endif">
                                            {{ ucfirst($todo->priority) }}
                                        </span>
                                    </td>
                                    <td class="text-center" data-label="Activity">
                                        @if($todo->projectActivity)
                                            <span class="badge bg-label-info">
                                                {{ $todo->projectActivity->code }}
                                            </span>
                                            <div class="small text-muted mt-1">
                                                {{ $todo->projectActivity->name }}
                                            </div>
                                        @else
                                            <span class="text-muted small">Not set</span>
                                        @endif
                                    </td>
                                    <td data-label="Assigned To">
                                        @if($todo->assignedUsers && $todo->assignedUsers->count() > 0)
                                            @foreach($todo->assignedUsers as $assignedUser)
                                                <span class="badge bg-label-primary me-1 mb-1">
                                                    <i class="bx bx-user me-1"></i>{{ $assignedUser->name }}
                                                </span>
                                            @endforeach
                                        @else
                                            <span class="text-muted small">Not assigned</span>
                                        @endif
                                    </td>
                                    <td data-label="Due Date">
                                        @if($todo->due_date)
                                            <span class="small">{{ $todo->due_date->format('M d, Y') }}</span>
                                            @if($todo->due_date->isPast() && !$todo->completed)
                                                <span class="badge bg-label-danger ms-1">Overdue</span>
                                            @endif
                                        @else
                                            <span class="text-muted small">No due date</span>
                                        @endif
                                    </td>
                                    <td class="text-center" data-label="Progress">
                                        <span class="fw-medium {{ $todo->status === 'completed' ? 'text-success' : 'text-muted' }}">
                                            {{ $todo->effective_completion_rate }}%
                                        </span>
                                    </td>
                                    <td class="text-center" data-label="Weight">
                                        <span class="fw-medium text-muted">{{ number_format($todo->task_weight ?? 10, 2) }}</span>
                                    </td>
                                    <td class="text-center" data-label="Subtasks">
                                        <span class="badge bg-secondary">{{ $todo->subtasks_count ?? 0 }}</span>
                                    </td>
                                    <td class="text-center" data-label="Actions">
                                        <div class="dropdown d-inline-block">
                                            <button class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center"
                                                type="button"
                                                id="todoActionsDropdown{{ $todo->id }}"
                                                data-bs-toggle="dropdown"
                                                aria-expanded="false"
                                                title="Actions">
                                                <i class="bx bx-menu me-1"></i>
                                                <i class="bx bx-chevron-down"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="todoActionsDropdown{{ $todo->id }}">
                                                <li>
                                                    <button type="button"
                                                        class="dropdown-item"
                                                        onclick="openViewModal({{ $todo->id }}, '{{ addslashes($todo->title) }}', '{{ addslashes($todo->description ?? '') }}', '{{ $todo->priority }}', '{{ $todo->due_date ? $todo->due_date->format('Y-m-d') : '' }}', '{{ $todo->status }}', '{{ $todo->created_at->format('M d, Y') }}', '{{ json_encode($todo->assignedUsers->pluck('id')) }}')">
                                                        <i class="bx bx-show me-2"></i>View
                                                    </button>
                                                </li>

                                                @if(auth()->user()->canPerformCRUD() && ($userRole === 'admin' || $userRole === 'owner' || $todo->assigned_to == Auth::id() || $todo->assignedUsers->contains('id', Auth::id()) || $todo->user_id == Auth::id()))
                                                    <li>
                                                        <button type="button"
                                                            class="dropdown-item"
                                                            onclick="openEditModal({{ $todo->id }}, '{{ addslashes($todo->title) }}', '{{ addslashes($todo->description ?? '') }}', '{{ $todo->priority }}', '{{ $todo->due_date ? $todo->due_date->format('Y-m-d') : '' }}', {{ json_encode($todo->assignedUsers->pluck('id')) }}, '{{ $todo->completion_rate ?? 0 }}', '{{ $todo->task_weight ?? 10 }}', '{{ $todo->project_activity_id ?? '' }}', '{{ $todo->start_date ? $todo->start_date->format('Y-m-d') : '' }}', '{{ $todo->status }}', '{{ $todo->completed_at ? $todo->completed_at->format('Y-m-d') : '' }}')">
                                                            <i class="bx bx-edit me-2"></i>Edit
                                                        </button>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <form action="{{ route('todos.destroy', $todo) }}" method="POST"
                                                            onsubmit="return confirm('Are you sure you want to delete this todo?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger">
                                                                <i class="bx bx-trash me-2"></i>Delete
                                                            </button>
                                                        </form>
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Overall Project Strip -->
                    <div class="project-overall-strip">
                        <div class="row align-items-center g-3">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bx bx-trending-up fs-4" style="color:#8c92ff;"></i>
                                    <div>
                                        <div class="strip-label">Overall Project Completion</div>
                                        <p class="strip-value strip-value-left" id="overallCompletionRate">{{ number_format($overallCompletion, 2) }}%</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center justify-content-md-end gap-2 text-md-end">
                                    <i class="bx bx-time-five fs-4" style="color:#19c2de;"></i>
                                    <div class="text-end">
                                        <div class="strip-label">Total Weight</div>
                                        <p class="strip-value strip-value-right mb-1" id="projectTodosTotalWeight">{{ number_format($todos->sum('task_weight') ?? 0, 2) }}%</p>
                                        <div class="strip-subtext">Remaining: <span id="projectTodosRemainingWeight">{{ number_format(100 - ($todos->sum('task_weight') ?? 0), 2) }}%</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            @else
                <div class="text-center py-12">
                    <i class="bx bx-clipboard text-muted" style="font-size: 3rem;"></i>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No todos</h3>
                    <p class="mt-1 text-sm text-gray-500">Get started by creating a new todo.</p>
                    <div class="mt-6">
                      
                        @if($userRole === 'member')
                            <p class="mt-2 text-xs text-gray-500">Note: As a member, you can only assign todos to yourself.</p>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Create Todo Modal -->
    <div class="modal fade" id="createTodoModal" tabindex="-1" aria-labelledby="createTodoModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createTodoModalLabel">Create New Todo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('todos.store') }}" method="POST" onsubmit="handleCreateSubmit(event)">
                        @csrf
                        <input type="hidden" name="project_id" value="{{ $project->id }}">

                        <div class="mb-3">
                            <label for="project_activity_id" class="form-label text-dark">Project Activity</label>
                            <select class="form-select text-dark @error('project_activity_id') is-invalid @enderror"
                                name="project_activity_id" id="project_activity_id">
                                <option value="">Select Project Activity</option>
                                @foreach($projectActivities as $activity)
                                    <option value="{{ $activity->id }}" {{ old('project_activity_id') == $activity->id ? 'selected' : '' }}>
                                        {{ $activity->name }} ({{ $activity->code }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text" id="activityWeightDisplay"></div>
                            @error('project_activity_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="title" class="form-label text-dark">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control text-dark @error('title') is-invalid @enderror"
                                name="title" id="title" value="{{ old('title') }}" required
                                placeholder="Enter todo title" />
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label text-dark">Description</label>
                            <textarea class="form-control text-dark @error('description') is-invalid @enderror"
                                name="description" id="description" rows="3"
                                placeholder="Enter todo description (optional)">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="start_date" class="form-label text-dark">Start Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control text-dark @error('start_date') is-invalid @enderror"
                                    name="start_date" id="start_date" value="{{ old('start_date', date('Y-m-d')) }}" required min="{{ date('Y-m-d') }}" />
                                <div class="form-text text-muted">Required field - cannot be in the past</div>
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="due_date" class="form-label text-dark">Due Date</label>
                                <input type="date" class="form-control text-dark @error('due_date') is-invalid @enderror"
                                    name="due_date" id="due_date" value="{{ old('due_date') }}" />
                                <div class="form-text text-muted">Optional field</div>
                                @error('due_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="priority" class="form-label text-dark">Priority</label>
                                <select class="form-select text-dark @error('priority') is-invalid @enderror"
                                    name="priority" id="priority">
                                    <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                    <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                                </select>
                                @error('priority')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="completion_rate" class="form-label text-dark">Completion Rate (%)</label>
                                <input type="number"
                                    class="form-control text-dark @error('completion_rate') is-invalid @enderror"
                                    name="completion_rate" id="completion_rate" min="0" max="100" step="0.01"
                                    value="{{ old('completion_rate', 0) }}" placeholder="0" disabled />
                                <div class="form-text text-muted">Default: 0% (Pending), 0-100% (In Progress), 100%
                                    (Completed)</div>
                                @error('completion_rate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="task_weight" class="form-label text-dark">Task Weight (%)</label>
                                <input type="number"
                                    class="form-control text-dark @error('task_weight') is-invalid @enderror"
                                    name="task_weight" id="task_weight" min="0" max="100" step="0.01"
                                    value="{{ old('task_weight', 10) }}" placeholder="10"
                                    onchange="validateTaskWeight(this.value)" />
                                <div class="form-text text-muted">Enter task weight percentage (0-100)</div>
                                <div class="form-text text-info" id="taskWeightInfo">
                                    @php
                                        $currentTotalWeight = $todos->sum('task_weight');
                                        $remainingWeight = 100 - $currentTotalWeight;
                                    @endphp
                                    Current total: {{ $currentTotalWeight }}% | Remaining: {{ $remainingWeight }}%
                                </div>
                                <div class="form-text text-danger hidden" id="taskWeightError"></div>
                                @error('task_weight')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>


                        <div class="mb-3">
                            <label for="remarks" class="form-label text-dark">Remarks</label>
                            <textarea class="form-control text-dark @error('remarks') is-invalid @enderror"
                                name="remarks" id="remarks" rows="2"
                                placeholder="Enter additional remarks or notes (optional)">{{ old('remarks') }}</textarea>
                            @error('remarks')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="assigned_to" class="form-label">Assigned To</label>
                            <select class="form-select @error('assigned_to') is-invalid @enderror" name="assigned_to[]"
                                id="assigned_to" multiple>
                                 @foreach($assignableUsers as $user)
                                     <option value="{{ $user->id }}" {{ in_array($user->id, old('assigned_to', [])) ? 'selected' : '' }}>
                                         {{ $user->name }}{{ $user->designation ? ' (' . $user->designation . ')' : '' }}
                                     </option>
                                @endforeach
                            </select>
                            <div class="form-text">Hold Ctrl/Cmd to select multiple users. Only project members can be
                                assigned to todos.</div>
                            @if($userRole === 'member')
                                <div class="form-text text-warning">?? As a member, you can only assign todos to yourself.</div>
                            @endif
                            @error('assigned_to')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="createTodoBtn" onclick="handleCreateTodoClick()">Create Todo</button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Todo Modal -->
    <div class="modal fade" id="viewTodoModal" tabindex="-1" aria-labelledby="viewTodoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewTodoModalLabel">View Todo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Todo Details -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <span class="text-muted small">Title:</span>
                                <p class="mb-0 fw-medium" id="viewTitle"></p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <span class="text-muted small">Description:</span>
                                <p class="mb-0" id="viewDescription"></p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <span class="text-muted small">Priority:</span>
                                <p class="mb-0" id="viewPriority"></p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <span class="text-muted small">Status:</span>
                                <p class="mb-0" id="viewStatus"></p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <span class="text-muted small">Due Date:</span>
                                <p class="mb-0" id="viewDueDate"></p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <span class="text-muted small">Assigned To:</span>
                                <p class="mb-0" id="viewAssignedTo"></p>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="p-3 bg-light rounded">
                                <span class="text-muted small">Created:</span>
                                <p class="mb-0" id="viewCreated"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Todo Modal -->
    <div class="modal fade" id="editTodoModal" tabindex="-1" aria-labelledby="editTodoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editTodoModalLabel">Edit Todo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editTodoForm" method="POST" onsubmit="handleEditSubmit(event)">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="edit_project_activity_id" class="form-label text-dark">Project Activity</label>
                            <select class="form-select text-dark @error('project_activity_id') is-invalid @enderror"
                                name="project_activity_id" id="edit_project_activity_id">
                                <option value="">Select Project Activity</option>
                                @foreach($projectActivities as $activity)
                                    <option value="{{ $activity->id }}" {{ old('project_activity_id') == $activity->id ? 'selected' : '' }}>
                                        {{ $activity->name }} ({{ $activity->code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('project_activity_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="edit_title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="title" id="edit_title" required />
                        </div>

                        <div class="mb-3">
                            <label for="edit_description" class="form-label">Description</label>
                            <textarea class="form-control" name="description" id="edit_description" rows="3"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="edit_start_date" class="form-label">Start Date</label>
                                <input type="date" class="form-control" name="start_date" id="edit_start_date" />
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="edit_due_date" class="form-label">Due Date</label>
                                <input type="date" class="form-control" name="due_date" id="edit_due_date" />
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="edit_priority" class="form-label">Priority</label>
                                <select class="form-select" name="priority" id="edit_priority">
                                    <option value="low">Low</option>
                                    <option value="medium">Medium</option>
                                    <option value="high">High</option>
                                </select>
                            </div>
                        </div>

                        {{-- Status and Completion Date row (editable here only) --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_status" class="form-label">Status</label>
                                <select class="form-select" name="status" id="edit_status" onchange="handleEditTodoStatusChange()">
                                    <option value="pending">Pending</option>
                                    <option value="in_progress">In Progress</option>
                                    <option value="delay">Delay</option>
                                    <option value="completed">Completed</option>
                                </select>
                                <div class="form-text">Status can only be changed here in the Edit form.</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit_completed_at" class="form-label">Completion Date</label>
                                <input type="date" class="form-control" name="completed_at" id="edit_completed_at" />
                                <div class="form-text">Set when the todo was completed. Auto-filled when status is "Completed".</div>
                                <div id="edit_current_completion_date_display" class="mt-1" style="display:none;">
                                    <span class="badge bg-label-success"><i class="bx bx-check me-1"></i>Completed: <span id="edit_current_completion_date_text"></span></span>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_completion_rate" class="form-label">Completion Rate (%)</label>
                                <input type="number" class="form-control" name="completion_rate"
                                    id="edit_completion_rate" min="0" max="100" step="0.01" placeholder="0" disabled />
                                <div class="form-text">Only editable when status is "In Progress"</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit_task_weight" class="form-label">Task Weight (%)</label>
                                <input type="number" class="form-control" name="task_weight" id="edit_task_weight" min="0"
                                    max="100" step="0.01" placeholder="10" onchange="validateEditTaskWeight(this.value)" />
                                <div class="form-text">Enter task weight percentage (0-100)</div>
                                <div class="form-text text-info" id="editTaskWeightInfo">
                                    @php
                                        $currentTotalWeight = $todos->sum('task_weight');
                                        $remainingWeight = 100 - $currentTotalWeight;
                                    @endphp
                                    Current total: {{ $currentTotalWeight }}% | Remaining: {{ $remainingWeight }}%
                                </div>
                                <div class="form-text text-danger hidden" id="editTaskWeightError"></div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="edit_remarks" class="form-label">Remarks</label>
                            <textarea class="form-control" name="remarks" id="edit_remarks" rows="2" placeholder="Enter additional remarks or notes (optional)"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="edit_assigned_to" class="form-label">Assigned To</label>
                            <select class="form-select" name="assigned_to[]" id="edit_assigned_to" multiple>
                                @foreach($assignableUsers as $user)
                                    <option value="{{ $user->id }}">
                                        {{ $user->name }}{{ $user->designation ? ' (' . $user->designation . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <div class="form-text">Hold Ctrl/Cmd to select multiple users. Only project members can be
                                    assigned to todos.</div>
                                @if(auth()->user()->canPerformCRUD())
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="openCreateSubtaskModal()">
                                    <i class="bx bx-plus me-1"></i> Add Subtask
                                </button>
                                @endif
                            </div>
                            @if($userRole === 'member')
                                <div class="form-text text-warning">?? As a member, you can only assign todos to yourself.</div>
                            @endif
                        </div>

                        <div class="mb-4" id="editSubtasksSection">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">Subtasks Checklist</h6>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-secondary" id="subtasksWeightTotalBadge">Total Weight: 0%</span>
                                    <span class="badge bg-info" id="subtasksProgressBadge">0%</span>
                                </div>
                            </div>
                            <div class="progress mb-3" style="height: 25px;">
                                <div class="progress-bar bg-success" id="subtasksProgressBar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                    <span id="subtasksProgressText" class="small fw-bold text-white">0 / 0 completed</span>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-sm table-striped" id="editTodoSubtasksTable">
                                    <thead>
                                        <tr>
                                            <th scope="col" style="width: 40px;">
                                                <input type="checkbox" id="selectAllSubtasks" onchange="toggleAllSubtasks()" />
                                            </th>
                                            <th scope="col">Title</th>
                                            <th scope="col">Priority</th>
                                            <th scope="col">Start Date</th>
                                            <th scope="col">Completion</th>
                                            <th scope="col">Task Weight</th>
                                            <th scope="col">Assigned To</th>
                                            <th scope="col">Due Date</th>
                                            <th scope="col" class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="9" class="text-center text-muted py-3">No subtasks added yet.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary"
                        onclick="document.querySelector('#editTodoForm').submit()">Update Todo</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Completion Modal for List View -->
    <div class="modal fade" id="completionModal" tabindex="-1" aria-labelledby="completionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="completionModalLabel">Complete Task</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="completionForm" onsubmit="handleCompletionSubmit(event)" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="completion_todo_id" name="todo_id">

                        <div class="alert alert-info mb-4">
                            <div class="d-flex align-items-center">
                                <i class="bx bx-info-circle me-2"></i>
                                <div>
                                    <strong>Task:</strong> <span id="completionTaskTitle" class="fw-medium"></span>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="completion_remarks" class="form-label">Completion Remarks <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control" name="remarks" id="completion_remarks" rows="4" required
                                placeholder="Describe what was completed, any challenges faced, or additional notes..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="completion_image" class="form-label">Upload Evidence Photo</label>
                            <input type="file" class="form-control" name="completion_image" id="completion_image"
                                accept="image/*"
                                onchange="if(this.files[0]) { clearImageErrors(); validateImageFile(this.files[0]); }">
                            <div class="form-text">Upload a photo as proof of completion (JPEG, PNG, JPG, GIF, max 2MB)
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" onclick="closeCompletionModal()">Cancel</button>
                    <button type="button" class="btn btn-success"
                        onclick="document.querySelector('#completionForm').submit()">
                        <i class="bx bx-check me-1"></i>Mark as Completed
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Subtask Modal -->
    <div class="modal fade" id="createSubtaskModal" tabindex="-1" aria-labelledby="createSubtaskModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createSubtaskModalLabel">Add a Subtask</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="createSubtaskForm" method="POST" action="{{ route('subtasks.store') }}" onsubmit="handleCreateSubtaskSubmit(event)">
                        @csrf
                        <input type="hidden" name="todo_id" id="subtask_todo_id" value="">

                        <div class="mb-3">
                            <label for="subtask_title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="title" id="subtask_title" required placeholder="Enter subtask title" />
                        </div>

                        <div class="mb-3">
                            <label for="subtask_description" class="form-label">Description</label>
                            <textarea class="form-control" name="description" id="subtask_description" rows="3" placeholder="Enter subtask description (optional)"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="subtask_priority" class="form-label">Priority</label>
                                <select class="form-select" name="priority" id="subtask_priority">
                                    <option value="low">Low</option>
                                    <option value="medium" selected>Medium</option>
                                    <option value="high">High</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="subtask_due_date" class="form-label">Due Date</label>
                                <input type="date" class="form-control" name="due_date" id="subtask_due_date" />
                            </div>
                        </div>

                        {{-- Status and Start Date (start_date is constrained to parent todo's month period by JS) --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="subtask_status" class="form-label">Status</label>
                                <select class="form-select" name="status" id="subtask_status" onchange="handleCreateSubtaskStatusChange()">
                                    <option value="pending" selected>Pending</option>
                                    <option value="in_progress">In Progress</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="subtask_start_date" class="form-label">Start Date</label>
                                <input type="date" class="form-control" name="start_date" id="subtask_start_date" />
                                <div class="form-text">Must fall within the parent todo's date period.</div>
                            </div>
                        </div>

                        {{-- Completion Rate (enabled only when status is In Progress) --}}
                        <div class="mb-3">
                            <label for="subtask_completion_rate" class="form-label">Completion Rate (%)</label>
                            <input type="number" class="form-control" name="completion_rate" id="subtask_completion_rate"
                                min="0" max="100" step="1" value="0" disabled />
                            <div class="form-text">Default: 0% (Pending/Completed auto-set). Editable when status is "In Progress".</div>
                        </div>

                        <div class="mb-3">
                            <label for="subtask_task_weight" class="form-label">Task Weight (%)</label>
                            <input type="number" class="form-control" name="task_weight" id="subtask_task_weight" min="0" max="100" step="0.01" value="5" placeholder="5" />
                            <div class="form-text" id="subtaskWeightInfo">Current subtask total: 0%</div>
                            <div class="form-text text-danger d-none" id="subtaskWeightError"></div>
                        </div>

                        <div class="mb-3">
                            <label for="subtask_assigned_to" class="form-label">Assigned To</label>
                            <select class="form-select" name="assigned_to[]" id="subtask_assigned_to" multiple>
                                @foreach($assignableUsers as $user)
                                    <option value="{{ $user->id }}">
                                        {{ $user->name }}{{ $user->designation ? ' (' . $user->designation . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">Hold Ctrl/Cmd to select multiple users. Only project members can be assigned to subtasks.</div>
                            @if($userRole === 'member')
                                <div class="form-text text-warning">?? As a member, you can only assign subtasks to yourself.</div>
                            @endif
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" form="createSubtaskForm">Create Subtask</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editSubtaskModal" tabindex="-1" aria-labelledby="editSubtaskModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editSubtaskModalLabel">Edit Subtask</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editSubtaskForm" method="POST" onsubmit="handleEditSubtaskSubmit(event)">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="edit_subtask_id" />

                        <div class="mb-3">
                            <label for="edit_subtask_title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_subtask_title" name="title" required />
                        </div>

                        <div class="mb-3">
                            <label for="edit_subtask_description" class="form-label">Description</label>
                            <textarea class="form-control" id="edit_subtask_description" name="description" rows="3"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_subtask_priority" class="form-label">Priority</label>
                                <select class="form-select" id="edit_subtask_priority" name="priority">
                                    <option value="low">Low</option>
                                    <option value="medium">Medium</option>
                                    <option value="high">High</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit_subtask_status" class="form-label">Status</label>
                                <select class="form-select" id="edit_subtask_status" name="status">
                                    <option value="pending">Pending</option>
                                    <option value="in_progress">In Progress</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_subtask_start_date" class="form-label">Start Date</label>
                                <input type="date" class="form-control" id="edit_subtask_start_date" name="start_date" />
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit_subtask_due_date" class="form-label">Due Date</label>
                                <input type="date" class="form-control" id="edit_subtask_due_date" name="due_date" />
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_subtask_completion_rate" class="form-label">Completion Rate (%)</label>
                                <input type="number" class="form-control" id="edit_subtask_completion_rate" name="completion_rate" min="0" max="100" step="1" value="0" />
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="edit_subtask_task_weight" class="form-label">Task Weight (%)</label>
                                <input type="number" class="form-control" id="edit_subtask_task_weight" name="task_weight" min="0" max="100" step="0.01" />
                                <div class="form-text" id="editSubtaskWeightInfo">Current subtask total excluding this subtask: 0% | Remaining: 100%</div>
                                <div class="form-text text-danger d-none" id="editSubtaskWeightError"></div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="edit_subtask_assigned_to" class="form-label">Assigned To</label>
                            <select class="form-select" name="assigned_to[]" id="edit_subtask_assigned_to" multiple>
                                {{-- Options are populated dynamically based on the parent todo's assigned users --}}
                            </select>
                            <div class="form-text">Hold Ctrl/Cmd to select multiple users. Only users assigned to this todo can be assigned to this subtask.</div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" form="editSubtaskForm">Update Subtask</button>
                </div>
            </div>
        </div>
    </div>
    @php
        $todosPageData = [
            'projectId' => $project->id,
            'projectStartDate' => $project->start_date ? $project->start_date->format('Y-m-d') : null,
            'currentProjectStats' => [
                'overallCompletion' => $overallCompletion,
                'totalTodos' => $totalTodos,
                'completedTodos' => $completedTodos,
                'inProgressTodos' => $inProgressTodos,
            ],
            'todosList' => $todosList,
            'assignableUsers' => $assignableUsers,
        ];
    @endphp
    <script id="todos-page-data" type="application/json">{!! json_encode($todosPageData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) ?: '{}' !!}</script>
@endsection