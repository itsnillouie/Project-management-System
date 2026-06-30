@extends('layouts/contentNavbarLayoutPMS')

@section('title', 'User Details')

<style>
    .rank-header {
        background: #6366f1;
        color: #fff;
        text-align: center;
        padding: 0.55rem 1rem;
        font-size: 0.9rem;
        font-weight: 800;
        letter-spacing: 3px;
        text-transform: uppercase;
        border-radius: 0.375rem 0.375rem 0 0;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.35);
    }

    html.dark-mode .rank-header,
    html[data-theme='dark'] .rank-header {
        background: #6366f1;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.35);
    }

    .user-detail-card {
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(44, 62, 80, 0.08);
        background: #fff;
        padding: 2rem 1.5rem;
        margin-bottom: 2rem;
    }

    .user-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: #6366f1;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2rem;
        font-weight: 600;
        margin: 0 auto 1rem;
    }

    .info-section {
        margin-bottom: 2rem;
    }

    .info-section h5 {
        color: #2d3748;
        font-weight: 600;
        margin-bottom: 1rem;
        border-bottom: 2px solid #f8f9fa;
        padding-bottom: 0.5rem;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-label {
        font-weight: 600;
        color: #4a5568;
    }

    .info-value {
        color: #2d3748;
    }

    .badge-status {
        padding: 0.375rem 0.75rem;
        border-radius: 999px;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .badge-active {
        background: #e6f4ea;
        color: #27ae60;
    }

    .badge-inactive {
        background: #fdeaea;
        color: #e74c3c;
    }

    .project-item {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 0.75rem;
    }

    .project-role {
        font-size: 0.875rem;
        font-weight: 600;
    }

    .role-manager {
        color: #f39c12;
    }

    .role-lead {
        color: #27ae60;
    }

    .role-member {
        color: #6366f1;
    }

    .back-btn {
        background: #6c757d;
        border: none;
        border-radius: 8px;
        padding: 0.75rem 1.5rem;
        color: white;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: background-color 0.2s;
    }

    .back-btn:hover {
        background: #5a6268;
        color: white;
        text-decoration: none;
    }
</style>

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-lg-8 col-xl-7"> 
        
        <div class="card mb-4 shadow-sm border-0" style="position: relative;">
            @if($user->rank)
                <div class="rank-header">{{ $user->rank->name }}</div>
            @endif
            <div class="card-body p-4">
                <div class="row g-4 align-items-center">
                    
                    <div class="col-12 col-md-5 col-lg-4 d-flex justify-content-center">
                        @if($user->profile_picture)
                            <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="user image" class="rounded w-100 shadow-sm" style="aspect-ratio: 1 / 1; object-fit: cover;">
                        @else
                            <div class="d-flex align-items-center justify-content-center rounded w-100 shadow-sm bg-label-info" style="aspect-ratio: 1 / 1; font-size: 6rem; font-weight: bold;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>

                    <div class="col-12 col-md-7 col-lg-8 d-flex flex-column justify-content-center">
                        <h3 class="mb-1 text-heading fw-bold">{{ $user->name }}</h3>
                        <p class="mb-2 text-primary fs-5">{{ $user->email }}</p>
                        
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge bg-label-secondary me-2">ID: {{ $user->id }}</span>
                            <small class="text-muted">Joined: {{ $user->created_at->format('M j, Y') }}</small>
                        </div>
                        
                        <div class="bg-lighter rounded p-3 mt-2">
                            <div class="mb-2">
                                <small class="text-uppercase text-muted fw-bold">Division</small>
                                <div class="text-heading mt-1">{{ $user->division->name ?? 'No division assigned' }}</div>
                            </div>
                            <hr class="my-2 border-secondary opacity-25">
                            <div>
                                <small class="text-uppercase text-muted fw-bold">Section</small>
                                <div class="text-heading mt-1">{{ $user->section->name ?? 'No section assigned' }}</div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

<div class="card mb-4 shadow-sm border-0">
    <div class="card-header border-bottom py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <h5 class="fw-bold text-heading mb-0">My Work</h5>
        @if($personalCompletionRate !== null)
            <div class="d-flex align-items-center gap-3">
                <div class="text-end">
                    <small class="text-muted d-block">Personal Completion</small>
                    <span class="fw-bold fs-5 text-heading">{{ $personalCompletionRate }}%</span>
                    <small class="text-muted ms-1">({{ $completedSubtasks }}/{{ $totalSubtasks }} subtasks)</small>
                </div>
                <div style="width: 80px;">
                    <div class="progress" style="height: 8px; border-radius: 4px;">
                        <div class="progress-bar bg-primary" role="progressbar"
                            style="width: {{ $personalCompletionRate }}%"
                            aria-valuenow="{{ $personalCompletionRate }}"
                            aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="card-body p-0">
        @if($assignedSubtasks->count() > 0)
            <div class="list-group list-group-flush">
                @foreach($assignedSubtasks as $group)
                    @php $project = $group['project']; @endphp
                    <div class="list-group-item px-4 py-3">
                        {{-- Project header --}}
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="avatar avatar-sm me-2">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <i class="bx bx-folder"></i>
                                </span>
                            </div>
                            <span class="fw-bold text-heading fs-6">{{ $project->name }}</span>
                        </div>

                        {{-- Subtask rows --}}
                        <ul class="list-group list-group-flush border rounded">
                            @foreach($group['subtasks'] as $subtask)
                                @php
                                    $rate = (float) ($subtask->completion_rate ?? 0);
                                    $status = $subtask->status ?? 'pending';
                                    $statusLabel = str_replace('_', ' ', $status);
                                    $statusColor = match($status) {
                                        'completed'   => 'bg-label-success',
                                        'in_progress' => 'bg-label-info',
                                        default       => 'bg-label-secondary',
                                    };
                                    $barColor = match($status) {
                                        'completed'   => 'bg-success',
                                        'in_progress' => 'bg-info',
                                        default       => 'bg-secondary',
                                    };
                                @endphp
                                <li class="list-group-item py-2 px-3">
                                    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                                        <div class="d-flex flex-column" style="min-width: 0;">
                                            <span class="text-heading text-truncate">{{ $subtask->title }}</span>
                                            @if($subtask->due_date)
                                                <small class="text-muted">Due {{ $subtask->due_date->format('M j, Y') }}</small>
                                            @endif
                                        </div>
                                        <div class="d-flex align-items-center gap-3 flex-shrink-0">
                                            <div class="d-flex align-items-center gap-2" style="min-width: 140px;">
                                                <div class="progress flex-grow-1" style="height: 6px; border-radius: 3px; min-width: 60px;">
                                                    <div class="progress-bar {{ $barColor }}" role="progressbar"
                                                        style="width: {{ $rate }}%"
                                                        aria-valuenow="{{ $rate }}"
                                                        aria-valuemin="0" aria-valuemax="100">
                                                    </div>
                                                </div>
                                                <small class="text-muted fw-semibold" style="min-width: 36px;">{{ number_format($rate, 0) }}%</small>
                                            </div>
                                            <span class="badge {{ $statusColor }} text-capitalize" style="min-width: 80px; text-align:center;">{{ $statusLabel }}</span>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-4">
                <p class="text-muted mb-0">No subtasks assigned to this user yet.</p>
            </div>
        @endif
    </div>
</div>

        <div class="text-end mb-5">
            <a href="{{ request('from') === 'user-management' ? route('users.index') : route('project-member-monitoring.index') }}" class="btn btn-label-secondary shadow-sm">
                <i class="bx bx-arrow-back me-1"></i>
                {{ request('from') === 'user-management' ? 'Back to User Management' : 'Back to Project Member Monitoring' }}
            </a>
        </div>

    </div>
</div>
@endsection