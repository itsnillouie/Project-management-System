@extends('layouts/contentNavbarLayoutPMS')

@section('title', 'Project Member Monitoring')

@section('vendor-style')
  @vite('resources/css/dashboard-enhanced.css')
@endsection

<style>
    .dashboard-page {
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      min-height: 100vh;
      padding: 1rem 0;
    }

    .monitoring-card {
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        background: white;
        padding: 2rem 1.5rem;
        margin-bottom: 2rem;
        transition: all 0.3s ease;
    }

    .monitoring-card:hover {
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }

    .table th {
        background: #f8f9fa;
        font-weight: 600;
        color: #2d3748;
        border: none;
    }

    .table td {
        vertical-align: middle;
        padding: 1rem;
        border-color: #f0f1f3;
    }

    .table tbody tr {
        transition: all 0.3s ease;
    }

    .table tbody tr:hover {
        background-color: #f8f9fb;
    }

    .badge-status {
        padding: 0.375rem 0.75rem;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .badge-active {
        background: linear-gradient(135deg, #c4a1cc 0%, #c47b88 100%);
        color: white;
    }

    .badge-inactive {
        background: linear-gradient(135deg, #c48a9c 0%, #d4c07a 100%);
        color: white;
    }

    /* Dark mode overrides */
    html.dark-mode .dashboard-page,
    html[data-theme='dark'] .dashboard-page {
      background: transparent;
    }

    html.dark-mode .monitoring-card,
    html[data-theme='dark'] .monitoring-card {
      background: #132d44 !important;
      border-color: rgba(84, 153, 255, 0.15) !important;
      color: #d4e8f0 !important;
      box-shadow: 0 4px 20px rgba(84, 153, 255, 0.15), 0 0 40px rgba(84, 153, 255, 0.1);
    }

    html.dark-mode .monitoring-card:hover,
    html[data-theme='dark'] .monitoring-card:hover {
      box-shadow: 0 8px 30px rgba(84, 153, 255, 0.2), 0 0 50px rgba(84, 153, 255, 0.12);
    }

    html.dark-mode .section-header,
    html[data-theme='dark'] .section-header {
      border-bottom-color: rgba(84, 153, 255, 0.15);
    }

    html.dark-mode .section-header h5,
    html[data-theme='dark'] .section-header h5 {
      color: #d4e8f0;
    }

    html.dark-mode .stat-card,
    html[data-theme='dark'] .stat-card {
      background: #132d44 !important;
      box-shadow: 0 4px 20px rgba(84, 153, 255, 0.15), 0 0 40px rgba(84, 153, 255, 0.1);
    }

    html.dark-mode .stat-card-value,
    html[data-theme='dark'] .stat-card-value {
      color: #d4e8f0 !important;
    }

    html.dark-mode .stat-card-label,
    html.dark-mode .stat-card-description,
    html[data-theme='dark'] .stat-card-label,
    html[data-theme='dark'] .stat-card-description {
      color: #7a9fb8 !important;
    }

    html.dark-mode .table th,
    html[data-theme='dark'] .table th {
      background: rgba(10, 25, 41, 0.5) !important;
      color: #d4e8f0 !important;
      border-color: rgba(84, 153, 255, 0.15) !important;
    }

    html.dark-mode .table td,
    html[data-theme='dark'] .table td {
      color: #d4e8f0 !important;
      border-color: rgba(84, 153, 255, 0.1) !important;
    }

    html.dark-mode .table tbody tr:hover,
    html[data-theme='dark'] .table tbody tr:hover {
      background-color: #1f4f6f !important;
    }

    html.dark-mode .search-filter-bar input,
    html[data-theme='dark'] .search-filter-bar input {
      background: #1a3a52 !important;
      border-color: rgba(84, 153, 255, 0.25) !important;
      color: #d4e8f0 !important;
    }

    html.dark-mode .search-filter-bar input::placeholder,
    html[data-theme='dark'] .search-filter-bar input::placeholder {
      color: #7a9fb8 !important;
    }

    /* Designation popover */
    #desig-popover {
        position: absolute;
        z-index: 9999;
        background: #fff;
        color: #2d3748;
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 0.82rem;
        min-width: 200px;
        max-width: 280px;
        display: none;
        box-shadow: 0 8px 24px rgba(0,0,0,0.18);
        pointer-events: none;
        border: 1px solid #e2e8f0;
    }
    #desig-popover .desig-popover-title {
        font-weight: 700;
        font-size: 0.85rem;
        margin-bottom: 8px;
        color: #1a202c;
    }
    #desig-popover ul {
        margin: 0;
        padding-left: 18px;
        line-height: 1.8;
    }

    html.dark-mode #desig-popover,
    html[data-theme='dark'] #desig-popover {
        background: #132d44 !important;
        color: #d4e8f0 !important;
        border-color: rgba(84, 153, 255, 0.2) !important;
        box-shadow: 0 8px 24px rgba(0,0,0,0.4) !important;
    }
    html.dark-mode #desig-popover .desig-popover-title,
    html[data-theme='dark'] #desig-popover .desig-popover-title {
        color: #fff !important;
    }

    /* Designation tags */
    .badge-desig {
        background: #e8eaf6 !important;
        color: #3949ab !important;
        font-weight: 600;
    }
    .badge-desig-more {
        background: #cfd8dc !important;
        color: #37474f !important;
        font-weight: 600;
        cursor: pointer;
    }
    .badge-desig-none {
        background: #f0f1f3 !important;
        color: #7f8c8d !important;
        font-weight: 600;
    }

    html.dark-mode .badge-desig,
    html[data-theme='dark'] .badge-desig {
        background: rgba(84, 153, 255, 0.15) !important;
        color: #7eb8f7 !important;
    }
    html.dark-mode .badge-desig-more,
    html[data-theme='dark'] .badge-desig-more {
        background: rgba(255,255,255,0.08) !important;
        color: #a0b8d0 !important;
    }
    html.dark-mode .badge-desig-none,
    html[data-theme='dark'] .badge-desig-none {
        background: rgba(255,255,255,0.06) !important;
        color: #7a9fb8 !important;
    }
