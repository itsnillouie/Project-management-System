@extends('layouts.contentNavbarLayoutPMS')

@section('title', 'User Management')

@section('vendor-style')
  @vite('resources/css/dashboard-enhanced.css')
@endsection


<style>
/* ---------- CARD ---------- */
    .x-card,
    .card {
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(44, 62, 80, 0.08);
        background: #fff;
        padding: 2rem 1.5rem;
        margin-bottom: 2rem;
    }

    /* ---------- DASHBOARD WRAPPER ---------- */
    .dashboard-page {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
        padding: 1rem 0;
    }

    /* ---------- TABLE ---------- */
    .user-management-table-wrap {
        overflow-x: auto;
    }

    .user-management-table {
        min-width: 950px;
    }

    .user-management-table th {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #2d3748;
        background: #f8f9fa;
        border: none;
    }

    .user-management-table td {
        padding: 1rem;
        vertical-align: middle;
        border-color: #f0f1f3;
    }

    .user-management-table tbody tr {
        height: 68px; /* more breathing room */
    }

    .user-management-table td {
        padding-top: 1.1rem;
        padding-bottom: 1.1rem;
    }

    .user-management-table tbody tr:hover {
        background-color: #f8f9fb;
    }

    /* Dark mode table fix */
    html.dark-mode .user-management-table th,
    html[data-theme='dark'] .user-management-table th {
        background: #0f2638 !important;
        color: #dbeafe !important;
        border-color: rgba(84, 153, 255, 0.15) !important;
    }

    html.dark-mode .user-management-table td,
    html[data-theme='dark'] .user-management-table td {
        color: #dbeafe !important;
        border-color: rgba(84, 153, 255, 0.12) !important;
    }

    html.dark-mode .user-management-table tbody tr:hover,
    html[data-theme='dark'] .user-management-table tbody tr:hover {
        background-color: #1f4f6f !important;
    }

    /* DARK MODE BUTTON FIX */
    html.dark-mode .search-filter-bar input,
    html[data-theme='dark'] .search-filter-bar input {
        background: #0f2638;
        color: #dbeafe;
        border: 1px solid rgba(84, 153, 255, 0.2);
    }

    html.dark-mode .search-filter-bar input::placeholder,
    html[data-theme='dark'] .search-filter-bar input::placeholder {
        color: #93a9bd;
    }

    /* Export button */
    html.dark-mode .btn-export,
    html[data-theme='dark'] .btn-export {
        background: #12324a;
        color: #dbeafe;
        border: 1px solid rgba(84, 153, 255, 0.2);
    }

    /* Assign User */
    html.dark-mode .btn-assign,
    html[data-theme='dark'] .btn-assign {
        background: linear-gradient(135deg, #22c55e, #4ade80);
        color: #022c22;
    }

    /* Add New User */
    html.dark-mode .btn-add,
    html[data-theme='dark'] .btn-add {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: #fff;
    }

    /* DARK MODE STATUS BADGES */
    html.dark-mode .badge-active,
    html[data-theme='dark'] .badge-active {
        background: rgba(244, 114, 182, 0.2);
        color: #f9a8d4;
    }

    html.dark-mode .badge-inactive,
    html[data-theme='dark'] .badge-inactive {
        background: rgba(251, 191, 36, 0.2);
        color: #fcd34d;
    }

    /* ---------- USER CELL ---------- */
    .user-cell {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        min-width: 240px;
    }

    .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 999px;
        background: rgba(99, 102, 241, 0.18);
        color: #6366f1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
    }

    /* LIGHT MODE */
    .user-name {
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .rank-badge {
        display: inline-block;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: #fff;
        padding: 0.2rem 0.55rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }

    .user-email {
        font-size: 0.85rem;
        color: #64748b;
    }

    /* DARK MODE */
    html.dark-mode .user-name,
    html[data-theme='dark'] .user-name {
        color: #dbeafe;
    }

    html.dark-mode .rank-badge,
    html[data-theme='dark'] .rank-badge {
        background: linear-gradient(135deg, #3b82f6, #6366f1);
        color: #e0e7ff;
    }

    html.dark-mode .user-email,
    html[data-theme='dark'] .user-email {
        color: #93a9bd;
    }

    /* ---------- ROLES ---------- */
    .role-stack {
        display: flex;
        flex-wrap: wrap;
        gap: 0.35rem;
        max-width: 260px;
    }

    .role-chip {
        font-size: 0.72rem;
        font-weight: 600;
        border-radius: 999px;
        padding: 0.3rem 0.55rem;
        background: rgba(123, 140, 190, 0.16);
        color: #6f63b6;
        line-height: 1;
    }
        /* ---------- ROLE MORE (CLICKABLE) ---------- */
    .role-more-wrap {
        position: relative;
        display: inline-block;
    }

    .role-more {
        border: none;
        background: transparent;
        color: #94a3b8;
        font-size: 0.72rem;
        font-weight: 700;
        cursor: pointer;
        padding: 0;
    }

    /* POPUP */
    .role-popup {
        position: absolute;
        top: 130%;
        right: 0;
        z-index: 999;
        min-width: 200px;
        padding: 0.5rem;
        border-radius: 10px;
        background: #0f2638;
        border: 1px solid rgba(255,255,255,0.12);
        box-shadow: 0 10px 25px rgba(0,0,0,0.35);
    }

    .role-popup-item {
        padding: 0.4rem 0.55rem;
        font-size: 0.78rem;
        color: #dbeafe;
    }

    .d-none {
        display: none !important;
    }

    /* ---------- SEARCH BAR ---------- */
    .search-filter-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
    }

    .search-filter-controls {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 0.6rem;
        flex-wrap: nowrap;
        overflow-x: auto;
        padding-bottom: 4px;
        width: 100%;
    }

    .search-filter-controls .form-control,
    .search-filter-controls .form-select,
    .search-filter-controls .btn {
        height: 40px;
    }

    .search-filter-controls > * {
        flex: 0 0 auto;
    }

    .search-filter-bar input {
        border-radius: 8px;
        border: 1px solid #e0e0e0;
        padding: 0.5rem 1rem;
        font-size: 1rem;
    }

    /* ---------- BADGES ---------- */
    .badge.bg-success {
        background: #e6f4ea;
        color: #000;
    }

    .badge.bg-danger {
        background: #fdeaea;
        color: #000;
    }
    .assignment-cell {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .assignment-division {
        font-weight: 600;
        color: #0ea5e9;
        font-size: 0.85rem;
    }

    .assignment-title {
        font-size: 0.8rem;
        color: #64748b;
    }

    .badge-status {
    padding: 0.38rem 0.75rem;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 700;
    }

    .badge-active {
        background: linear-gradient(135deg, #c4a1cc 0%, #c47b88 100%);
        color: #fff;
    }

    .badge-inactive {
        background: linear-gradient(135deg, #c48a9c 0%, #d4c07a 100%);
        color: #fff;
    }

    .actions-cell {
    text-align: right;
    width: 80px;
    }

    .actions-cell .btn {
        border-radius: 8px;
        padding: 0.35rem 0.6rem;
    }

    .actions-cell .dropdown-toggle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .status-filter-bar {
    display: flex;
    gap: 0.5rem;
    }

    .status-filter-btn {
        border: 1px solid #dbe3ef;
        background: #fff;
        color: #64748b;
        border-radius: 999px;
        padding: 0.35rem 0.85rem;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
    }

    .status-filter-btn.active {
        background: #6366f1;
        color: #fff;
        box-shadow: 0 4px 10px rgba(99, 102, 241, 0.3);
    }
    .clickable-row {
    cursor: pointer;
    }

    .clickable-row:hover {
        background-color: #eef2ff;
    }

    /* DARK MODE PAGE BACKGROUND */
    html.dark-mode body,
    html[data-theme='dark'] body {
        background: #0b1e2d !important;
    }
    /* FINAL DARK BACKGROUND FIX */
    html.dark-mode .dashboard-page,
    html[data-theme='dark'] .dashboard-page {
        background: #0b1e2d !important;
    }

    html.dark-mode .monitoring-card,
    html[data-theme='dark'] .monitoring-card {
        background: #0f2638 !important;
        border: 1px solid rgba(84, 153, 255, 0.15);
    }

    html.dark-mode .section-header h5,
    html.dark-mode .monitoring-card h5,
    html[data-theme='dark'] .section-header h5,
    html[data-theme='dark'] .monitoring-card h5 {
        color: #dbeafe !important;
    }

    /* MAKE USER MANAGEMENT STAT CARDS MATCH PROJECT MEMBER DARK MODE */
    html.dark-mode .stat-card,
    html[data-theme='dark'] .stat-card {
        background: #132d44 !important;
        box-shadow: 0 4px 20px rgba(84, 153, 255, 0.15), 
                    0 0 40px rgba(84, 153, 255, 0.08) !important;
    }

    /* Dark mode fix for role checkboxes in assignment modals */
    html.dark-mode #assignModal #assign_roles,
    html.dark-mode #editUserModal #edit_roles,
    html[data-theme='dark'] #assignModal #assign_roles,
    html[data-theme='dark'] #editUserModal #edit_roles {
        background: #153149 !important;
        border-color: rgba(84, 153, 255, 0.25) !important;
    }

    html.dark-mode #assignModal .form-check-label,
    html.dark-mode #editUserModal .form-check-label,
    html[data-theme='dark'] #assignModal .form-check-label,
    html[data-theme='dark'] #editUserModal .form-check-label {
        color: #dbeafe !important;
        opacity: 1 !important;
    }

    html.dark-mode #assignModal .form-check-input,
    html.dark-mode #editUserModal .form-check-input,
    html[data-theme='dark'] #assignModal .form-check-input,
    html[data-theme='dark'] #editUserModal .form-check-input {
        border-color: #93a9bd !important;
        background-color: transparent !important;
        accent-color: #3b82f6;
        opacity: 1 !important;
    }

    html.dark-mode #assignModal .form-check-input:checked,
    html.dark-mode #editUserModal .form-check-input:checked,
    html[data-theme='dark'] #assignModal .form-check-input:checked,
    html[data-theme='dark'] #editUserModal .form-check-input:checked {
        background-color: #3b82f6 !important;
        border-color: #3b82f6 !important;
    }
