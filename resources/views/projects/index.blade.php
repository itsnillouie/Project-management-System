@extends('layouts/contentNavbarLayoutPMS')

@section('title', 'Projects Management')

@section('vendor-style')
  @vite('resources/assets/vendor/libs/apex-charts/apex-charts.scss')
  <!-- DataTables CSS -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
  <link rel="stylesheet" type="text/css"
    href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.dataTables.min.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">
@endsection

@section('vendor-script')
  @vite('resources/assets/vendor/libs/apex-charts/apexcharts.js')
  <!-- DataTables JS with proper loading order -->
  <script>
    // Wait for jQuery to be available before loading DataTables
    function waitForjQuery(callback, maxAttempts = 100) {
      let attempts = 0;

      function checkjQuery() {
        attempts++;

        if (typeof window.jQuery !== 'undefined' && typeof window.$ !== 'undefined' && window.jQuery.fn) {
          console.log('jQuery is available, loading DataTables...');
          callback();
        } else if (attempts < maxAttempts) {
          console.log('Waiting for jQuery... attempt', attempts);
          setTimeout(checkjQuery, 100);
        } else {
          console.error('jQuery not available after', maxAttempts, 'attempts');
          alert('jQuery is not available. DataTables will not work.');
          return;
        }
      }

      checkjQuery();
    }

    // Load DataTables scripts in sequence to ensure proper loading
    function loadScript(src, callback) {
      const script = document.createElement('script');
      script.type = 'text/javascript';
      script.src = src;
      script.onload = callback;
      script.onerror = function () {
        console.error('Failed to load script:', src);
        if (callback) callback();
      };
      document.head.appendChild(script);
    }

    // Wait for jQuery, then load DataTables scripts in order
    waitForjQuery(function () {
      loadScript('https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js', function () {
        console.log('DataTables core loaded');
        loadScript('https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js', function () {
          console.log('DataTables responsive loaded');
          loadScript('https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js', function () {
            console.log('DataTables buttons loaded');
            loadScript('https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js', function () {
              console.log('JSZip loaded');
              loadScript('https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js', function () {
                console.log('DataTables HTML5 export loaded');
                // All DataTables scripts loaded
                window.dataTablesLoaded = true;
              });
            });
          });
        });
      });
    });

    function applyProjectsThemeClass() {
  const bodyBg = window.getComputedStyle(document.body).backgroundColor;

  const isDark =
    bodyBg.includes('13') ||
    bodyBg.includes('15') ||
    bodyBg.includes('16') ||
    bodyBg.includes('rgb(10') ||
    bodyBg.includes('rgb(15') ||
    document.body.className.toLowerCase().includes('dark') ||
    document.documentElement.className.toLowerCase().includes('dark');

  document.documentElement.classList.toggle('pms-dark-mode', isDark);
}

applyProjectsThemeClass();

const themeObserver = new MutationObserver(applyProjectsThemeClass);
themeObserver.observe(document.documentElement, { attributes: true });
themeObserver.observe(document.body, { attributes: true });
  </script>
@endsection