</style>

@section('content')

    <div class="dashboard-page">
      <div class="mx-auto" style="width: min(100%, calc(100% - 2rem));">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="section-header">
                    <h5>Project Member Monitoring</h5>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-3">
            <!-- Total Members Stat -->
            <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
                <div class="stat-card primary">
                    <div class="stat-card-icon">
                        <i class='bx bx-group'></i>
                    </div>
                    <div class="stat-card-label">Total Members</div>
                    <div class="stat-card-value">{{ $totalMembers }}</div>
                    <div class="stat-card-description">
                        <i class='bx bx-users' style="font-size: 1rem;"></i>
                        <span>All members</span>
                    </div>
                </div>
            </div>

            <!-- Active Members Stat -->
            <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
                <div class="stat-card success">
                    <div class="stat-card-icon">
                        <i class='bx bx-user-check'></i>
                    </div>
                    <div class="stat-card-label">Active Members</div>
                    <div class="stat-card-value">{{ $activeMembers }}</div>
                    <div class="stat-card-description">
                        <i class='bx bx-check-circle' style="font-size: 1rem;"></i>
                        <span>Currently active</span>
                    </div>
                </div>
            </div>

            <!-- Inactive Members Stat -->
            <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
                <div class="stat-card info">
                    <div class="stat-card-icon">
                        <i class='bx bx-user-x'></i>
                    </div>
                    <div class="stat-card-label">Inactive Members</div>
                    <div class="stat-card-value">{{ $inactiveMembers }}</div>
                    <div class="stat-card-description">
                        <i class='bx bx-x-circle' style="font-size: 1rem;"></i>
                        <span>Inactive accounts</span>
                    </div>
                </div>
            </div>

            <!-- Total Projects Stat -->
            <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
                <div class="stat-card warning">
                    <div class="stat-card-icon">
                        <i class='bx bx-briefcase'></i>
                    </div>
                    <div class="stat-card-label">Projects</div>
                    <div class="stat-card-value">{{ $totalProjects }}</div>
                    <div class="stat-card-description">
                        <i class='bx bx-project' style="font-size: 1rem;"></i>
                        <span>Total projects</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Members Table -->
        <div class="row">
            <div class="col-12">
                <div class="monitoring-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Project Members</h5>
                        <div style="display:flex;align-items:center;gap:1rem;">
                            <input id="memberSearchInput" type="text" class="form-control" placeholder="Search members..." style="width: 240px; border-radius: 8px;">
                            <select id="divisionFilter" class="form-select" style="width: 180px; border-radius: 8px;">
                                <option value="">All divisions</option>
                                <option value="none">No division</option>
                                @foreach($allUsers->pluck('division')->filter()->unique('id')->sortBy('name') as $division)
                                    <option value="{{ $division->id }}">{{ $division->name }}</option>
                                @endforeach
                            </select>
                            <select id="sectionFilter" class="form-select" style="width: 180px; border-radius: 8px;" disabled>
                                <option value="">All sections</option>
                            </select>
                            <select id="roleFilter" class="form-select" style="width: 150px; border-radius: 8px;">
                                <option value="">All roles</option>
                                <option value="manager">Manager</option>
                                <option value="lead">Lead</option>
                                <option value="member">Member</option>
                                <option value="none">No role</option>
                            </select>
                            <select id="designationFilter" class="form-select" style="width: 190px; border-radius: 8px;">
                                <option value="">All designations</option>
                                <option value="none">No designation</option>
                                @foreach($designations as $designation)
                                    <option value="{{ $designation->id }}">{{ $designation->name }}</option>
                                @endforeach
                            </select>
                            <button id="clearFiltersBtn" type="button" class="btn btn-outline-secondary" style="border-radius: 8px; white-space: nowrap;">Clear filters</button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Division</th>
                                    <th>Section</th>
                                    <th>Status</th>
                                    <th id="sortProjectCount" style="cursor:pointer;user-select:none;">NO. OF PROJECT <span id="sortIcon" style="font-size:0.75rem;">&#8597;</span></th>
                                    <th>Roles</th>
                                    <th>Designations</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($allUsers->count() > 0)
                                    @foreach($allUsers as $user)
                                        @php
                                            $userProjects = $projectMembers->where('user_id', $user->id);
                                            $rolePriority = ['manager' => 3, 'lead' => 2, 'member' => 1];
                                            // Role breakdown: count per role, sorted by priority
                                            $roleBreakdown = $userProjects
                                                ->pluck('role')
                                                ->filter()
                                                ->groupBy(fn($r) => $r)
                                                ->map(fn($g, $r) => ['role' => $r, 'count' => $g->count()])
                                                ->sortByDesc(fn($v) => $rolePriority[$v['role']] ?? 0)
                                                ->values();
                                            $allRoles = $roleBreakdown->pluck('role')->toArray();
                                            // Group designations across all projects and count occurrences
                                            $userDesignations = $userProjects
                                                ->flatMap(fn($projectMember) => $projectMember->designations)
                                                ->groupBy('id')
                                                ->map(fn($group) => ['name' => $group->first()->name, 'count' => $group->count()])
                                                ->sortByDesc('count');
                                            $userDesignationIds = $userDesignations->keys()->implode(',');
                                        @endphp
                                        <tr
                                            data-user-id="{{ $user->id }}"
                                            data-division-id="{{ optional($user->division)->id ?? '' }}"
                                            data-section-id="{{ optional($user->section)->id ?? '' }}"
                                            data-section-name="{{ optional($user->section)->name ?? '' }}"
                                            data-roles="{{ implode(',', $allRoles) }}"
                                            data-designation-ids="{{ $userDesignationIds }}"
                                            data-project-count="{{ $userProjects->count() }}"
                                            data-search="{{ strtolower(trim(($user->name ?? ($user->first_name . ' ' . $user->last_name)) . ' ' . (optional($user->section)->name ?? '') . ' ' . (optional($user->division)->name ?? ''))) }}"
                                            style="cursor: pointer;">
                                            <td class="fw-medium">{{ $user->name ?? trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) ?: '-' }}</td>
                                            <td>{{ optional($user->division)->name ?? '-' }}</td>
                                            <td>{{ optional($user->section)->name ?? '-' }}</td>
                                            <td>
                                                @if($user->is_active)
                                                    <span class="badge-status badge-active">Active</span>
                                                @else
                                                    <span class="badge-status badge-inactive">Inactive</span>
                                                @endif
                                            </td>
                                            <td>{{ $userProjects->count() }}</td>
                                            <td>
                                                @if($roleBreakdown->count() > 0)
                                                    @foreach($roleBreakdown as $rb)
                                                        @if($rb['role'] === 'manager')
                                                            <span class="badge" style="background: linear-gradient(135deg, #c48a9c 0%, #d4c07a 100%); color: white; font-weight: 600;">({{ $rb['count'] }})Manager</span>
                                                        @elseif($rb['role'] === 'lead')
                                                            <span class="badge" style="background: linear-gradient(135deg, #c4a1cc 0%, #c47b88 100%); color: white; font-weight: 600;">({{ $rb['count'] }})Lead</span>
                                                        @else
                                                            <span class="badge" style="background: linear-gradient(135deg, #7b8cbe 0%, #8b6ea6 100%); color: white; font-weight: 600;">({{ $rb['count'] }})Member</span>
                                                        @endif
                                                    @endforeach
                                                @else
                                                    <span class="badge" style="background: #f0f1f3; color: #7f8c8d; font-weight: 600;">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($userDesignations->count() > 0)
                                                    @php $desigValues = $userDesignations->values(); @endphp
                                                    @foreach($desigValues->take(3) as $desig)
                                                        <span class="badge badge-desig">({{ $desig['count'] }}){{ $desig['name'] }}</span>
                                                    @endforeach
                                                    @if($desigValues->count() > 3)
                                                        @php $overflowItems = $desigValues->slice(3)->map(fn($d) => '('.$d['count'].')'.$d['name'])->values()->toArray(); @endphp
                                                        <span class="badge badge-desig-more desig-more-badge" data-items="{{ json_encode($overflowItems) }}">+{{ $desigValues->count() - 3 }} more</span>
                                                    @endif
                                                @else
                                                    <span class="badge badge-desig-none">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            No members found.
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
      </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tableRows = document.querySelectorAll('.table tbody tr[data-user-id]');
            const searchInput = document.getElementById('memberSearchInput');
            const divisionFilter = document.getElementById('divisionFilter');
            const sectionFilter = document.getElementById('sectionFilter');
            const roleFilter = document.getElementById('roleFilter');
            const designationFilter = document.getElementById('designationFilter');
            const clearFiltersBtn = document.getElementById('clearFiltersBtn');

            const refreshSectionOptions = () => {
                const divisionValue = divisionFilter?.value || '';
                if (!sectionFilter) return;

                sectionFilter.innerHTML = '';

                // Section is anchored to a specific division choice
                if (!divisionValue || divisionValue === 'none') {
                    sectionFilter.disabled = true;
                    sectionFilter.innerHTML = '<option value="">Select division first</option>';
                    return;
                }

                sectionFilter.disabled = false;
                sectionFilter.innerHTML = '<option value="">All sections</option><option value="none">No section</option>';

                const sectionsById = new Map();
                tableRows.forEach(row => {
                    const rowDivisionId = (row.dataset.divisionId || '').trim();
                    const rowSectionId = (row.dataset.sectionId || '').trim();
                    const rowSectionName = (row.dataset.sectionName || '').trim();
                    if (rowDivisionId === divisionValue && rowSectionId && rowSectionName && !sectionsById.has(rowSectionId)) {
                        sectionsById.set(rowSectionId, rowSectionName);
                    }
                });

                Array.from(sectionsById.entries())
                    .sort((a, b) => a[1].localeCompare(b[1]))
                    .forEach(([id, name]) => {
                        const option = document.createElement('option');
                        option.value = id;
                        option.textContent = name;
                        sectionFilter.appendChild(option);
                    });
            };

            const applyFilters = () => {
                const searchTerm = (searchInput?.value || '').trim().toLowerCase();
                const divisionValue = divisionFilter?.value || '';
                const sectionValue = sectionFilter?.value || '';
                const roleValue = roleFilter?.value || '';
                const designationValue = designationFilter?.value || '';

                tableRows.forEach(row => {
                    const rowSearch = row.dataset.search || '';
                    const rowDivisionId = (row.dataset.divisionId || '').trim();
                    const rowSectionId = (row.dataset.sectionId || '').trim();
                    const rowRoles = (row.dataset.roles || '').split(',').map(r => r.trim()).filter(Boolean);
                    const rowDesignationIds = (row.dataset.designationIds || '')
                        .split(',')
                        .map(id => id.trim())
                        .filter(Boolean);

                    const searchMatch = !searchTerm || rowSearch.includes(searchTerm);
                    const divisionMatch = !divisionValue || (divisionValue === 'none' ? !rowDivisionId : rowDivisionId === divisionValue);
                    const sectionMatch = sectionFilter?.disabled
                        ? true
                        : (!sectionValue || (sectionValue === 'none' ? !rowSectionId : rowSectionId === sectionValue));
                    const roleMatch = !roleValue || (roleValue === 'none' ? rowRoles.length === 0 : rowRoles.includes(roleValue));

                    let designationMatch = true;
                    if (designationValue === 'none') {
                        designationMatch = rowDesignationIds.length === 0;
                    } else if (designationValue) {
                        designationMatch = rowDesignationIds.includes(designationValue);
                    }

                    row.style.display = (searchMatch && divisionMatch && sectionMatch && roleMatch && designationMatch) ? '' : 'none';
                });
            };

            if (searchInput) searchInput.addEventListener('input', applyFilters);
            if (divisionFilter) {
                divisionFilter.addEventListener('change', () => {
                    if (sectionFilter) sectionFilter.value = '';
                    refreshSectionOptions();
                    applyFilters();
                });
            }
            if (sectionFilter) sectionFilter.addEventListener('change', applyFilters);
            if (roleFilter) roleFilter.addEventListener('change', applyFilters);
            if (designationFilter) designationFilter.addEventListener('change', applyFilters);
            if (clearFiltersBtn) {
                clearFiltersBtn.addEventListener('click', () => {
                    if (searchInput) searchInput.value = '';
                    if (divisionFilter) divisionFilter.value = '';
                    if (sectionFilter) sectionFilter.value = '';
                    if (roleFilter) roleFilter.value = '';
                    if (designationFilter) designationFilter.value = '';
                    refreshSectionOptions();
                    applyFilters();
                });
            }

            refreshSectionOptions();

            // Sort by project count
            let sortDir = null; // null = default, 'asc', 'desc'
            const tbody = document.querySelector('.table tbody');
            const sortBtn = document.getElementById('sortProjectCount');
            const sortIcon = document.getElementById('sortIcon');
            const originalOrder = Array.from(tableRows);

            if (sortBtn) {
                sortBtn.addEventListener('click', function() {
                    if (sortDir === null || sortDir === 'desc') {
                        sortDir = 'asc';
                        sortIcon.innerHTML = '&#8593;';
                    } else if (sortDir === 'asc') {
                        sortDir = 'desc';
                        sortIcon.innerHTML = '&#8595;';
                    }
                    const sorted = Array.from(tableRows).sort((a, b) => {
                        const aVal = parseInt(a.dataset.projectCount || 0);
                        const bVal = parseInt(b.dataset.projectCount || 0);
                        return sortDir === 'asc' ? aVal - bVal : bVal - aVal;
                    });
                    sorted.forEach(row => tbody.appendChild(row));
                });
            }

            tableRows.forEach(row => {
                row.style.cursor = 'pointer';
                row.addEventListener('click', function() {
                    const userId = this.dataset.userId;
                    if (userId) {
                        window.location.href = `/users/${userId}?from=project-member-monitoring`;
                    }
                });
            });

            // Custom hover tooltip for +more designation badges
            // Custom popover for +more designation badges
            const desigPopover = document.createElement('div');
            desigPopover.id = 'desig-popover';
            desigPopover.innerHTML = '<div class="desig-popover-title">More Designations</div><ul id="desig-popover-list"></ul>';
            document.body.appendChild(desigPopover);
            const desigPopoverList = desigPopover.querySelector('#desig-popover-list');

            let activeDesigBadge = null;
            document.querySelectorAll('.desig-more-badge').forEach(badge => {
                badge.addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (activeDesigBadge === this && desigPopover.style.display === 'block') {
                        desigPopover.style.display = 'none';
                        activeDesigBadge = null;
                        return;
                    }
                    activeDesigBadge = this;
                    const items = JSON.parse(this.dataset.items || '[]');
                    desigPopoverList.innerHTML = items.map(i => `<li>${i}</li>`).join('');
                    const rect = this.getBoundingClientRect();
                    desigPopover.style.display = 'block';
                    desigPopover.style.left = (rect.left + window.scrollX) + 'px';
                    desigPopover.style.top = (rect.bottom + window.scrollY + 6) + 'px';
                });
            });

            document.addEventListener('click', function() {
                desigPopover.style.display = 'none';
                activeDesigBadge = null;
            });
        });
    </script>
@endsection