</style>

@section('content')
@php
    $activePercent = $totalUsers > 0 ? round(($activeUsers / $totalUsers) * 100) : 0;
    $inactivePercent = $totalUsers > 0 ? round(($inactiveUsers / $totalUsers) * 100) : 0;
@endphp

    <div class="dashboard-page">
    <div class="mx-auto" style="width: min(100%, calc(100% - 2rem));">

        <div class="row mb-4">
        <div class="col-12">
            <div class="section-header">
            <h5>User Management</h5>
            </div>
        </div>
        </div>

        <div class="row mb-3">

            <div class="col-lg-4 col-md-6 col-sm-6 mb-2">
                <div class="stat-card primary">
                    <div class="stat-card-icon">
                        <i class="bx bx-group"></i>
                    </div>
                    <div class="stat-card-label">Total Users</div>
                    <div class="stat-card-value">{{ $totalUsers }}</div>
                    <div class="stat-card-description">
                        <i class="bx bx-users"></i>
                        <span>All users</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-6 mb-2">
                <div class="stat-card success">
                    <div class="stat-card-icon">
                        <i class="bx bx-user-check"></i>
                    </div>
                    <div class="stat-card-label">Active Users</div>
                    <div class="stat-card-value">{{ $activeUsers }}</div>
                    <div class="stat-card-description">
                        <i class="bx bx-check-circle"></i>
                        <span>{{ $activePercent }}% currently active</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-6 mb-2">
                <div class="stat-card info">
                    <div class="stat-card-icon">
                        <i class="bx bx-user-x"></i>
                    </div>
                    <div class="stat-card-label">Inactive Users</div>
                    <div class="stat-card-value">{{ $inactiveUsers }}</div>
                    <div class="stat-card-description">
                        <i class="bx bx-x-circle"></i>
                        <span>{{ $inactivePercent }}% inactive accounts</span>
                    </div>
                </div>
            </div>

        </div>

        <div class="row">
            <div class="col-12">
                <div class="monitoring-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Manage Users</h5>
                    </div>

                    <div class="search-filter-bar mb-3">
                        <div class="search-filter-controls">
                            <input id="userSearch" type="text" placeholder="Search User" class="form-control" style="width:230px;">

                            <select id="statusFilter" class="form-select" style="width: 130px;">
                                <option value="all">All status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>

                            <select id="divisionFilter" class="form-select" style="width: 170px;">
                                <option value="">All divisions</option>
                                <option value="none">No division</option>
                                @foreach($divisions as $division)
                                    <option value="{{ $division->id }}">{{ $division->name }}</option>
                                @endforeach
                            </select>

                            <select id="sectionFilter" class="form-select" style="width: 170px;" disabled>
                                <option value="">Select division first</option>
                            </select>

                            <button id="clearUserFiltersBtn" type="button" class="btn btn-outline-secondary" style="white-space: nowrap;">Clear filters</button>

                            <a href="{{ route('users.export') }}" class="btn btn-light">
                                <i class="bx bx-export"></i> Export
                            </a>

                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#assignModal">
                                <i class="bx bx-user-plus"></i> Assign User
                            </button>

                            @if(auth()->user()->canPerformCRUD())
                                <button class="btn btn-primary"
                                    style="display:flex;align-items:center;gap:0.5rem;"
                                    onclick="document.getElementById('addUserModal').style.display='flex';">
                                    <i class="bx bx-plus"></i> Add New User
                                </button>
                            @endif
                        </div>
                    </div>

                    @if($users->count() > 0)
                        <div class="table-responsive user-management-table-wrap" id="user-table-container">
                            <table class="table table-hover user-management-table">
                                    <thead class="table-light">
                                        <tr>
                                        <th>User</th>
                                        <th>Assignment</th>
                                        <th>User Roles</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($users as $user)
                                    <tr 
                                        data-status="{{ $user->is_active ? 'active' : 'inactive' }}"
                                        data-division-id="{{ $user->division_id ?? '' }}"
                                        data-section-id="{{ $user->section_id ?? '' }}"
                                        data-section-name="{{ optional($user->section)->name ?? '' }}"
                                        data-href="{{ route('users.show', ['id' => $user->id, 'from' => 'user-management']) }}"
                                        class="clickable-row"
                                    >
                                <td>
                                                <div class="user-cell">
                                                    <div class="user-avatar">
                                                        {{ strtoupper(substr($user->first_name, 0, 1)) }}
                                                    </div>

                                                    <div>
                                                        <div class="user-name">
                                                            @if($user->rank)
                                                                <span class="rank-badge">{{ $user->rank->abbreviation }}</span>
                                                            @endif
                                                            {{ $user->first_name }} {{ $user->last_name }}
                                                        </div>
                                                        <div class="user-email">
                                                            {{ $user->email }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="assignment-cell">

                                                    @if($user->division)
                                                        <div class="assignment-division">
                                                            {{ $user->division->name }}
                                                        </div>
                                                    @else
                                                        <div class="assignment-division text-muted">
                                                            No Division
                                                        </div>
                                                    @endif

                                                    @if($user->title)
                                                        <div class="assignment-title">
                                                            {{ $user->title->name }}
                                                        </div>
                                                    @else
                                                        <div class="assignment-title text-muted">
                                                            No Title
                                                        </div>
                                                    @endif

                                                </div>
                                            </td>

                                            <td>
                                                @php
                                                    $roleSlugs = $user->allRoleSlugs();
                                                    $maxVisible = 2;
                                                    $visibleRoles = array_slice($roleSlugs, 0, $maxVisible);
                                                    $hiddenCount = max(count($roleSlugs) - $maxVisible, 0);
                                                @endphp

                                                @if(empty($roleSlugs))
                                                    <span class="badge bg-secondary">No Roles</span>
                                                @else
                                                    <div class="role-stack">
                                                        @foreach($visibleRoles as $roleSlug)
                                                            <span class="role-chip">
                                                                {{ $roleNameBySlug[$roleSlug] ?? ucwords(str_replace(['.', '-'], ' ', $roleSlug)) }}
                                                            </span>
                                                        @endforeach

                                                        @if($hiddenCount > 0)
                                                            @php
                                                                $hiddenRoles = array_slice($roleSlugs, $maxVisible);
                                                                $hiddenRoleNames = array_map(function ($roleSlug) use ($roleNameBySlug) {
                                                                    return $roleNameBySlug[$roleSlug] ?? ucwords(str_replace(['.', '-'], ' ', $roleSlug));
                                                                }, $hiddenRoles);
                                                            @endphp

                                                            <div class="role-more-wrap">
                                                                <button type="button" class="role-more" onclick="toggleRolePopup(this)">
                                                                    +{{ $hiddenCount }} more
                                                                </button>

                                                                <div class="role-popup d-none">
                                                                    @foreach($hiddenRoleNames as $roleName)
                                                                        <div class="role-popup-item">
                                                                            {{ $roleName }}
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                @if($user->is_active == 1)
                                                    <span class="badge-status badge-active">Active</span>
                                                @else
                                                    <span class="badge-status badge-inactive">Inactive</span>
                                                @endif
                                            </td>

                                            <td class="actions-cell">
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                        type="button"
                                                        data-bs-toggle="dropdown"
                                                        aria-expanded="false">
                                                        <i class="bx bx-menu"></i>
                                                    </button>

                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li>
                                                            <a class="dropdown-item"
                                                                href="{{ route('users.show', ['id' => $user->id, 'from' => 'user-management']) }}">
                                                                <i class="bx bx-show me-2"></i> View
                                                            </a>
                                                        </li>

                                                        @if(auth()->user()->canPerformCRUD())
                                                            <li>
                                                                <button class="dropdown-item"
                                                                    type="button"
                                                                    onclick="openEditUserModal(
                                                                        {{ $user->id }},
                                                                        {{ json_encode($user->first_name) }},
                                                                        {{ json_encode($user->last_name) }},
                                                                        {{ json_encode($user->email) }},
                                                                        {{ $user->division_id ?? 'null' }},
                                                                        {{ $user->section_id ?? 'null' }},
                                                                        {{ $user->rank_id ?? 'null' }},
                                                                        {{ $user->title_id ?? 'null' }},
                                                                        {{ json_encode($user->explicitRoleSlugs()) }}
                                                                    )">
                                                                    <i class="bx bx-edit me-2"></i> Edit User
                                                                </button>
                                                            </li>

                                                            <li><hr class="dropdown-divider"></li>

                                                            @if($user->is_active == 1)
                                                                <li>
                                                                    <button class="dropdown-item text-danger"
                                                                        type="button"
                                                                        onclick="showInactivateModal({{ $user->id }})">
                                                                        <i class="bx bx-user-x me-2"></i> Inactivate
                                                                    </button>
                                                                </li>
                                                            @else
                                                                <li>
                                                                    <button class="dropdown-item text-success"
                                                                        type="button"
                                                                        onclick="showActivateModal({{ $user->id }})">
                                                                        <i class="bx bx-user-check me-2"></i> Activate
                                                                    </button>
                                                                </li>
                                                            @endif
                                                        @endif
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div id="userPaginationWrap" class="d-flex justify-content-between align-items-center mt-3 flex-wrap" style="gap: 0.75rem;">
                            <small id="userPaginationSummary" class="text-muted">Showing 0-0 of 0</small>
                            <div class="d-flex align-items-center" style="gap: 0.5rem;">
                                <button id="usersPrevPage" type="button" class="btn btn-outline-secondary btn-sm">Previous</button>
                                <div id="userPaginationPages" class="d-flex align-items-center" style="gap: 0.35rem;"></div>
                                <button id="usersNextPage" type="button" class="btn btn-outline-secondary btn-sm">Next</button>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted">
                            <p class="mb-0">No users found.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>