@section('page-script')
  @php
    $projectMap = $allProjects->mapWithKeys(function ($project) {
        return [(string) $project->id => [
            'id' => $project->id,
            'todos' => $project->todos->values(),
            'members' => $project->members->values(),
        ]];
    })->toArray();
  @endphp

  <style>
    #detailedView .card {
      border-radius: 14px;
      overflow: hidden;
    }

    #detailedView .table-responsive {
      overflow-x: auto;
    }

    #projectsTable {
      min-width: 1200px;
      border-collapse: separate;
      border-spacing: 0;
      margin-bottom: 0;
    }

    #projectsTable thead th,
    #projectsTable tbody td {
      padding: 10px 14px;
      font-size: 0.82rem;
      vertical-align: middle;
    }

    #projectsTable thead th {
      font-size: 0.78rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.3px;
      white-space: nowrap;
    }

    #projectsTable td:nth-child(1) { min-width: 130px; }
    #projectsTable td:nth-child(2) { min-width: 180px; }
    #projectsTable td:nth-child(4),
    #projectsTable td:nth-child(5) { min-width: 150px; }
    #projectsTable td:nth-child(8) {
      min-width: 180px;
      max-width: 180px;
    }
    #projectsTable td:nth-child(9) {
      min-width: 130px;
      max-width: 130px;
    }
    #projectsTable td:nth-child(10) { min-width: 220px; }
    #projectsTable td:nth-child(11) { min-width: 120px; }

    #projectsTable th:nth-child(6),
    #projectsTable td:nth-child(6),
    #projectsTable th:nth-child(7),
    #projectsTable td:nth-child(7),
    #projectsTable th:nth-child(9),
    #projectsTable td:nth-child(9),
    #projectsTable th:nth-child(11),
    #projectsTable td:nth-child(11) {
      text-align: center;
    }

    .project-modules {
      display: flex;
      flex-direction: column;
      gap: 4px;
      max-height: 70px;
      overflow: hidden;
    }

    .module-pill {
      display: block;
      width: 135px;
      font-size: 0.68rem;
      padding: 4px 8px;
      border-radius: 12px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .project-members-list {
      max-height: 70px;
      overflow: hidden;
      font-size: 0.75rem;
    }

    #projectsTable .badge {
      font-size: 0.75rem;
      border-radius: 6px;
      padding: 6px 10px;
    }

    /* LIGHT MODE DEFAULT */
    #detailedView .card,
    #detailedView .card-header,
    #detailedView .card-body,
    #detailedView .card-footer {
      background: #f8fafc;
      color: #334155;
      border-color: #e2e8f0;
    }

    #projectsTable,
    #projectsTable.table,
    #projectsTable.table > :not(caption) > * > * {
      --bs-table-bg: #ffffff;
      --bs-table-color: #334155;
      --bs-table-border-color: #e5e7eb;
      --bs-table-hover-bg: #f8fafc;

      background-color: #ffffff !important;
      color: #334155 !important;
      border-color: #e5e7eb !important;
      box-shadow: none !important;
    }

    #projectsTable thead th {
      background: #f1f5f9 !important;
      color: #334155 !important;
      border-color: #dbe3ea !important;
    }

    .module-pill {
      background: #eef2f7;
      color: #475569;
    }

    .module-pill.completed {
      background: #d1f7e3;
      color: #1b7f4c;
    }

    .module-pill.in_progress {
      background: #dbeafe;
      color: #1e40af;
    }

    .module-pill.pending {
      background: #fef3c7;
      color: #92400e;
    }

    /* DARK MODE: works with your layout background */
    body:has(.layout-navbar) #detailedView .card,
    body:has(.layout-navbar) #detailedView .card-header,
    body:has(.layout-navbar) #detailedView .card-body,
    body:has(.layout-navbar) #detailedView .card-footer,
    body:has(.layout-navbar) #detailedView .table-responsive {
      background: #132f46 !important;
      color: #d7e3ec !important;
      border-color: #2f5973 !important;
    }

    body:has(.layout-navbar) #projectsTable,
    body:has(.layout-navbar) #projectsTable.table,
    body:has(.layout-navbar) #projectsTable.table > :not(caption) > * > * {
      --bs-table-bg: #132f46 !important;
      --bs-table-color: #d7e3ec !important;
      --bs-table-border-color: #2f5973 !important;
      --bs-table-hover-bg: #1d4664 !important;

      background-color: #132f46 !important;
      color: #d7e3ec !important;
      border-color: #2f5973 !important;
      box-shadow: none !important;
    }

    body:has(.layout-navbar) #projectsTable thead th {
      background: #0f2538 !important;
      color: #d7e3ec !important;
      border-color: #2f5973 !important;
    }

    body:has(.layout-navbar) #projectsTable tbody tr:hover td {
      background: #1d4664 !important;
    }

    body:has(.layout-navbar) #detailedView .card-title,
    body:has(.layout-navbar) #detailedView label,
    body:has(.layout-navbar) #infoText {
      color: #d7e3ec !important;
    }

    body:has(.layout-navbar) #projectsTable .module-pill {
      background: #24465e !important;
      color: #d7e3ec !important;
    }

    body:has(.layout-navbar) #projectsTable .text-muted,
    body:has(.layout-navbar) #projectsTable .text-gray-500,
    body:has(.layout-navbar) #projectsTable .text-gray-400 {
      color: #a8bdcc !important;
    }

    #detailedView .card-header {
      gap: 12px;
      flex-wrap: wrap;
    }

    #detailedView .card-header .d-flex.gap-2 {
      flex-wrap: wrap;
      justify-content: flex-end;
    }

    #lengthSelect,
    #searchInput {
      border-radius: 10px;
    }

    #searchInput {
      min-width: 240px;
    }

    #projectsTable .btn-icon {
      width: 32px;
      height: 32px;
      border-radius: 10px;
    }

    #projectsTable .dropdown-menu {
      border-radius: 12px;
      padding: 6px;
    }

    #projectsTable .dropdown-item {
      border-radius: 8px;
      font-size: 0.82rem;
      padding: 8px 10px;
    }

    #projectsTable tbody tr {
      transition: all 0.15s ease;
    }

    #projectsTable tbody tr:hover td {
      background-color: #f1f5f9;
      cursor: pointer;
    }

    #projectsTable .progress {
      background-color: rgba(255,255,255,0.08);
      border-radius: 10px;
    }

    #projectsTable .progress-bar {
      border-radius: 10px;
    }

    #projectsTable td:nth-child(9) {
      min-width: 120px;
      max-width: 120px;
    }

    .project-progress-cell {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .project-progress-bar {
      width: 64px;
      height: 6px;
      background: rgba(255, 255, 255, 0.12);
      border-radius: 999px;
      overflow: hidden;
    }

    .project-progress-bar .progress-bar {
      height: 100%;
      border-radius: 999px;
    }

    .project-progress-text {
      min-width: 42px;
      text-align: right;
      font-size: 0.78rem;
      font-weight: 600;
    }

    .module-more {
      font-size: 0.72rem;
      color: #60a5fa; /* light blue */
      cursor: pointer;
      padding-left: 2px;
    }

    .module-more:hover {
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      #projectsTable thead th,
      #projectsTable tbody td {
        padding: 8px 12px;
        font-size: 0.8rem;
      }
    }
  </style>

  @php
    $projectTableData = $allProjects
      ->reject(fn ($project) => $project->name === 'Personal Tasks')
      ->values()
      ->map(fn ($project) => [
        $project->name ?? 'Untitled',
        $project->description ?? 'No description',
        $project->start_date?->format('Y-m-d') ?? 'Not set',
        $project->target_date?->format('Y-m-d') ?? 'Not set',
        $project->project_owner ?? 'Not set',
        optional($project->projectStatus)->name ?? 'No Status',
        $project->priority ?? 'medium',
        $project->id,
        $project->todos->count(),
        $project->members->count(),
        $project->id,
      ])
      ->toArray();
  @endphp

  <script>
    function waitForJQuery(callback) {
      if (typeof $ !== 'undefined') {
        callback();
        return;
      }

      const checkInterval = setInterval(() => {
        if (typeof $ !== 'undefined') {
          clearInterval(checkInterval);
          callback();
        }
      }, 50);
    }

    function initializeProjectsPage() {
      console.log('Initializing projects page...');

      let projectsTable = null;

      function isValidProjectsView(value) {
        return value === 'tiles' || value === 'detailed';
      }

      function applyProjectsView(selectedView) {
        const isDetailed = selectedView === 'detailed';

        $('#tilesView').toggleClass('d-none', isDetailed);
        $('#detailedView').toggleClass('d-none', !isDetailed);
        $('#exportExcelBtn').toggleClass('d-none', !isDetailed);

        if (isDetailed && projectsTable && typeof projectsTable.columns !== 'undefined') {
          try {
            projectsTable.columns.adjust();
          } catch (error) {
            console.error('Error adjusting DataTable columns for detailed view:', error);
          }
        }
      }

      function setupProjectsViewToggle() {
        const $viewToggle = $('#viewToggle');

        if ($viewToggle.length === 0) {
          console.error('Projects view toggle element not found!');
          return;
        }

        $viewToggle.off('change.projectsView').on('change.projectsView', function () {
          const selectedView = $(this).val();

          if (!isValidProjectsView(selectedView)) {
            console.warn('Invalid projects view selected:', selectedView);
            return;
          }

          localStorage.setItem('projectsViewPreference', selectedView);
          applyProjectsView(selectedView);
        });

        const savedView = localStorage.getItem('projectsViewPreference');
        const initialView = isValidProjectsView(savedView) ? savedView : 'tiles';

        $viewToggle.val(initialView);
        applyProjectsView(initialView);
      }

      // Function to wait for DataTables to load
      function waitForDataTables(callback, maxAttempts = 50) {
        let attempts = 0;

        function checkDataTables() {
          attempts++;

          // Check if our custom loader has finished and DataTables is available
          if (window.dataTablesLoaded && typeof $.fn.DataTable !== 'undefined') {
            console.log('DataTables loaded successfully after', attempts, 'attempts');
            callback();
          } else if (attempts < maxAttempts) {
            console.log('Waiting for DataTables... attempt', attempts);
            setTimeout(checkDataTables, 100);
          } else {
            console.error('DataTables library not loaded after', maxAttempts, 'attempts!');
            alert('DataTables library not loaded. Detailed view will not work.');
            return;
          }
        }

        checkDataTables();
      }

      setupProjectsViewToggle();

      // Wait for DataTables to load, then initialize
      waitForDataTables(function () {
        // Permission flag for Command Group view-only
        const canPerformCRUD = @json(auth()->user()->canPerformCRUD());
        const projectMap = @json($projectMap);

        // Check if jQuery is available
        if (typeof $ === 'undefined') {
          console.error('jQuery is not loaded!');
          alert('jQuery is not loaded. Please refresh the page.');
          return;
        }

        console.log('jQuery and DataTables are available');

        // Check if the table element exists
        if ($('#projectsTable').length === 0) {
          console.error('Projects table element not found!');
          alert('Projects table element not found. Detailed view will not work.');
          return;
        }

        console.log('Projects table element found');

        // Test with a simple DataTable first
        try {
          console.log('Attempting to initialize simple DataTable...');

          const tableData = @json($projectTableData);

          projectsTable = $('#projectsTable').DataTable({
            processing: false,
            serverSide: false,
            data: tableData,
            dom: 'rtp', // Remove default controls, we'll use custom ones
            language: {
              search: "",
              searchPlaceholder: "Search projects...",
              lengthMenu: "Show _MENU_ entries",
              info: "Showing _START_ to _END_ of _TOTAL_ entries",
              infoEmpty: "Showing 0 to 0 of 0 entries",
              infoFiltered: "(filtered from _MAX_ total entries)",
              paginate: {
                first: "First",
                last: "Last",
                next: "Next",
                previous: "Previous"
              }
            },
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            buttons: [
              {
                extend: 'excel',
                text: 'Export to Excel',
                className: 'd-none', // Hide the default button since we have a custom one
                title: 'Projects Data - ' + new Date().toLocaleDateString(),
                exportOptions: {
                  columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9] // Export all columns except Actions
                }
              }
            ],
            columns: [
              { title: 'Project' },
              {
                title: 'Description',
                render: function (data, type, row) {
                  if (type === 'display') {
                  if (data && data.length > 70) {
                    return `<span title="${data}">${data.substring(0, 70)}...</span>`;
                  }

                  return data
                    ? `<span title="${data}">${data}</span>`
                    : '<span class="text-muted">No description</span>';
                  }
                  return data;
                }
              },
              {
                title: 'Start Date',
                render: function (data, type, row) {
                  if (type === 'display') {
                    if (data && data !== 'Not set') {
                      // Convert date string to Month Year format
                      const date = new Date(data);
                      if (!isNaN(date.getTime())) {
                        return date.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
                      }
                    }
                    return data || 'Not set';
                  }
                  return data;
                }
              },
              {
                title: 'Target Date',
                render: function (data, type, row) {
                  if (type === 'display') {
                    if (data && data !== 'Not set') {
                      // Convert date string to Month Year format
                      const date = new Date(data);
                      if (!isNaN(date.getTime())) {
                        return date.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
                      }
                    }
                    return data || 'Not set';
                  }
                  return data;
                }
              },
              {
                title: 'Owner',
                render: function (data, type, row) {
                  if (type === 'display') {
                    if (data && data !== 'Not set') {
                      return data;
                    }
                    return 'Not set';
                  }
                  return data;
                }
              },
              {
                title: 'Status',
                render: function (data, type, row) {
                  if (type === 'display') {
                    if (data && data !== 'No Status') {
                      // Color coding based on status using Bootstrap badges
                      let badgeClass = 'badge bg-label-secondary';

                      switch (data.toLowerCase()) {
                        case 'on going':
                          badgeClass = 'badge bg-label-primary';
                          break;
                        case 'completed':
                          badgeClass = 'badge bg-label-success';
                          break;
                        case 'on hold':
                          badgeClass = 'badge bg-label-warning';
                          break;
                        case 'discontinued':
                          badgeClass = 'badge bg-label-danger';
                          break;
                      }

                      return `<span class="${badgeClass}">${data}</span>`;
                    }
                    return `<span class="badge bg-label-secondary">No Status</span>`;
                  }
                  return data;
                }
              },
              {
                title: 'Priority',
                render: function (data, type, row) {
                  if (type === 'display') {
                    const normalized = (data || 'medium').toLowerCase();
                    let badgeClass = 'badge bg-label-warning';
                    let label = 'Medium';

                    if (normalized === 'high') {
                      badgeClass = 'badge bg-label-danger';
                      label = 'High';
                    } else if (normalized === 'low') {
                      badgeClass = 'badge bg-label-success';
                      label = 'Low';
                    }

                    return `<span class="${badgeClass}">${label}</span>`;
                  }

                  return data;
                }
              },
              {
                title: 'Modules',
                render: function (data, type, row) {
                  if (type === 'display') {
                    const projectId = row[7]; // Project ID
                    const project = projectMap[projectId];

                    if (project && project.todos) {
                      const todos = project.todos;

                      if (todos.length === 0) {
                        return '<span class="text-muted small"><i class="bx bx-minus-circle me-1"></i>No modules</span>';
                      }

                      let modulesHtml = `<div class="project-modules">`;
                      todos.forEach((todo, index) => {
                        if (index >= 2) return;
                        const status = todo.status || 'pending';
                        const completionRate = todo.completion_rate || 0;

                        // Status color coding
                        let statusColor = 'text-gray-600';
                        let statusText = 'Pending';

                        if (status === 'completed') {
                          statusColor = 'text-green-600';
                          statusText = 'Completed';
                        } else if (status === 'in_progress') {
                          statusColor = 'text-blue-600';
                          statusText = 'In Progress';
                        }

                        // Completion rate color coding
                        let rateColor = 'text-red-600';
                        if (completionRate >= 80) {
                          rateColor = 'text-green-600';
                        } else if (completionRate >= 50) {
                          rateColor = 'text-yellow-600';
                        }

                      modulesHtml += `
                      <span class="module-pill ${status}" title="${todo.title || 'Untitled'}">
                        ${todo.title || 'Untitled'}
                      </span>
                      `;
                      });
                    if (todos.length > 2) {
                      const hiddenTitles = todos
                        .slice(2)
                        .map(todo => todo.title || 'Untitled')
                        .join('\n');

                      modulesHtml += `
                        <span class="module-more" title="${hiddenTitles}">
                          +${todos.length - 2} more
                        </span>
                      `;
                    }
                      modulesHtml += '</div>';
                      return modulesHtml;
                    }

                    return '<span class="text-gray-500 text-sm">N/A</span>';
                  }
                  return data;
                }
              },
              {
                title: 'Progress',
                render: function (data, type, row) {
                  if (type === 'display') {
                    // Get the completion rate from the project data
                    const projectId = row[7]; // Project ID
                    const project = projectMap;

                    if (project[projectId]) {
                      const todos = project[projectId].todos || [];

                      if (todos.length === 0) {
                        return '<span class="text-muted small">No progress</span>';
                      }

                      // Use the same weighted calculation as in the backend
                      let weightedCompletion = 0;
                      todos.forEach(function (todo) {
                        let effectiveCompletionRate = 0;

                        // Calculate effective completion rate based on status
                        if (todo.status === 'completed') {
                          effectiveCompletionRate = 100;
                        } else if (todo.status === 'pending') {
                          effectiveCompletionRate = 0;
                        } else {
                          effectiveCompletionRate = todo.completion_rate || 0;
                        }

                        const taskWeight = todo.task_weight || 10;
                        weightedCompletion += (effectiveCompletionRate * taskWeight / 100);
                      });

                      const completionRate = Math.round(weightedCompletion * 100) / 100;

                      let progressClass = 'bg-danger';
                      if (completionRate >= 80) {
                        progressClass = 'bg-success';
                      } else if (completionRate >= 50) {
                        progressClass = 'bg-warning';
                      }

                      return `
                      <div class="project-progress-cell">
                        <div class="project-progress-bar">
                          <div class="progress-bar ${progressClass}" style="width: ${completionRate}%"></div>
                        </div>
                        <span class="project-progress-text">${completionRate}%</span>
                      </div>
                      `;
                    }

                    return '<div class="d-flex align-items-center"><span class="text-muted me-2">N/A</span><div class="progress flex-grow-1" style="height: 6px;"><div class="progress-bar bg-secondary" style="width: 0%"></div></div></div>';
                  }
                  return data;
                }
              },
              {
                title: 'Members',
                render: function (data, type, row) {
                  if (type === 'display') {
                    const projectId = row[7];
                    const project = projectMap;

                    if (project[projectId] && project[projectId].members) {
                      const members = project[projectId].members;

                      if (members.length === 0) {
                        return '<span class="text-muted small"><i class="bx bx-user-x me-1"></i>No members</span>';
                      }

                      let membersHtml = `
                        <div class="project-members-list">
                          <div class="fw-semibold mb-1">${members.length} member${members.length > 1 ? 's' : ''}</div>
                      `;

                      members.forEach((member, index) => {
                        if (index >= 3) return;

                        let firstName = 'Unknown';
                        let lastName = '';
                        let designation = 'No designation';

                        if (member.user) {
                          if (member.user.first_name && member.user.last_name) {
                            firstName = member.user.first_name;
                            lastName = member.user.last_name;
                          } else if (member.user.name) {
                            const nameParts = member.user.name.split(' ');
                            firstName = nameParts[0] || 'Unknown';
                            lastName = nameParts.slice(1).join(' ') || '';
                          }
                        }

                        if (member.designation && member.designation.name) {
                          designation = member.designation.name;
                        }

                        const displayName = lastName ? `${firstName} ${lastName}` : firstName;

                        membersHtml += `
                          <div class="text-truncate small" title="${displayName} (${designation})">
                            • ${displayName}
                          </div>
                        `;
                      });

                      if (members.length > 3) {
                        membersHtml += `<div class="text-muted small">+${members.length - 3} more</div>`;
                      }

                      membersHtml += '</div>';
                      return membersHtml;
                    }

                    return '<span class="text-muted small">N/A</span>';
                  }

                  return data;
                }
              },
              {
                title: 'Actions',
                render: function (data, type, row) {
                  if (type === 'display') {
                    const projectId = row[10]; // Project ID for Actions
                    let html = `
                    <div class="d-flex justify-content-center">
                      <div class="dropdown">
                        <button class="btn btn-sm btn-icon btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                          <i class="bx bx-dots-vertical-rounded"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                          <li>
                            <a class="dropdown-item" href="/todos?project=${projectId}&from=projects">
                              <i class="bx bx-list-ul me-2"></i>View Todos
                            </a>
                          </li>
                    `;

                    if (canPerformCRUD) {
                      html += `
                          <li>
                            <a class="dropdown-item" href="/projects/${projectId}/edit">
                              <i class="bx bx-edit me-2"></i>Edit Project
                            </a>
                          </li>
                          <li>
                            <a class="dropdown-item" href="/project-members/${projectId}">
                              <i class="bx bx-group me-2"></i>Manage Members
                            </a>
                          </li>
                          <li><hr class="dropdown-divider"></li>
                          <li>
                            <a class="dropdown-item text-danger" href="#" onclick="if(confirm('Delete this project?')) { document.getElementById('delete-form-${projectId}').submit(); }">
                              <i class="bx bx-trash me-2"></i>Delete Project
                            </a>
                          </li>

                          <form id="delete-form-${projectId}" action="/projects/${projectId}" method="POST" class="d-none">
                            <input type="hidden" name="_method" value="DELETE">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                          </form>
                      `;
                    }

                    html += `</ul></div></div>`;
                    return html;
                  }
                  return data;
                }
              }
            ],
            pageLength: 10,
            searching: true,
            ordering: true,
            info: true,
            lengthChange: false, // We'll use custom length control
            columnDefs: [
              {
                targets: 10, // Actions column (0-indexed)
                orderable: false,
                searchable: false
              }
            ],
            drawCallback: function (settings) {
              // Update custom info text
              const info = this.api().page.info();
              let infoText;
              if (info.recordsDisplay === 0) {
                infoText = 'No entries found';
              } else {
                infoText = `Showing ${info.start + 1} to ${info.end} of ${info.recordsDisplay} entries`;
                if (info.recordsDisplay !== info.recordsTotal) {
                  infoText += ` (filtered from ${info.recordsTotal} total entries)`;
                }
              }
              $('#infoText').text(infoText);
              // Move DataTables pagination into the custom card footer container
              const $paginate = $('#projectsTable_paginate');
              if ($paginate.length && !$('#paginationContainer').children().length) {
                $('#paginationContainer').append($paginate);
              }
            }
          });

          // Move DataTables pagination into the custom card footer container on first load
          $('#paginationContainer').append($('#projectsTable_paginate'));

          // Custom controls integration
          $('#lengthSelect').on('change', function () {
            projectsTable.page.len(parseInt($(this).val())).draw();
          });

          $('#searchInput').on('keyup', function () {
            projectsTable.search($(this).val()).draw();
          });

          console.log('Simple DataTable initialized successfully');

          // DataTable now uses existing data, no AJAX needed
          console.log('DataTable populated with existing project data');

        } catch (error) {
          console.error('Error initializing DataTable:', error);
          console.error('Error details:', {
            message: error.message,
            stack: error.stack,
            name: error.name
          });
          alert('Error initializing DataTable: ' + error.message + '\n\nCheck console for more details.');
          return;
        }

        // Export to Excel functionality
        $('#exportExcelBtn').on('click', function () {
          if (projectsTable) {
            // Trigger the Excel export
            projectsTable.button('.buttons-excel').trigger();
          }
        });

        applyProjectsView($('#viewToggle').val());
        console.log('Projects page initialization complete');
      }); // End of waitForDataTables callback
    }

    waitForJQuery(initializeProjectsPage);
  </script>
