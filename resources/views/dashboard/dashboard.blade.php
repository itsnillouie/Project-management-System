@extends('layouts/contentNavbarLayoutPMS')

@section('title', 'Dashboard - Project Management')

@section('vendor-style')
  @vite('resources/assets/vendor/libs/apex-charts/apex-charts.scss')
  @vite('resources/css/dashboard-enhanced.css')
@endsection

@section('vendor-script')
  @vite('resources/assets/vendor/libs/apex-charts/apexcharts.js')
@endsection

@section('page-script')
  @vite('resources/assets/js/dashboards-analytics.js')
@endsection

@section('content')
  <style>
    .dashboard-page {
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      min-height: 100vh;
      padding: 1rem 0;
    }

    /* Dark mode overrides */
    html.dark-mode .dashboard-page,
    html[data-theme='dark'] .dashboard-page {
      background: transparent;
    }

    html.dark-mode .quick-actions-card,
    html[data-theme='dark'] .quick-actions-card {
      background: #132d44 !important;
      border-color: rgba(84, 153, 255, 0.15) !important;
    }

    html.dark-mode .quick-actions-card .card-title,
    html[data-theme='dark'] .quick-actions-card .card-title {
      color: #d4e8f0 !important;
    }

    html.dark-mode .quick-actions-card .text-muted,
    html[data-theme='dark'] .quick-actions-card .text-muted {
      color: #7a9fb8 !important;
    }

    html.dark-mode .quick-action-btn,
    html[data-theme='dark'] .quick-action-btn {
      border-color: rgba(84, 153, 255, 0.25) !important;
      color: #d4e8f0 !important;
    }

    html.dark-mode .quick-action-btn:hover,
    html[data-theme='dark'] .quick-action-btn:hover {
      background: #1f4f6f !important;
      border-color: rgba(84, 153, 255, 0.4) !important;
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

    html.dark-mode .stat-card:hover .stat-card-value,
    html[data-theme='dark'] .stat-card:hover .stat-card-value {
      color: #667eea !important;
    }

    html.dark-mode .project-card,
    html[data-theme='dark'] .project-card {
      background: #132d44 !important;
      border-color: rgba(84, 153, 255, 0.15) !important;
    }

    html.dark-mode .project-info h6,
    html[data-theme='dark'] .project-info h6 {
      color: #d4e8f0 !important;
    }

    html.dark-mode .project-role,
    html.dark-mode .project-stat,
    html[data-theme='dark'] .project-role,
    html[data-theme='dark'] .project-stat {
      color: #7a9fb8 !important;
    }

    html.dark-mode .project-stat strong,
    html[data-theme='dark'] .project-stat strong {
      color: #d4e8f0 !important;
    }

    html.dark-mode .project-stats,
    html[data-theme='dark'] .project-stats {
      border-color: rgba(84, 153, 255, 0.15) !important;
    }

    html.dark-mode .monitoring-card,
    html[data-theme='dark'] .monitoring-card {
      background: #132d44 !important;
      border-color: rgba(84, 153, 255, 0.15) !important;
      color: #d4e8f0 !important;
    }

    html.dark-mode .empty-state h5,
    html[data-theme='dark'] .empty-state h5 {
      color: #d4e8f0 !important;
    }

    html.dark-mode .empty-state p,
    html[data-theme='dark'] .empty-state p {
      color: #7a9fb8 !important;
    }
  </style>
  <div class="dashboard-page">
  <div class="mx-auto" style="width: min(100%, calc(100% - 2rem));">
    <!-- Welcome Section -->
    <div class="row align-items-stretch mb-2">
      <!-- Enhanced Welcome Card -->
      <div class="col-lg-8 mb-3">
        <div class="card welcome-card h-100">
          <div class="d-flex align-items-start row">
            <div class="col-sm-7">
              <div class="card-body">
                <h5 class="card-title mb-2" style="font-size: 1.5rem; font-weight: 700;">
                  <i class='bx bx-hand'></i> Welcome back, {{ $user->first_name ?? $user->name }}!
                </h5>
                <p class="mb-3" style="font-size: 0.9rem; opacity: 0.95;">
                  You have <strong style="font-size: 1.1rem;">{{ $ownedProjects->count() + $adminProjects->count() + $memberProjects->count() }}</strong> 
                  total projects. Keep up the great work and stay productive!
                </p>
                {{-- @if(auth()->user()->canPerformCRUD())
                <a href="{{ route('projects.create') }}" class="btn btn-light btn-sm" style="border-radius: 8px; font-weight: 600;">
                  <i class='bx bx-plus'></i> Create New Project
                </a>
                @endif --}}
              </div>
            </div>
            <div class="col-sm-5 text-center text-sm-left d-flex align-items-center justify-content-center">
              <div class="card-body pb-0 px-0 px-md-3">
                <img src="{{asset('assets/img/illustrations/man-with-laptop.png')}}" height="140" class="scaleX-n1-rtl" alt="Welcome User" style="filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.1));">
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Actions Card -->
      <div class="col-lg-4 col-md-12 mb-3">
        <div class="card quick-actions-card h-100">
          <div class="card-body d-flex flex-column h-100" style="padding: 1rem;">
            <div class="mb-2">
              <h6 class="card-title" style="font-weight: 700; color: #2c3e50; font-size: 0.95rem;">Quick Actions</h6>
              <p class="text-muted mb-0" style="font-size: 0.8rem;">Access key features instantly</p>
            </div>
            <div class="d-flex flex-column gap-1 mt-auto">
              @if(auth()->user()->canPerformCRUD())
              <a href="{{ route('projects.create') }}" class="quick-action-btn btn-outline-success">
                <i class='bx bx-plus-circle'></i> Create Project
              </a>
              @endif
              <a href="{{ route('projects.index') }}" class="quick-action-btn btn-outline-primary">
                <i class='bx bx-folder-open'></i> View All Projects
              </a>
              <a href="{{ route('profile.show') }}" class="quick-action-btn btn-outline-info">
                <i class='bx bx-user-circle'></i> My Profile
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Project Statistics Cards -->
    <div class="row mb-3">
      <div class="col-12">
        <div class="section-header">
          @if($isCommand)
            <h5 style="font-size: 1.1rem; margin-bottom: 0.5rem;">Organization at a Glance</h5>
          @elseif($user->hasRole('project.view-division'))
            <h5 style="font-size: 1.1rem; margin-bottom: 0.5rem;">Division at a Glance</h5>
          @elseif($isSectionChief)
            <h5 style="font-size: 1.1rem; margin-bottom: 0.5rem;">Section at a Glance</h5>
          @else
            <h5 style="font-size: 1.1rem; margin-bottom: 0.5rem;">Your Project Summary</h5>
          @endif
        </div>
      </div>

      @if($isCommand)
        {{-- Command Group: org-wide numbers --}}
        @php $orgTotal = $divisionHealth->sum('total'); $orgAvg = $divisionHealth->count() ? (int) round($divisionHealth->avg('avg_completion')) : 0; $orgPersonnel = $divisionHealth->sum('personnel_count'); @endphp
        <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
          <div class="stat-card primary">
            <div class="stat-card-icon"><i class='bx bx-building'></i></div>
            <div class="stat-card-label">Active Divisions</div>
            <div class="stat-card-value">{{ $allDivisions->count() }}</div>
            <div class="stat-card-description"><span>Units under command</span></div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
          <div class="stat-card success">
            <div class="stat-card-icon"><i class='bx bx-folder-open'></i></div>
            <div class="stat-card-label">Total Projects</div>
            <div class="stat-card-value">{{ $orgTotal }}</div>
            <div class="stat-card-description"><span>Across all divisions</span></div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
          @php $avgColor = $orgAvg >= 70 ? 'success' : ($orgAvg >= 40 ? 'warning' : 'danger'); @endphp
          <div class="stat-card {{ $avgColor }}">
            <div class="stat-card-icon"><i class='bx bx-trending-up'></i></div>
            <div class="stat-card-label">Avg Completion</div>
            <div class="stat-card-value">{{ $orgAvg }}%</div>
            <div class="stat-card-description"><span>Organization-wide</span></div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
          <div class="stat-card info">
            <div class="stat-card-icon"><i class='bx bx-group'></i></div>
            <div class="stat-card-label">Total Personnel</div>
            <div class="stat-card-value">{{ $orgPersonnel }}</div>
            <div class="stat-card-description"><span>All divisions combined</span></div>
          </div>
        </div>

      @elseif($user->hasRole('project.view-division'))
        {{-- Division Chief: division-scoped numbers --}}
        @php $divAvgColor = ($divisionStats['avg_completion'] ?? 0) >= 70 ? 'success' : (($divisionStats['avg_completion'] ?? 0) >= 40 ? 'warning' : 'danger'); @endphp
        <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
          <div class="stat-card primary" onclick="openProjectsModal()" style="cursor:pointer;">
            <div class="stat-card-icon"><i class='bx bx-folder-open'></i></div>
            <div class="stat-card-label">Division Projects</div>
            <div class="stat-card-value">{{ $divisionStats['total'] ?? 0 }}</div>
            <div class="stat-card-description"><span>Under your supervision</span></div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
          <div class="stat-card {{ $divAvgColor }}">
            <div class="stat-card-icon"><i class='bx bx-trending-up'></i></div>
            <div class="stat-card-label">Avg Completion</div>
            <div class="stat-card-value">{{ $divisionStats['avg_completion'] ?? 0 }}%</div>
            <div class="stat-card-description"><span>Across division projects</span></div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
          <div class="stat-card info" onclick="openPersonnelModal()" style="cursor:pointer;">
            <div class="stat-card-icon"><i class='bx bx-group'></i></div>
            <div class="stat-card-label">Personnel</div>
            <div class="stat-card-value">{{ $divisionStats['personnel_count'] ?? 0 }}</div>
            <div class="stat-card-description"><span>Members in your division</span></div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
          <div class="stat-card warning">
            <div class="stat-card-icon"><i class='bx bx-git-branch'></i></div>
            <div class="stat-card-label">Sections</div>
            <div class="stat-card-value">{{ $divisionSections->count() }}</div>
            <div class="stat-card-description"><span>In your division</span></div>
          </div>
        </div>

      @elseif($isSectionChief)
        {{-- Section Chief: section-scoped numbers --}}
        @php $secAvgColor = ($sectionStats['avg_completion'] ?? 0) >= 70 ? 'success' : (($sectionStats['avg_completion'] ?? 0) >= 40 ? 'warning' : 'danger'); @endphp
        <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
          <div class="stat-card primary">
            <div class="stat-card-icon"><i class='bx bx-folder-open'></i></div>
            <div class="stat-card-label">Section Projects</div>
            <div class="stat-card-value">{{ $sectionStats['total'] ?? 0 }}</div>
            <div class="stat-card-description"><span>In your section</span></div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
          <div class="stat-card {{ $secAvgColor }}">
            <div class="stat-card-icon"><i class='bx bx-trending-up'></i></div>
            <div class="stat-card-label">Avg Completion</div>
            <div class="stat-card-value">{{ $sectionStats['avg_completion'] ?? 0 }}%</div>
            <div class="stat-card-description"><span>Across section projects</span></div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
          <div class="stat-card danger">
            <div class="stat-card-icon"><i class='bx bx-time-five'></i></div>
            <div class="stat-card-label">Overdue</div>
            <div class="stat-card-value">{{ $sectionStats['overdue'] ?? 0 }}</div>
            <div class="stat-card-description"><span>Past target date</span></div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
          <div class="stat-card info">
            <div class="stat-card-icon"><i class='bx bx-group'></i></div>
            <div class="stat-card-label">Personnel</div>
            <div class="stat-card-value">{{ $sectionStats['personnel_count'] ?? 0 }}</div>
            <div class="stat-card-description"><span>Members in your section</span></div>
          </div>
        </div>

      @else
        {{-- Regular user: personal project counts --}}
        <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
          <div class="stat-card success" onclick="window.location='{{ route('projects.index', ['filter' => 'owned']) }}'" style="cursor: pointer;">
            <div class="stat-card-icon"><i class='bx bx-pie-chart-alt-2'></i></div>
            <div class="stat-card-label">Owned Projects</div>
            <div class="stat-card-value">{{ $ownedProjects->count() }}</div>
            <div class="stat-card-description"><i class='bx bx-up-arrow-alt' style="font-size: 1rem;"></i><span>Projects you manage</span></div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
          <div class="stat-card info" onclick="window.location='{{ route('projects.index', ['filter' => 'admin']) }}'" style="cursor: pointer;">
            <div class="stat-card-icon"><i class='bx bx-shield'></i></div>
            <div class="stat-card-label">Admin Projects</div>
            <div class="stat-card-value">{{ $adminProjects->count() }}</div>
            <div class="stat-card-description"><i class='bx bx-shield' style="font-size: 1rem;"></i><span>Projects you admin</span></div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
          <div class="stat-card warning" onclick="window.location='{{ route('projects.index', ['filter' => 'member']) }}'" style="cursor: pointer;">
            <div class="stat-card-icon"><i class='bx bx-user-check'></i></div>
            <div class="stat-card-label">Member Projects</div>
            <div class="stat-card-value">{{ $memberProjects->count() }}</div>
            <div class="stat-card-description"><i class='bx bx-group' style="font-size: 1rem;"></i><span>You participate in</span></div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 mb-2">
          <div class="stat-card primary" onclick="window.location='{{ route('projects.index') }}'" style="cursor: pointer;">
            <div class="stat-card-icon"><i class='bx bx-trending-up'></i></div>
            <div class="stat-card-label">Total Projects</div>
            <div class="stat-card-value">{{ $ownedProjects->count() + $adminProjects->count() + $memberProjects->count() }}</div>
            <div class="stat-card-description"><i class='bx bx-project' style="font-size: 1rem;"></i><span>All your projects</span></div>
          </div>
        </div>
      @endif
    </div>

  @if($isSectionChief)
    <!-- Section Chief: Status Breakdown + Workload -->
    <div class="row mb-3">
      {{-- Status breakdown --}}
      <div class="col-md-6 mb-2">
        <div class="card h-100">
          <div class="card-header" style="border-bottom: 2px solid #f0f1f3;">
            <h6 class="card-title mb-0" style="font-weight: 700; color: #2c3e50;">
              <i class='bx bx-pie-chart-alt-2' style="color: #667eea;"></i> Projects by Status
            </h6>
          </div>
          <div class="card-body d-flex flex-column justify-content-center" style="padding: 1rem;">
            @if(empty($sectionStats['by_status']) || $sectionStats['by_status']->isEmpty())
              <p class="text-muted text-center mb-0">No projects in this section yet.</p>
            @else
              @foreach($sectionStats['by_status'] as $statusName => $info)
                @php $pct = $sectionStats['total'] > 0 ? round(($info['count'] / $sectionStats['total']) * 100) : 0; @endphp
                <div class="mb-2">
                  <div class="d-flex justify-content-between mb-1">
                    <span style="font-weight: 600; font-size: 0.85rem; color: #2c3e50;">{{ $statusName ?: 'Unknown' }}</span>
                    <span style="font-weight: 700; font-size: 0.85rem; color: {{ $info['color'] }};">{{ $info['count'] }}</span>
                  </div>
                  <div style="height: 8px; background: #f0f1f3; border-radius: 99px; overflow: hidden;">
                    <div style="width: {{ $pct }}%; height: 100%; background: {{ $info['color'] }}; border-radius: 99px; transition: width 0.6s ease;"></div>
                  </div>
                </div>
              @endforeach
            @endif
          </div>
        </div>
      </div>
      {{-- Top Workload --}}
      <div class="col-md-6 mb-2">
        <div class="card h-100">
          <div class="card-header" style="border-bottom: 2px solid #f0f1f3;">
            <h6 class="card-title mb-0" style="font-weight: 700; color: #2c3e50;">
              <i class='bx bx-trending-up' style="color: #667eea;"></i> Personnel Workload
            </h6>
          </div>
          <div class="card-body" style="padding: 0.75rem;">
            @if(empty($sectionStats['top_workload']) || $sectionStats['top_workload']->isEmpty())
              <p class="text-muted text-center mb-0" style="font-size: 0.85rem;">No personnel data.</p>
            @else
              @foreach($sectionStats['top_workload'] as $person)
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <div style="font-size: 0.85rem;">
                    <div style="font-weight: 600; color: #2c3e50;">{{ $person['name'] }}</div>
                    <small class="text-muted">{{ $person['title'] }}</small>
                  </div>
                  <div style="background: #667eea; color: white; padding: 0.3rem 0.6rem; border-radius: 6px; font-weight: 700; font-size: 0.8rem;">
                    {{ $person['total_projects'] }}
                  </div>
                </div>
              @endforeach
            @endif
          </div>
        </div>
      </div>
    </div>
    {{-- Overdue & Stalled alerts --}}
    @if(($sectionStats['overdue'] ?? 0) > 0 || ($sectionStats['stalled'] ?? 0) > 0)
      <div class="row mb-3">
        @if(($sectionStats['overdue'] ?? 0) > 0)
          <div class="col-md-6 mb-2">
            <div class="card" style="border-left: 4px solid #EF4444;">
              <div class="card-body text-center" style="padding: 1rem;">
                <div style="font-size: 1.8rem; font-weight: 700; color: #EF4444;">{{ $sectionStats['overdue'] }}</div>
                <small class="text-muted">Overdue Projects</small>
              </div>
            </div>
          </div>
        @endif
        @if(($sectionStats['stalled'] ?? 0) > 0)
          <div class="col-md-6 mb-2">
            <div class="card" style="border-left: 4px solid #F59E0B;">
              <div class="card-body text-center" style="padding: 1rem;">
                <div style="font-size: 1.8rem; font-weight: 700; color: #F59E0B;">{{ $sectionStats['stalled'] }}</div>
                <small class="text-muted">Stalled Projects</small>
              </div>
            </div>
          </div>
        @endif
      </div>
    @endif
  @endif

  @if($user->hasRole('project.view-division') && !$user->hasRole('module.cross-division.access'))
    <!-- Division Chief: Status Breakdown + Sections + Modals -->
    <div class="row mb-3">
      {{-- Status breakdown --}}
      <div class="col-md-6 mb-2">
        <div class="card h-100">
          <div class="card-header" style="border-bottom: 2px solid #f0f1f3;">
            <h6 class="card-title mb-0" style="font-weight: 700; color: #2c3e50;">
              <i class='bx bx-pie-chart-alt-2' style="color: #667eea;"></i> Projects by Status
            </h6>
          </div>
          <div class="card-body d-flex flex-column justify-content-center" style="padding: 1rem;">
            @if(empty($divisionStats['by_status']) || $divisionStats['by_status']->isEmpty())
              <p class="text-muted text-center mb-0">No projects in this division yet.</p>
            @else
              @foreach($divisionStats['by_status'] as $statusName => $info)
                @php $pct = $divisionStats['total'] > 0 ? round(($info['count'] / $divisionStats['total']) * 100) : 0; @endphp
                <div class="mb-2">
                  <div class="d-flex justify-content-between mb-1">
                    <span style="font-weight: 600; font-size: 0.85rem; color: #2c3e50;">{{ $statusName ?: 'Unknown' }}</span>
                    <span style="font-weight: 700; font-size: 0.85rem; color: {{ $info['color'] }};">{{ $info['count'] }}</span>
                  </div>
                  <div style="height: 8px; background: #f0f1f3; border-radius: 99px; overflow: hidden;">
                    <div style="width: {{ $pct }}%; height: 100%; background: {{ $info['color'] }}; border-radius: 99px; transition: width 0.6s ease;"></div>
                  </div>
                </div>
              @endforeach
            @endif
          </div>
        </div>
      </div>
      {{-- Sections --}}
      <div class="col-md-6 mb-2">
        <div class="card h-100">
          <div class="card-header" style="border-bottom: 2px solid #f0f1f3;">
            <h6 class="card-title mb-0" style="font-weight: 700; color: #2c3e50;">
              <i class='bx bx-git-branch' style="color: #667eea;"></i> Sections
            </h6>
          </div>
          <div class="card-body" style="padding: 1rem;">
            @if($divisionSections->isEmpty())
              <p class="text-muted text-center mb-0">No sections found.</p>
            @else
              <div class="row g-2">
                @foreach($divisionSections as $sec)
                  <div class="col-sm-6">
                    <div class="d-flex align-items-center p-2" style="border: 1px solid #f0f1f3; border-radius: 8px;">
                      <div style="width: 28px; height: 28px; border-radius: 6px; background: linear-gradient(135deg, #667eea, #764ba2); display:flex; align-items:center; justify-content:center; color:#fff; font-size:0.75rem; flex-shrink:0; margin-right:0.5rem;">
                        <i class='bx bx-git-branch'></i>
                      </div>
                      <div>
                        <div style="font-weight: 600; font-size: 0.82rem; color: #2c3e50; line-height: 1.2;">{{ $sec->name }}</div>
                        <small class="text-muted" style="font-size: 0.75rem;">{{ $sec->users_count }} member{{ $sec->users_count !== 1 ? 's' : '' }}</small>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
    <div class="row mb-3">
      {{-- Overdue & Stalled --}}
      <div class="col-md-6 col-lg-3 mb-2">
        <div class="card h-100" style="border-left: 4px solid #EF4444;">
          <div class="card-body text-center" style="padding: 1rem;">
            <div style="font-size: 1.8rem; font-weight: 700; color: #EF4444;">{{ $divisionStats['overdue'] ?? 0 }}</div>
            <small class="text-muted">Overdue Projects</small>
            <p class="mb-0" style="font-size: 0.75rem; color: #7f8c8d; margin-top: 0.5rem;">Past target date</p>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3 mb-2">
        <div class="card h-100" style="border-left: 4px solid #F59E0B;">
          <div class="card-body text-center" style="padding: 1rem;">
            <div style="font-size: 1.8rem; font-weight: 700; color: #F59E0B;">{{ $divisionStats['stalled'] ?? 0 }}</div>
            <small class="text-muted">Stalled Projects</small>
            <p class="mb-0" style="font-size: 0.75rem; color: #7f8c8d; margin-top: 0.5rem;">No progress started</p>
          </div>
        </div>
      </div>
      {{-- Top Workload --}}
      <div class="col-md-6 col-lg-6 mb-2">
        <div class="card h-100">
          <div class="card-header" style="border-bottom: 2px solid #f0f1f3;">
            <h6 class="card-title mb-0" style="font-weight: 700; color: #2c3e50;">
              <i class='bx bx-trending-up' style="color: #667eea;"></i> Top Workload
            </h6>
          </div>
          <div class="card-body" style="padding: 0.75rem;">
            @if(empty($divisionStats['top_workload']) || $divisionStats['top_workload']->isEmpty())
              <p class="text-muted text-center mb-0" style="font-size: 0.85rem;">No personnel data.</p>
            @else
              @foreach($divisionStats['top_workload'] as $person)
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <div style="font-size: 0.85rem;">
                    <div style="font-weight: 600; color: #2c3e50;">{{ $person['name'] }}</div>
                    <small class="text-muted">{{ $person['title'] }}</small>
                  </div>
                  <div style="background: #667eea; color: white; padding: 0.3rem 0.6rem; border-radius: 6px; font-weight: 700; font-size: 0.8rem;">
                    {{ $person['total_projects'] }}
                  </div>
                </div>
              @endforeach
            @endif
          </div>
        </div>
      </div>
    </div>
    <div class="row mb-3">
      <div class="col-12 d-flex gap-2">
        <button onclick="openProjectsModal()" class="btn btn-primary btn-sm" style="border-radius: 8px; font-weight: 600;">
          <i class='bx bx-folder-open'></i> View Division Projects
        </button>
        <button onclick="openPersonnelModal()" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px; font-weight: 600;">
          <i class='bx bx-group'></i> View Personnel
        </button>
      </div>
    </div>
  @endif

  @if($isCommand)
    <!-- Command Group: per-division health cards -->
    <div class="row mb-3">
      <div class="col-12">
        <div class="section-header">
          <h5 style="font-size: 1.1rem; margin-bottom: 0.5rem;">Division Health</h5>
        </div>
      </div>
      @if($divisionHealth->isEmpty())
        <div class="col-12">
          <div class="card"><div class="card-body text-center text-muted py-4">No division data available.</div></div>
        </div>
      @else
        @foreach($divisionHealth as $health)
          @php
            $hc = $health['avg_completion'] >= 70 ? '#10B981' : ($health['avg_completion'] >= 40 ? '#F59E0B' : '#EF4444');
            $label = $health['avg_completion'] >= 70 ? 'On Track' : ($health['avg_completion'] >= 40 ? 'Needs Attention' : 'At Risk');
            $onHoldCount = collect($health['by_status'])
              ->filter(fn($sInfo, $sName) => strtolower((string) $sName) === 'on hold')
              ->sum('count');
          @endphp
          <div class="col-md-6 col-lg-4 mb-2">
            <div class="card h-100" style="border-top: 4px solid {{ $hc }};">
              <div class="card-body" style="padding: 1rem;">
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <div>
                    <h6 class="mb-0" style="font-weight: 700; color: #2c3e50; font-size: 0.95rem;">{{ $health['name'] }}</h6>
                    <small class="text-muted" style="font-size: 0.75rem;">Chief: {{ $health['division_chief'] ?? 'Unassigned' }}</small>
                  </div>
                  <span class="badge" style="background: {{ $hc }}20; color: {{ $hc }}; font-weight: 700; font-size: 0.75rem; padding: 0.3rem 0.6rem; border-radius: 6px;">{{ $label }}</span>
                </div>
                <div class="mb-2" style="display: flex; align-items: baseline; justify-content: space-between;">
                  <small class="text-muted" style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.04em;">Completion</small>
                  <span style="font-weight: 800; color: {{ $hc }}; font-size: 1rem; line-height: 1;">{{ $health['avg_completion'] }}%</span>
                </div>
                <div class="mb-3">
                  <div style="height: 10px; background: #f0f1f3; border-radius: 99px; overflow: hidden;">
                    <div style="width: {{ $health['avg_completion'] }}%; height: 100%; background: {{ $hc }}; border-radius: 99px; transition: width 0.6s ease;"></div>
                  </div>
                </div>
                <div class="d-flex flex-wrap" style="gap: 0.45rem;">
                  <span class="badge" style="background: #f3f4f6; color: #374151; font-size: 0.73rem; font-weight: 700; padding: 0.38rem 0.55rem; border-radius: 7px;">Projects: {{ $health['total'] }}</span>
                  <span class="badge" style="background: #f3f4f6; color: #374151; font-size: 0.73rem; font-weight: 700; padding: 0.38rem 0.55rem; border-radius: 7px;">Personnel: {{ $health['personnel_count'] }}</span>
                  @if($health['overdue'] > 0)
                    <span class="badge" style="background: #FEF2F2; color: #DC2626; font-size: 0.73rem; font-weight: 700; padding: 0.38rem 0.55rem; border-radius: 7px;">Overdue: {{ $health['overdue'] }}</span>
                  @endif
                  @if($onHoldCount > 0)
                    <span class="badge" style="background: #FFF7ED; color: #D97706; font-size: 0.73rem; font-weight: 700; padding: 0.38rem 0.55rem; border-radius: 7px;">On Hold: {{ $onHoldCount }}</span>
                  @endif
                </div>
              </div>
            </div>
          </div>
        @endforeach
      @endif
    </div>
  @endif

  <!-- Your Projects Overview -->
  <div class="row mb-3">
    <div class="col-12">
      <div class="section-header">
        <h5 style="font-size: 1.1rem; margin-bottom: 0.5rem;">Your Active Projects</h5>
      </div>
      <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between" style="border-bottom: 2px solid #f0f1f3;">
          <h6 class="card-title mb-0" style="font-weight: 700; color: #2c3e50;">Projects Dashboard</h6>
          <div class="dropdown">
            <button class="btn btn-sm text-muted p-0" type="button" id="projectFilter" data-bs-toggle="dropdown"
              aria-haspopup="true" aria-expanded="false">
              <i class="bx bx-dots-vertical-rounded bx-lg"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="projectFilter">
              <a class="dropdown-item" href="{{ route('projects.index') }}">
                <i class='bx bx-folder-open'></i> View All Projects
              </a>
              @if(auth()->user()->canPerformCRUD())
              <a class="dropdown-item" href="{{ route('projects.create') }}">
                <i class='bx bx-plus'></i> Create New Project
              </a>
              @endif
            </div>
          </div>
        </div>
        <div class="card-body">
          @if($ownedProjects->count() > 0 || $adminProjects->count() > 0 || $memberProjects->count() > 0)
            <div class="row">
              <!-- Owned Projects -->
              @foreach($ownedProjects as $project)
                @if($project && $project->color)
                  <div class="col-md-6 col-lg-3 col-xl-3 mb-2">
                    <div class="project-card card h-100" style="--project-color: {{ $project->color }};">
                      <div class="card-body d-flex flex-column h-100">
                        <div class="project-header">
                          <div class="project-avatar" style="background: {{ $project->color }};">
                            {{ strtoupper(substr($project->name, 0, 1)) }}
                          </div>
                          <div class="project-info flex-grow-1">
                            <h6>{{ Str::limit($project->name, 20) }}</h6>
                            <small class="project-role">Project Owner</small>
                          </div>
                          <span class="project-badge badge-owner">Owner</span>
                        </div>
                        <div class="project-stats">
                          <div class="project-stat">
                            <i class='bx bx-list-check' style="font-size: 1rem;"></i>
                            <span><strong>{{ $project->todos->count() }}</strong> todos</span>
                          </div>
                          <div class="project-stat">
                            <i class='bx bx-group' style="font-size: 1rem;"></i>
                            <span><strong>{{ $project->members->count() }}</strong> members</span>
                          </div>
                        </div>
                        <a href="{{ route('todos.index', ['project' => $project->id, 'from' => 'dashboard']) }}"
                          class="project-action btn" style="background: {{ $project->color }}20; color: {{ $project->color }}; border: 2px solid {{ $project->color }}; font-weight: 600;">
                          <i class='bx bx-arrow-to-right'></i> View Project
                        </a>
                      </div>
                    </div>
                  </div>
                @endif
              @endforeach

              <!-- Admin Projects -->
              @foreach($adminProjects as $project)
                @if($project && $project->color)
                  <div class="col-md-6 col-lg-3 col-xl-3 mb-2">
                    <div class="project-card card h-100" style="--project-color: {{ $project->color }};">
                      <div class="card-body d-flex flex-column h-100">
                        <div class="project-header">
                          <div class="project-avatar" style="background: linear-gradient(135deg, {{ $project->color }} 0%, {{ $project->color }}dd 100%);">
                            {{ strtoupper(substr($project->name, 0, 1)) }}
                          </div>
                          <div class="project-info flex-grow-1">
                            <h6>{{ Str::limit($project->name, 20) }}</h6>
                            <small class="project-role">Project Admin</small>
                          </div>
                          <span class="project-badge badge-admin">Admin</span>
                        </div>
                        <div class="project-stats">
                          <div class="project-stat">
                            <i class='bx bx-list-check' style="font-size: 1rem;"></i>
                            <span><strong>{{ $project->todos->count() }}</strong> todos</span>
                          </div>
                          <div class="project-stat">
                            <i class='bx bx-group' style="font-size: 1rem;"></i>
                            <span><strong>{{ $project->members->count() }}</strong> members</span>
                          </div>
                        </div>
                        <a href="{{ route('todos.index', ['project' => $project->id, 'from' => 'dashboard']) }}"
                          class="project-action btn" style="background: {{ $project->color }}20; color: {{ $project->color }}; border: 2px solid {{ $project->color }}; font-weight: 600;">
                          <i class='bx bx-arrow-to-right'></i> View Project
                        </a>
                      </div>
                    </div>
                  </div>
                @endif
              @endforeach

              <!-- Member Projects -->
              @foreach($memberProjects as $project)
                @if($project && $project->color)
                  <div class="col-md-6 col-lg-3 col-xl-3 mb-2">
                    <div class="project-card card h-100" style="--project-color: {{ $project->color }};">
                      <div class="card-body d-flex flex-column h-100">
                        <div class="project-header">
                          <div class="project-avatar" style="background: linear-gradient(135deg, {{ $project->color }}99 0%, {{ $project->color }}66 100%);">
                            {{ strtoupper(substr($project->name, 0, 1)) }}
                          </div>
                          <div class="project-info flex-grow-1">
                            <h6>{{ Str::limit($project->name, 20) }}</h6>
                            <small class="project-role">Project Member</small>
                          </div>
                          <span class="project-badge badge-member">Member</span>
                        </div>
                        <div class="project-stats">
                          <div class="project-stat">
                            <i class='bx bx-list-check' style="font-size: 1rem;"></i>
                            <span><strong>{{ $project->todos->count() }}</strong> todos</span>
                          </div>
                          <div class="project-stat">
                            <i class='bx bx-group' style="font-size: 1rem;"></i>
                            <span><strong>{{ $project->members->count() }}</strong> members</span>
                          </div>
                        </div>
                        <a href="{{ route('todos.index', ['project' => $project->id, 'from' => 'dashboard']) }}"
                          class="project-action btn" style="background: {{ $project->color }}20; color: {{ $project->color }}; border: 2px solid {{ $project->color }}; font-weight: 600;">
                          <i class='bx bx-arrow-to-right'></i> View Project
                        </a>
                      </div>
                    </div>
                  </div>
                @endif
              @endforeach
            </div>
          @else
            <div class="empty-state" style="padding: 1rem 0.75rem; text-align: center;">
              <div class="avatar" style="width: 60px; height: 60px; margin: 0 auto 0.5rem; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; display: flex; align-items: center; justify-content: center; border-radius: 15px; font-size: 1.5rem;">
                <i class='bx bx-folder-open'></i>
              </div>
              <h5 style="font-size: 1rem; font-weight: 700; color: #2c3e50; margin-bottom: 0.25rem;">No Projects Yet</h5>
              <p style="color: #95a5a6; margin-bottom: 0.75rem; font-size: 0.85rem;">Create your first project to get started!</p>
              @if(auth()->user()->canPerformCRUD())
              <a href="{{ route('projects.create') }}" class="btn btn-primary btn-sm" style="border-radius: 6px; font-weight: 600; padding: 0.4rem 0.8rem; font-size: 0.85rem;">
                <i class='bx bx-plus'></i> Create Project
              </a>
              @endif
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <!-- Division Projects Modal -->
  <div class="modal fade" id="projectsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content" style="border-radius: 12px; border: none;">
        <div class="modal-header" style="border-bottom: 2px solid #f0f1f3; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
          <h5 class="modal-title" id="projectsModalTitle" style="font-weight: 700; color: #2c3e50;">
            <i class='bx bx-folder-open'></i> Division Projects
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" style="padding: 1.5rem;">
          <div class="table-responsive">
            <table class="table table-hover" style="margin-bottom: 0;">
              <thead class="table-light">
                <tr>
                  <th style="font-weight: 700; color: #2c3e50; font-size: 0.85rem;">Project Name</th>
                  <th style="font-weight: 700; color: #2c3e50; font-size: 0.85rem;">Category</th>
                  <th style="font-weight: 700; color: #2c3e50; font-size: 0.85rem;">Type</th>
                  <th style="font-weight: 700; color: #2c3e50; font-size: 0.85rem;">Status</th>
                  <th style="font-weight: 700; color: #2c3e50; font-size: 0.85rem;">Owner</th>
                  <th style="font-weight: 700; color: #2c3e50; font-size: 0.85rem;">Actions</th>
                </tr>
              </thead>
              <tbody>
                @foreach($projects as $project)
                  <tr>
                    <td>
                      <div class="d-flex align-items-center">
                        <div class="avatar avatar-sm me-3">
                          <span class="avatar-initial rounded" style="background: {{ $project->color ?? '#667eea' }}; color: white;">
                            <i class='bx bx-folder'></i>
                          </span>
                        </div>
                        <div>
                          <h6 class="mb-0" style="font-weight: 600;">{{ $project->name }}</h6>
                          <small class="text-muted">{{ Str::limit($project->description, 50) }}</small>
                        </div>
                      </div>
                    </td>
                    <td>{{ $project->projectCategory->name ?? 'No Category' }}</td>
                    <td>{{ $project->projectType->name ?? 'No Type' }}</td>
                    <td>
                      <span class="badge" style="background-color: {{ $project->projectStatus->color ?? '#6B7280' }}20; color: {{ $project->projectStatus->color ?? '#6B7280' }}; font-weight: 600;">
                        {{ $project->projectStatus->name ?? 'No Status' }}
                      </span>
                    </td>
                    <td><small style="font-weight: 600;">{{ $project->project_owner }}</small></td>
                    <td>
                      <a href="{{ route('todos.index', ['project' => $project->id, 'from' => 'dashboard']) }}" class="btn btn-sm btn-primary" style="border-radius: 6px;">
                        <i class='bx bx-arrow-to-right'></i> View
                      </a>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Division Personnel Modal -->
  <div class="modal fade" id="personnelModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content" style="border-radius: 12px; border: none;">
        <div class="modal-header" style="border-bottom: 2px solid #f0f1f3; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
          <h5 class="modal-title" id="personnelModalTitle" style="font-weight: 700; color: #2c3e50;">
            <i class='bx bx-group'></i> Division Personnel
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" style="padding: 1.5rem;">
          <div class="table-responsive">
            <table class="table table-hover" style="margin-bottom: 0;">
              <thead class="table-light">
                <tr>
                  <th style="font-weight: 700; color: #2c3e50; font-size: 0.85rem;">Name</th>
                  <th style="font-weight: 700; color: #2c3e50; font-size: 0.85rem;">Title</th>
                  <th style="font-weight: 700; color: #2c3e50; font-size: 0.85rem;">Section</th>
                  <th style="font-weight: 700; color: #2c3e50; font-size: 0.85rem;">Projects</th>
                  <th style="font-weight: 700; color: #2c3e50; font-size: 0.85rem;">Actions</th>
                </tr>
              </thead>
              <tbody>
                @foreach($personnel as $person)
                  <tr>
                    <td>
                      <div class="d-flex align-items-center">
                        <div class="avatar avatar-sm me-3">
                          <span class="avatar-initial rounded bg-label-primary">
                            {{ strtoupper(substr($person['name'], 0, 1)) }}
                          </span>
                        </div>
                        <div>
                          <h6 class="mb-0" style="font-weight: 600;">{{ $person['name'] }}</h6>
                        </div>
                      </div>
                    </td>
                    <td><small style="font-weight: 600;">{{ $person['title'] }}</small></td>
                    <td><small style="font-weight: 600;">{{ $person['section'] }}</small></td>
                    <td>
                      <span class="badge bg-label-info" style="font-weight: 700;">{{ $person['total_projects'] }}</span>
                    </td>
                    <td>
                      <button class="btn btn-sm btn-primary" onclick="viewUserProjects({{ $person['id'] }})" style="border-radius: 6px;">
                        <i class='bx bx-eye'></i> View
                      </button>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- User Projects Modal -->
  <div class="modal fade" id="userProjectsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content" style="border-radius: 12px; border: none;">
        <div class="modal-header" style="border-bottom: 2px solid #f0f1f3; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
          <h5 class="modal-title" id="userProjectsModalTitle" style="font-weight: 700; color: #2c3e50;">
            <i class='bx bx-briefcase'></i> User Projects
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="userProjectsContent" style="padding: 1.5rem;">
          <div class="text-center">
            <div class="spinner-border" role="status" style="color: #667eea;">
              <span class="visually-hidden">Loading...</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  </div> <!-- Close dashboard-page -->

  <script>
    function openProjectsModal() {
      const modal = new bootstrap.Modal(document.getElementById('projectsModal'));
      modal.show();
    }

    function openPersonnelModal() {
      const modal = new bootstrap.Modal(document.getElementById('personnelModal'));
      modal.show();
    }

    function viewUserProjects(userId) {
      const modal = new bootstrap.Modal(document.getElementById('userProjectsModal'));
      const content = document.getElementById('userProjectsContent');
      const title = document.getElementById('userProjectsModalTitle');

      // Show loading state
      content.innerHTML = '<div class="text-center"><div class="spinner-border" role="status" style="color: #667eea;"><span class="visually-hidden">Loading...</span></div></div>';
      title.textContent = 'Loading User Projects...';
      modal.show();

      // Fetch user projects
      fetch(`/dashboard/user-projects/${userId}`)
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            title.textContent = 'User Projects';
            title.innerHTML = '<i class="bx bx-briefcase"></i> ' + data.user_name + ' Projects';
            let html = '<div class="row">';

            data.projects.forEach(project => {
              const bgColor = project.color || '#667eea';
              html += `
                            <div class="col-md-6 col-lg-4 mb-2">
                              <div class="card h-100" style="border-top: 4px solid ${bgColor}; transition: all 0.3s ease;">
                                <div class="card-body" style="padding: 0.75rem;">
                                  <div class="d-flex align-items-center mb-2">
                                    <div class="avatar flex-shrink-0 me-3">
                                      <span class="avatar-initial rounded" style="background: ${bgColor}20; color: ${bgColor};">
                                        <i class='bx bx-folder'></i>
                                      </span>
                                    </div>
                                    <div class="flex-grow-1">
                                      <h6 class="mb-0" style="font-weight: 600;">${project.name}</h6>
                                      <small class="text-muted">${project.user_designation}</small>
                                    </div>
                                    <span class="badge" style="background: ${bgColor}20; color: ${bgColor}; font-weight: 700;">${project.completion_rate}%</span>
                                  </div>
                                  <p class="text-muted mb-2" style="font-size: 0.8rem;">${project.description || 'No description'}</p>
                                  <div class="d-flex justify-content-between align-items-center mb-2\">
                                    <small class="text-muted" style="font-size: 0.75rem;\"><i class='bx bx-list-check'></i> ${project.todos.length} todos</small>
                                  </div>
                                  <a href="/todos?project=${project.id}&from=dashboard" class="btn btn-sm btn-primary w-100" style="border-radius: 6px; font-weight: 600;">
                                    <i class='bx bx-arrow-to-right'></i> View Project
                                  </a>
                                </div>
                              </div>
                            </div>
                          `;
            });

            html += '</div>';
            content.innerHTML = html;
          } else {
            content.innerHTML = '<div class="text-center text-danger"><p><i class="bx bx-error-circle"></i> Error loading projects: ' + data.message + '</p></div>';
          }
        })
        .catch(error => {
          content.innerHTML = '<div class="text-center text-danger"><p><i class="bx bx-error-circle"></i> Error loading projects</p></div>';
        });
    }
  </script>
@endsection