{{-- KEEP YOUR MODALS AND SCRIPT BELOW THIS --}}
    <!-- Add User Sidebar -->
    <!-- Add User Modal -->
    <div id="addUserModal" class="custom-user-modal"
        style="position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(44,62,80,0.08);z-index:1050;display:none;align-items:center;justify-content:center;">
        <div class="custom-user-modal-panel"
            style="background:#fff;border-radius:16px;box-shadow:0 2px 16px rgba(44,62,80,0.16);width:400px;max-width:90vw;padding:2rem 1.5rem;position:relative;">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <h5 class="fw-bold mb-0">Add User</h5>
                <button class="custom-user-modal-close" onclick="document.getElementById('addUserModal').style.display='none'"
                    style="background:none;border:none;font-size:1.5rem;color:#6366f1;position:absolute;top:16px;right:16px;">&times;</button>
            </div>
            <form id="addUserForm" action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="row mb-3 mt-3">
                    <div class="col-md-6">
                        <label class="form-label">First Name</label>
                        <input type="text" class="form-control" placeholder="First Name" name="first_name">
                        @error('first_name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Last Name</label>
                        <input type="text" class="form-control" placeholder="Last Name" name="last_name">
                        @error('last_name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">E-mail</label>
                        <input type="email" class="form-control" placeholder="admin@gmail.com" name="email" value="{{ old('email') }}">
                        @error('email')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" placeholder="Password" required>
                        @error('password')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Division</label>
                        <select name="division_id" id="add_division_id" class="form-select" onchange="loadAddSections(this.value)">
                            <option value="">Select Division</option>
                            @foreach($divisions as $division)
                                <option value="{{ $division->id }}" {{ old('division_id') == $division->id ? 'selected' : '' }}>{{ $division->name }}</option>
                            @endforeach
                        </select>
                        @error('division_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Section</label>
                        <select name="section_id" id="add_section_id" class="form-select">
                            <option value="">Select Division first</option>
                        </select>
                        @error('section_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Rank</label>
                        <select name="rank_id" class="form-select">
                            <option value="">Select Rank</option>
                            @foreach($ranks as $rank)
                                <option value="{{ $rank->id }}" {{ old('rank_id') == $rank->id ? 'selected' : '' }}>{{ $rank->name }}</option>
                            @endforeach
                        </select>
                        @error('rank_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Title</label>
                        <select name="title_id" class="form-select">
                            <option value="">Select Title</option>
                            @foreach($titles as $title)
                                <option value="{{ $title->id }}" {{ old('title_id') == $title->id ? 'selected' : '' }}>{{ $title->name }}</option>
                            @endforeach
                        </select>
                        @error('title_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
    <div class="mt-4" style="display:flex;gap:1rem;">
        <button type="submit" class="btn btn-primary" style="background:#6366f1;border:none;">Submit</button>
        <button type="button" class="btn btn-light" style="background:#fdeaea;color:#e74c3c;border:none;" onclick="document.getElementById('addUserModal').style.display='none';">Cancel</button>
    </div>
            </form>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editUserForm" method="POST">
                @csrf
                @method('PUT') <!-- Important for PUT requests -->
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">

                        <!-- Form Fields -->
                        <div class="mb-3">
                            <label for="editFirstName" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="editFirstName" name="first_name" required>
                        </div>

                        <div class="mb-3">
                            <label for="editLastName" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="editLastName" name="last_name" required>
                        </div>

                        <div class="mb-3">
                            <label for="editEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="editEmail" name="email" required>
                        </div>

                        <div class="mb-3">
                            <label for="edit_division_id" class="form-label">Division</label>
                            <select class="form-select" id="edit_division_id" name="division_id" onchange="loadEditSections(this.value)">
                                <option value="">No Division</option>
                                @foreach($divisions as $division)
                                    <option value="{{ $division->id }}">{{ $division->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit_section_id" class="form-label">Section</label>
                            <select class="form-select" id="edit_section_id" name="section_id">
                                <option value="">No Section</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit_rank_id" class="form-label">Rank</label>
                            <select name="rank_id" id="edit_rank_id" class="form-select">
                                <option value="">No Rank</option>
                                @foreach($ranks as $rank)
                                    <option value="{{ $rank->id }}" data-abbreviation="{{ $rank->abbreviation }}">
                                        {{ $rank->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit_title_id" class="form-label">Title</label>
                            <select name="title_id" id="edit_title_id" class="form-select"
                                onchange="updateEditTitleDescription(); applyDefaultRolesByTitle('edit_title_id','edit_roles')">
                                <option value="">No Title</option>
                                @foreach($titles as $title)
                                    <option value="{{ $title->id }}" data-description="{{ $title->description }}">
                                        {{ $title->name }} (Level {{ $title->hierarchy_level }})
                                    </option>
                                @endforeach
                            </select>
                            <div id="editTitleDescription" class="form-text"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Assign User Roles</label>
                            <div id="edit_roles" class="border rounded p-2" style="max-height: 180px; overflow-y: auto;">
                                @foreach($roles as $role)
                                    @if($role->slug === 'module.personnel.manage' && !auth()->user()->isSuperAdmin())
                                        @continue
                                    @endif
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="roles[]" id="edit_role_{{ $role->slug }}" value="{{ $role->slug }}">
                                        <label class="form-check-label" for="edit_role_{{ $role->slug }}">{{ $role->name }}</label>
                                    </div>
                                @endforeach
                            </div>
                            <div class="form-text">Select one or more roles.</div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="assignModal" tabindex="-1" aria-labelledby="assignModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Assign User to Division & Section</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form id="assignUserForm" action="{{ route('team-members.assign-user') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="assign_user_id" class="form-label">Select User</label>
                            <select name="user_id" id="assign_user_id" class="form-select" required onchange="populateAssignUserData()">
                                <option value="">Choose a user...</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" 
                                        data-rank-id="{{ $user->rank_id ?? '' }}"
                                        data-title-id="{{ $user->title_id ?? '' }}"
                                        data-division-id="{{ $user->division_id ?? '' }}"
                                        data-section-id="{{ $user->section_id ?? '' }}"
                                        data-roles="{{ json_encode($user->explicitRoleSlugs()) }}">
                                        {{ $user->name }} ({{ $user->title->name ?? 'No Title' }})
                                    </option>
                                @endforeach
                            </select>
                            <div id="assign_user_error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="mb-3">
                            <label for="assign_division_id" class="form-label">Select Division</label>
                            <select name="division_id" id="assign_division_id" class="form-select" onchange="loadSections(this.value)">
                                <option value="">No Division</option>
                                @foreach($divisions as $division)
                                    <option value="{{ $division->id }}">{{ $division->name }}</option>
                                @endforeach
                            </select>
                            <div id="assign_division_error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="mb-3">
                            <label for="assign_section_id" class="form-label">Select Section</label>
                            <select name="section_id" id="assign_section_id" class="form-select">
                                <option value="">No Section</option>
                            </select>
                            <div id="assign_section_error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="mb-3">
                            <label for="assign_rank_id" class="form-label">Select Rank</label>
                            <select name="rank_id" id="assign_rank_id" class="form-select">
                                <option value="">No Rank</option>
                                @foreach($ranks as $rank)
                                    <option value="{{ $rank->id }}" data-abbreviation="{{ $rank->abbreviation }}">
                                        {{ $rank->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div id="assign_rank_error" class="invalid-feedback d-none"></div>
                        </div>

                        <div class="mb-3">
                            <label for="assign_title_id" class="form-label">Select Title</label>
                            <select name="title_id" id="assign_title_id" class="form-select"
                                onchange="updateAssignTitleDescription(); applyDefaultRolesByTitle('assign_title_id','assign_roles')">
                                <option value="">No Title</option>
                                @foreach($titles as $title)
                                    <option value="{{ $title->id }}" data-description="{{ $title->description }}">
                                        {{ $title->name }} (Level {{ $title->hierarchy_level }})
                                    </option>
                                @endforeach
                            </select>
                            <div id="assign_title_error" class="invalid-feedback d-none"></div>
                            <div id="assignTitleDescription" class="form-text"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Assign User Roles</label>
                            <div id="assign_roles" class="border rounded p-2" style="max-height: 180px; overflow-y: auto;">
                                @foreach($roles as $role)
                                    @if($role->slug === 'module.personnel.manage' && !auth()->user()->isSuperAdmin())
                                        @continue
                                    @endif
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="roles[]" id="assign_role_{{ $role->slug }}" value="{{ $role->slug }}">
                                        <label class="form-check-label" for="assign_role_{{ $role->slug }}">{{ $role->name }}</label>
                                    </div>
                                @endforeach
                            </div>
                            <div class="form-text">Select one or more roles.</div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

                    <button type="button" onclick="submitAssignForm()" id="assignUserBtn" class="btn btn-success">
                        <span id="assignBtnText">Assign User</span>
                        <span id="assignBtnSpinner" class="spinner-border spinner-border-sm ms-2 d-none"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.csrfToken = "{{ csrf_token() }}";
        window.usersTableUrl = "{{ route('users.table') }}";

        document.getElementById('addUserForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;
            const formData = new FormData(form);
            
            // Clear previous errors
            form.querySelectorAll('.text-danger').forEach(el => el.remove());
            
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': window.csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (response.ok) {
                    return response.json();
                } else if (response.status === 422) {
                    return response.json().then(data => {
                        throw data;
                    });
                } else {
                    throw new Error('Server error');
                }
            })
            .then(data => {
                if (data.success) {
                    document.getElementById('addUserModal').style.display = 'none';
                    location.reload();
                }
            })
            .catch(error => {
                if (error.errors) {
                    for (let field in error.errors) {
                        const input = form.querySelector(`[name="${field}"]`);
                        if (input) {
                            const errorDiv = document.createElement('div');
                            errorDiv.className = 'text-danger';
                            errorDiv.textContent = error.errors[field][0];
                            input.parentNode.appendChild(errorDiv);
                        }
                    }
                } else {
                    console.error('Error:', error);
                }
            });
        });

        function showInactivateModal(userId) {
            // var modal = document.getElementById('inactivateUserModal');
            // var form = document.getElementById('inactivateUserForm');
            // form.action = '/users/' + userId + '/inactivate';
            // modal.style.display = 'flex';
            $.ajax({
                url: '/users/' + userId + '/inactivate',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    location.reload();
                }
            });
        }

        function showActivateModal(userId) {
            $.ajax({
                url: '/users/' + userId + '/activate',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    location.reload();
                }
            });
        }
            const defaultRoleSlugsByTitleId = @json($defaultRoleSlugsByTitleId ?? []);

        function getRoleInputs(rolesContainerId) {
            const container = document.getElementById(rolesContainerId);
            if (!container) return [];

            return Array.from(container.querySelectorAll('input[name="roles[]"]'));
        }

        function applyDefaultRolesByTitle(titleSelectId, rolesContainerId) {
            const titleSelect = document.getElementById(titleSelectId);
            const roleInputs = getRoleInputs(rolesContainerId);

            if (!titleSelect || roleInputs.length === 0) return;

            const defaults = defaultRoleSlugsByTitleId[String(titleSelect.value)] || [];
            const defaultSet = new Set(defaults.map(String));

            roleInputs.forEach(input => {
                input.checked = defaultSet.has(String(input.value));
            });
        }

        function updateAssignTitleDescription() {
            const select = document.getElementById('assign_title_id');
            const description = document.getElementById('assignTitleDescription');
            const selectedOption = select.options[select.selectedIndex];

            description.textContent = selectedOption?.dataset?.description || '';
        }

        function updateEditTitleDescription() {
            const select = document.getElementById('edit_title_id');
            const description = document.getElementById('editTitleDescription');
            const selectedOption = select.options[select.selectedIndex];

            description.textContent = selectedOption?.dataset?.description || '';
        }

        function loadSections(divisionId, selectedSectionId = null) {
            const sectionSelect = document.getElementById('assign_section_id');
            sectionSelect.innerHTML = '<option value="">No Section</option>';

            if (!divisionId) return;

            fetch(`/divisions/${divisionId}/sections`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        data.sections.forEach(section => {
                            const option = document.createElement('option');
                            option.value = section.id;
                            option.textContent = section.name;

                            if (selectedSectionId && section.id == selectedSectionId) {
                                option.selected = true;
                            }

                            sectionSelect.appendChild(option);
                        });
                    }
                });
        }

        function loadAddSections(divisionId) {
            const sectionSelect = document.getElementById('add_section_id');
            sectionSelect.innerHTML = '<option value="">No Section</option>';

            if (!divisionId) {
                sectionSelect.innerHTML = '<option value="">Select Division first</option>';
                return;
            }

            fetch(`/divisions/${divisionId}/sections`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        data.sections.forEach(section => {
                            const option = document.createElement('option');
                            option.value = section.id;
                            option.textContent = section.name;
                            sectionSelect.appendChild(option);
                        });
                    }
                });
        }

        function loadEditSections(divisionId, selectedSectionId = null) {
            const sectionSelect = document.getElementById('edit_section_id');
            sectionSelect.innerHTML = '<option value="">No Section</option>';

            if (!divisionId) return;

            fetch(`/divisions/${divisionId}/sections`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        data.sections.forEach(section => {
                            const option = document.createElement('option');
                            option.value = section.id;
                            option.textContent = section.name;

                            if (selectedSectionId && section.id == selectedSectionId) {
                                option.selected = true;
                            }

                            sectionSelect.appendChild(option);
                        });
                    }
                });
        }

        function populateAssignUserData() {
            const select = document.getElementById('assign_user_id');
            const selectedOption = select.options[select.selectedIndex];

            if (!selectedOption.value) {
                // Reset form if no user selected
                document.getElementById('assign_division_id').value = '';
                document.getElementById('assign_section_id').innerHTML = '<option value="">No Section</option>';
                document.getElementById('assign_rank_id').value = '';
                document.getElementById('assign_title_id').value = '';
                document.getElementById('assignTitleDescription').textContent = '';
                getRoleInputs('assign_roles').forEach(input => input.checked = false);
                return;
            }

            // Populate fields from data attributes
            const rankId = selectedOption.dataset.rankId || '';
            const titleId = selectedOption.dataset.titleId || '';
            const divisionId = selectedOption.dataset.divisionId || '';
            const sectionId = selectedOption.dataset.sectionId || '';
            const roles = JSON.parse(selectedOption.dataset.roles || '[]');

            document.getElementById('assign_rank_id').value = rankId;
            document.getElementById('assign_title_id').value = titleId;
            document.getElementById('assign_division_id').value = divisionId;

            // Load sections if division is set
            if (divisionId) {
                loadSections(divisionId, sectionId);
            } else {
                document.getElementById('assign_section_id').innerHTML = '<option value="">No Section</option>';
            }

            // Update title description
            updateAssignTitleDescription();

            // Set role checkboxes
            const roleInputs = getRoleInputs('assign_roles');
            const roleSet = new Set(roles.map(String));
            roleInputs.forEach(input => {
                input.checked = roleSet.has(String(input.value));
            });
        }

        function submitAssignForm() {
            const form = document.getElementById('assignUserForm');
            const formData = new FormData(form);

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    alert(data.message || 'Failed to assign user.');
                }
            })
            .catch(() => alert('An error occurred while assigning user.'));
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('assign_title_id')?.addEventListener('change', function () {
                updateAssignTitleDescription();
                applyDefaultRolesByTitle('assign_title_id', 'assign_roles');
            });

            document.getElementById('edit_title_id')?.addEventListener('change', function () {
                updateEditTitleDescription();
                applyDefaultRolesByTitle('edit_title_id', 'edit_roles');
            });
        });

        function openEditUserModal(id, firstName, lastName, email, divisionId, sectionId, rankId, titleId, selectedRoles = []) {
            const form = document.getElementById('editUserForm');

            form.action = `/users/${id}`;

            document.getElementById('editFirstName').value = firstName || '';
            document.getElementById('editLastName').value = lastName || '';
            document.getElementById('editEmail').value = email || '';
            document.getElementById('edit_division_id').value = divisionId || '';
            document.getElementById('edit_rank_id').value = rankId || '';
            document.getElementById('edit_title_id').value = titleId || '';

            const editRoleInputs = getRoleInputs('edit_roles');
            if (editRoleInputs.length > 0) {
                const selectedSet = new Set((selectedRoles || []).map(String));
                editRoleInputs.forEach(input => {
                    input.checked = selectedSet.has(String(input.value));
                });

                if (!selectedRoles || selectedRoles.length === 0) {
                    applyDefaultRolesByTitle('edit_title_id', 'edit_roles');
                }
            }

            if (divisionId) {
                loadEditSections(divisionId, sectionId);
            } else {
                document.getElementById('edit_section_id').innerHTML = '<option value="">No Section</option>';
            }

            updateEditTitleDescription();

            new bootstrap.Modal(document.getElementById('editUserModal')).show();
        }

        function toggleRolePopup(button) {
        const popup = button.nextElementSibling;

        document.querySelectorAll('.role-popup').forEach(item => {
            if (item !== popup) {
                item.classList.add('d-none');
            }
        });

            popup.classList.toggle('d-none');
        }

        document.addEventListener('click', function (event) {
            if (!event.target.closest('.role-more-wrap')) {
                document.querySelectorAll('.role-popup').forEach(item => {
                    item.classList.add('d-none');
                });
            }
        });

        const userRows = Array.from(document.querySelectorAll('.user-management-table tbody tr'));
        const statusFilter = document.getElementById('statusFilter');
        const userSearchInput = document.getElementById('userSearch');
        const divisionFilter = document.getElementById('divisionFilter');
        const sectionFilter = document.getElementById('sectionFilter');
        const clearUserFiltersBtn = document.getElementById('clearUserFiltersBtn');
        const usersPrevPageBtn = document.getElementById('usersPrevPage');
        const usersNextPageBtn = document.getElementById('usersNextPage');
        const userPaginationPages = document.getElementById('userPaginationPages');
        const userPaginationSummary = document.getElementById('userPaginationSummary');

        const pageSize = 20;
        let currentPage = 1;

        const refreshSectionOptionsForUsers = () => {
            const divisionValue = divisionFilter?.value || '';
            if (!sectionFilter) return;

            sectionFilter.innerHTML = '';

            if (!divisionValue || divisionValue === 'none') {
                sectionFilter.disabled = true;
                sectionFilter.innerHTML = '<option value="">Select division first</option>';
                return;
            }

            sectionFilter.disabled = false;
            sectionFilter.innerHTML = '<option value="">All sections</option><option value="none">No section</option>';

            const sectionMap = new Map();
            userRows.forEach(row => {
                const rowDivisionId = (row.dataset.divisionId || '').trim();
                const rowSectionId = (row.dataset.sectionId || '').trim();
                const rowSectionName = (row.dataset.sectionName || '').trim();

                if (rowDivisionId === divisionValue && rowSectionId && rowSectionName && !sectionMap.has(rowSectionId)) {
                    sectionMap.set(rowSectionId, rowSectionName);
                }
            });

            Array.from(sectionMap.entries())
                .sort((a, b) => a[1].localeCompare(b[1]))
                .forEach(([id, name]) => {
                    const option = document.createElement('option');
                    option.value = id;
                    option.textContent = name;
                    sectionFilter.appendChild(option);
                });
        };

        const applyUserFilters = (resetPage = false) => {
            if (resetPage) {
                currentPage = 1;
            }

            const keyword = (userSearchInput?.value || '').trim().toLowerCase();
            const divisionValue = divisionFilter?.value || '';
            const sectionValue = sectionFilter?.value || '';

            const filteredRows = userRows.filter(row => {
                const status = row.dataset.status || '';
                const rowDivisionId = (row.dataset.divisionId || '').trim();
                const rowSectionId = (row.dataset.sectionId || '').trim();
                const text = row.innerText.toLowerCase();
                const selectedStatus = statusFilter?.value || 'all';

                const statusMatch = selectedStatus === 'all' || status === selectedStatus;
                const searchMatch = !keyword || text.includes(keyword);
                const divisionMatch = !divisionValue || (divisionValue === 'none' ? !rowDivisionId : rowDivisionId === divisionValue);
                const sectionMatch = sectionFilter?.disabled
                    ? true
                    : (!sectionValue || (sectionValue === 'none' ? !rowSectionId : rowSectionId === sectionValue));

                return statusMatch && searchMatch && divisionMatch && sectionMatch;
            });

            userRows.forEach(row => {
                row.style.display = 'none';
            });

            const totalItems = filteredRows.length;
            const totalPages = Math.max(1, Math.ceil(totalItems / pageSize));
            if (currentPage > totalPages) {
                currentPage = totalPages;
            }

            const startIndex = (currentPage - 1) * pageSize;
            const endIndex = startIndex + pageSize;

            filteredRows.slice(startIndex, endIndex).forEach((row) => {
                row.style.display = '';
            });

            if (userPaginationSummary) {
                const from = totalItems === 0 ? 0 : startIndex + 1;
                const to = totalItems === 0 ? 0 : Math.min(endIndex, totalItems);
                userPaginationSummary.textContent = `Showing ${from}-${to} of ${totalItems}`;
            }

            if (usersPrevPageBtn) {
                usersPrevPageBtn.disabled = currentPage <= 1 || totalItems === 0;
            }

            if (usersNextPageBtn) {
                usersNextPageBtn.disabled = currentPage >= totalPages || totalItems === 0;
            }

            if (userPaginationPages) {
                userPaginationPages.innerHTML = '';
                for (let page = 1; page <= totalPages; page++) {
                    const pageBtn = document.createElement('button');
                    pageBtn.type = 'button';
                    pageBtn.className = page === currentPage
                        ? 'btn btn-sm btn-primary'
                        : 'btn btn-sm btn-outline-secondary';
                    pageBtn.textContent = String(page);
                    pageBtn.addEventListener('click', () => {
                        currentPage = page;
                        applyUserFilters();
                    });
                    userPaginationPages.appendChild(pageBtn);
                }
            }
        };

        if (statusFilter) {
            statusFilter.addEventListener('change', () => applyUserFilters(true));
        }

    document.querySelectorAll('.clickable-row').forEach(row => {
        row.addEventListener('click', function (e) {

            // prevent click when clicking inside buttons / dropdown
            if (e.target.closest('.actions-cell')) return;

            window.location = this.dataset.href;
        });
    });

    if (userSearchInput) {
        userSearchInput.addEventListener('keyup', () => applyUserFilters(true));
    }

    if (divisionFilter) {
        divisionFilter.addEventListener('change', () => {
            if (sectionFilter) sectionFilter.value = '';
            refreshSectionOptionsForUsers();
            applyUserFilters(true);
        });
    }

    if (sectionFilter) {
        sectionFilter.addEventListener('change', () => applyUserFilters(true));
    }

    if (usersPrevPageBtn) {
        usersPrevPageBtn.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage -= 1;
                applyUserFilters();
            }
        });
    }

    if (usersNextPageBtn) {
        usersNextPageBtn.addEventListener('click', () => {
            currentPage += 1;
            applyUserFilters();
        });
    }

    if (clearUserFiltersBtn) {
        clearUserFiltersBtn.addEventListener('click', () => {
            if (userSearchInput) userSearchInput.value = '';
            if (divisionFilter) divisionFilter.value = '';
            if (sectionFilter) sectionFilter.value = '';
            if (statusFilter) statusFilter.value = 'all';

            refreshSectionOptionsForUsers();
            applyUserFilters(true);
        });
    }

    refreshSectionOptionsForUsers();
    applyUserFilters(true);

    </script>
    @endsection