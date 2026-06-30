@extends('layouts/contentNavbarLayoutPMS')

@section('title', 'My Profile')

<style>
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
        
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-body p-4">
                <div class="row g-4 align-items-center">
                    
                    <div class="col-12 col-md-5 col-lg-4 d-flex justify-content-center">
                        @if($user->photo)
                            <img src="{{ asset('storage/' . $user->photo) }}" alt="user image" class="rounded w-100 shadow-sm" style="aspect-ratio: 1 / 1; object-fit: cover;">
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

                        <div class="mt-3">
                            <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm">
                                <i class="bx bx-edit me-1"></i> Edit Profile
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>

<div class="card mb-4 shadow-sm border-0">
    <h5 class="card-header border-bottom fw-bold text-heading text-center text-md-start py-3">
        My Projects
    </h5>

    <div class="card-body p-0">
        @if(isset($profileProjects) && $profileProjects->count() > 0)
            <div class="list-group list-group-flush">
                @foreach($profileProjects as $projectItem)
                    @php
                        $project = $projectItem['project'];
                        $projectRole = $projectItem['role'];
                        $projectTodos = $projectItem['todos'];
                        $statusCounts = $projectItem['status_counts'];
                        $nextCriticalTodo = $projectItem['next_critical_todo'];
                    @endphp

                    <div class="list-group-item px-4 py-3">
                        <div class="d-flex align-items-center justify-content-between" role="button" data-bs-toggle="collapse" data-bs-target="#projectTodos{{ $project->id }}" aria-expanded="false" aria-controls="projectTodos{{ $project->id }}">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <div class="avatar avatar-sm me-3">
                                    <span class="avatar-initial rounded bg-label-primary">
                                        <i class="bx bx-folder"></i>
                                    </span>
                                </div>
                                <span class="text-heading fw-bold fs-5 mb-0">{{ $project->name }}</span>
                                <span class="badge bg-label-secondary text-uppercase">{{ $projectRole }}</span>
                            </div>
                            <div class="d-flex align-items-center flex-wrap gap-2 justify-content-end">
                                <span class="badge bg-label-secondary">{{ $projectTodos->count() }} Todos</span>
                                <span class="badge bg-label-secondary">{{ number_format($projectItem['weighted_completion'], 2) }}%</span>
                                @if($projectItem['overdue_count'] > 0)
                                    <span class="badge bg-label-danger">{{ $projectItem['overdue_count'] }} Overdue</span>
                                @endif
                                <i class="bx bx-chevron-down text-muted"></i>
                            </div>
                        </div>

                        @if($nextCriticalTodo)
                            <div class="mt-2 ps-1">
                                <small class="text-muted text-uppercase fw-semibold">Next Critical Todo</small>
                                <div class="text-heading">
                                    {{ $nextCriticalTodo->title }}
                                    <span class="badge {{ $nextCriticalTodo->priority === 'high' ? 'bg-label-danger' : 'bg-label-secondary' }} text-capitalize ms-1">{{ $nextCriticalTodo->priority }}</span>
                                    @if($nextCriticalTodo->due_date)
                                        <span class="text-muted ms-1">Due {{ $nextCriticalTodo->due_date->format('M j, Y') }}</span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="collapse mt-3" id="projectTodos{{ $project->id }}">
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge bg-label-secondary">Pending: {{ $statusCounts['pending'] }}</span>
                                <span class="badge bg-label-secondary">In Progress: {{ $statusCounts['in_progress'] }}</span>
                                <span class="badge bg-label-secondary">Completed: {{ $statusCounts['completed'] }}</span>
                                <span class="badge bg-label-secondary">Due 7d: {{ $projectItem['due_soon_count'] }}</span>
                            </div>

                            @if($projectTodos->count() > 0)
                                <ul class="list-group list-group-flush border rounded">
                                    @foreach($projectTodos as $todo)
                                        <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                                            <div class="d-flex flex-column">
                                                <span class="text-heading">{{ $todo->title }}</span>
                                                <small class="text-muted">
                                                    @if($todo->due_date)
                                                        Due {{ $todo->due_date->format('M j, Y') }}
                                                    @else
                                                        No due date
                                                    @endif
                                                </small>
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="badge {{ $todo->priority === 'high' ? 'bg-label-danger' : 'bg-label-secondary' }} text-capitalize">{{ $todo->priority }}</span>
                                                <span class="badge bg-label-secondary text-capitalize">{{ str_replace('_', ' ', $todo->status) }}</span>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-muted mb-0 ps-2">No user-linked todos in this project yet.</p>
                            @endif

                            @if($projectItem['last_updated_at'])
                                <small class="text-muted d-block mt-2 ps-1">
                                    Last activity: {{ \Carbon\Carbon::parse($projectItem['last_updated_at'])->format('M j, Y g:i A') }}
                                </small>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-4">
                <p class="text-muted mb-0">This user is not assigned to any projects yet.</p>
            </div>
        @endif
    </div>
</div>



    </div>
</div>
@endsection