@endsection

@section('content')
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
          <h5 class="card-title m-0 me-2">Projects Management</h5>
          <div class="d-flex gap-2">
            <!-- View Toggle Dropdown -->
            <div class="position-relative">
              <select id="viewToggle" class="form-select">
                <option value="tiles">Tiles View</option>
                <option value="detailed">Detailed View</option>
              </select>
            </div>

            <!-- Create New Project Button -->
            @if(auth()->user()->canPerformCRUD())
            <a href="{{ route('projects.create') }}" class="btn btn-primary">
              <i class='bx bx-plus me-1'></i>Create New Project
            </a>
            @endif

            <!-- Export Button -->
            <button id="exportExcelBtn" class="btn btn-success d-none">
              <i class='bx bx-download me-1'></i>Export to Excel
            </button>
          </div>
        </div>
        <div class="card-body">

          <!-- Tiles View (Default) -->
          <div id="tilesView">
            @if($allProjects->count() > 0)
              <div class="row g-4">
                @foreach($allProjects as $project)
                  <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                      <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between mb-3">
                          <div class="d-flex align-items-center">
                            <div class="avatar avatar-sm me-3">
                              <span class="avatar-initial rounded"
                                style="background-color: {{ $project->color }}20; color: {{ $project->color }}">
                                <i class='bx bx-folder'></i>
                              </span>
                            </div>
                            <div>
                              <h6 class="mb-0">{{ $project->name }}</h6>
                              @php
                                $currentUserId = Auth::id();
                                $membership = $project->members->firstWhere('user_id', $currentUserId);

                                if ($project->isOwner($currentUserId)) {
                                    $roleLabel = 'Owner';
                                    $roleBadgeClass = 'bg-label-primary';
                                } elseif ($membership) {
                                    $memberRole = strtolower($membership->role ?? 'member');

                                    if ($memberRole === 'manager') {
                                        $roleLabel = 'Manager';
                                        $roleBadgeClass = 'bg-label-primary';
                                    } elseif ($memberRole === 'lead' || $memberRole === 'admin') {
                                        $roleLabel = 'Lead';
                                        $roleBadgeClass = 'bg-label-info';
                                    } else {
                                        $roleLabel = 'Member';
                                        $roleBadgeClass = 'bg-label-success';
                                    }
                                } else {
                                    $roleLabel = 'Viewer';
                                    $roleBadgeClass = 'bg-label-secondary';
                                }
                              @endphp
                              <div class="d-flex flex-wrap gap-1 mt-1">
                                <span class="badge {{ $roleBadgeClass }}">{{ $roleLabel }}</span>
                                @php
                                  $priorityValue = strtolower($project->priority ?? 'medium');
                                  $priorityLabel = ucfirst($priorityValue);
                                  $priorityBadgeClass = match ($priorityValue) {
                                      'high' => 'bg-label-danger',
                                      'low' => 'bg-label-success',
                                      default => 'bg-label-warning',
                                  };
                                @endphp
                                <span class="badge {{ $priorityBadgeClass }}">{{ $priorityLabel }} Priority</span>
                              </div>
                            </div>
                          </div>
                          <div class="dropdown">
                            <button class="btn p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <ul class="dropdown-menu">
                              @if(auth()->user()->canPerformCRUD() && $ownedProjects->contains($project->id))
                                <li><a class="dropdown-item" href="{{ route('projects.edit', $project) }}">
                                    <i class="bx bx-edit me-2"></i>Edit</a></li>
                                <li>
                                  <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-danger" href="#"
                                    onclick="if(confirm('Are you sure you want to delete this project? This will also delete all associated todos.')) { document.getElementById('delete-form-{{ $project->id }}').submit(); }">
                                    <i class="bx bx-trash me-2"></i>Delete</a></li>
                                <form id="delete-form-{{ $project->id }}" action="{{ route('projects.destroy', $project) }}"
                                  method="POST" class="d-none">
                                  @csrf
                                  @method('DELETE')
                                </form>
                              @endif
                              <li><a class="dropdown-item" href="{{ route('project-members.index', $project) }}">
                                  <i class="bx bx-group me-2"></i>View Members</a></li>
                            </ul>
                          </div>
                        </div>

                        @if($project->description)
                          <p class="text-muted mb-3">{{ $project->description }}</p>
                        @endif

                        @if($project->dev_tools)
                          <div class="mb-3">
                            <small class="text-muted d-flex align-items-center gap-1">
                              <i class='bx bx-code-alt'></i>
                              <span class="fw-medium">Dev Tools:</span>
                              @if(filter_var($project->dev_tools, FILTER_VALIDATE_URL))
                                <a href="{{ $project->dev_tools }}" target="_blank" rel="noopener noreferrer" class="text-truncate" style="max-width: 160px;">{{ $project->dev_tools }}</a>
                              @else
                                <span class="text-truncate" style="max-width: 160px;" title="{{ $project->dev_tools }}">{{ $project->dev_tools }}</span>
                              @endif
                            </small>
                          </div>
                        @endif

                        <div class="d-flex justify-content-between align-items-center mb-3">
                          <small class="text-muted">
                            <i class='bx bx-check-square me-1'></i>{{ $project->todos->count() }}
                            {{ Str::plural('todo', $project->todos->count()) }}
                          </small>
                          <small class="text-muted">
                            <i class='bx bx-group me-1'></i>{{ $project->members->count() }}
                            {{ Str::plural('member', $project->members->count()) }}
                          </small>
                        </div>

                        @if($project->canManage(Auth::id()) && $project->todos->count() > 0)
                          <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                              <small class="text-muted">Project Progress</small>
                              <small class="fw-medium {{ $project->getCompletionRateColor() }}">
                                {{ $project->getCompletionRate() }}%
                              </small>
                            </div>
                            <div class="progress" style="height: 6px;">
                              <div
                                class="progress-bar {{ $project->getCompletionRate() >= 80 ? 'bg-success' : ($project->getCompletionRate() >= 50 ? 'bg-warning' : 'bg-danger') }}"
                                style="width: {{ $project->getCompletionRate() }}%"></div>
                            </div>
                          </div>
                        @endif

                        <a href="{{ route('todos.index', ['project' => $project->id, 'from' => 'projects']) }}"
                          class="btn btn-outline-primary w-100">
                          <i class='bx bx-list-ul me-1'></i>View Todos
                        </a>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            @else
              <div class="text-center py-5">
                <div class="avatar avatar-xl mx-auto mb-4">
                  <span class="avatar-initial rounded bg-label-secondary">
                    <i class='bx bx-folder-open bx-lg'></i>
                  </span>
                </div>
                <h5 class="mb-2">No Projects Yet</h5>
                <p class="text-muted mb-4">Get started by creating your first project.</p>
                @if(auth()->user()->canPerformCRUD())
                <a href="{{ route('projects.create') }}" class="btn btn-primary">
                  <i class='bx bx-plus me-1'></i>Create Project
                </a>
                @endif
              </div>
            @endif
          </div>

          <!-- Detailed View (DataTable) -->
          <div id="detailedView" class="d-none">
            <div class="card">
              <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Projects Management</h5>
                <div class="d-flex gap-2">
                  <div class="d-flex align-items-center">
                    <label for="lengthSelect" class="form-label me-2 mb-0">Show:</label>
                    <select id="lengthSelect" class="form-select form-select-sm" style="width: auto;">
                      <option value="10">10</option>
                      <option value="25">25</option>
                      <option value="50">50</option>
                      <option value="100">100</option>
                    </select>
                  </div>
                  <div class="d-flex align-items-center">
                    <label for="searchInput" class="form-label me-2 mb-0">Search:</label>
                    <input type="search" id="searchInput" class="form-control form-control-sm"
                      placeholder="Search projects..." style="width: 240px;">
                  </div>
                </div>
              </div>
              <div class="card-body p-0">
                <div class="table-responsive">
                  <table id="projectsTable" class="table table-hover mb-0">
                    <thead class="table-light">
                      <tr>
                        <th class="text-nowrap">Project</th>
                        <th class="text-nowrap">Description</th>
                        <th class="text-nowrap">Start Date</th>
                        <th class="text-nowrap">Target Date</th>
                        <th class="text-nowrap">Owner</th>
                        <th class="text-nowrap text-center">Status</th>
                        <th class="text-nowrap text-center">Priority</th>
                        <th class="text-nowrap">Modules</th>
                        <th class="text-nowrap text-end">Progress</th>
                        <th class="text-nowrap">Members</th>
                        <th class="text-nowrap text-center">Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      <!-- DataTable will populate this -->
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="card-footer">
                <div class="d-flex justify-content-between align-items-center">
                  <div class="text-muted">
                    <span id="infoText">Loading...</span>
                  </div>
                  <div class="d-flex align-items-center">
                    <div id="paginationContainer"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection