
    // Use window.load to ensure all resources including jQuery are loaded
    window.addEventListener('load', function () {
      console.log('All resources loaded, initializing DataTable...');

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

      // Wait for DataTables to load, then initialize
      waitForDataTables(function () {
        // Permission flag for Command Group view-only
        const canPerformCRUD = true;
        const projectMap = {"3":{"id":3,"todos":[{"id":13,"title":"SYSTEMS INVESTIGATION","description":"Conduct initial systems investigation and analysis","due_date":"2025-09-21T00:00:00.000000Z","priority":"medium","status":"completed","completed_at":"2025-09-21T00:00:00.000000Z","progress_updated_at":null,"completed":0,"user_id":11,"project_id":3,"created_at":"2026-05-25T03:54:10.000000Z","updated_at":"2026-05-25T03:54:10.000000Z","completion_rate":"0.00","task_weight":"10.00","remarks":null,"completion_image":null,"project_activity_id":null,"start_date":null},{"id":14,"title":"SYSTEMS ANALYSIS AND DESIGN","description":"Perform detailed systems analysis and design","due_date":"2025-09-26T00:00:00.000000Z","priority":"medium","status":"completed","completed_at":"2026-05-25T00:00:00.000000Z","progress_updated_at":null,"completed":0,"user_id":11,"project_id":3,"created_at":"2026-05-25T03:54:10.000000Z","updated_at":"2026-05-25T03:54:10.000000Z","completion_rate":"0.00","task_weight":"10.00","remarks":null,"completion_image":null,"project_activity_id":null,"start_date":null},{"id":15,"title":"PROGRAM DEVELOPMENT","description":"Develop the software programs and applications","due_date":"2026-03-31T00:00:00.000000Z","priority":"medium","status":"completed","completed_at":"2026-03-25T00:00:00.000000Z","progress_updated_at":null,"completed":0,"user_id":11,"project_id":3,"created_at":"2026-05-25T03:54:10.000000Z","updated_at":"2026-05-25T03:54:10.000000Z","completion_rate":"0.00","task_weight":"55.00","remarks":null,"completion_image":null,"project_activity_id":null,"start_date":null},{"id":16,"title":"System Implementation","description":"Implement the system in production environment","due_date":"2026-05-31T00:00:00.000000Z","priority":"medium","status":"pending","completed_at":null,"progress_updated_at":null,"completed":0,"user_id":11,"project_id":3,"created_at":"2026-05-25T03:54:10.000000Z","updated_at":"2026-05-25T03:54:10.000000Z","completion_rate":"0.00","task_weight":"5.00","remarks":null,"completion_image":null,"project_activity_id":null,"start_date":null},{"id":17,"title":"System Documentation","description":"Create comprehensive system documentation","due_date":"2026-05-07T00:00:00.000000Z","priority":"medium","status":"completed","completed_at":"2026-05-06T00:00:00.000000Z","progress_updated_at":null,"completed":0,"user_id":11,"project_id":3,"created_at":"2026-05-25T03:54:10.000000Z","updated_at":"2026-05-25T03:54:10.000000Z","completion_rate":"0.00","task_weight":"10.00","remarks":null,"completion_image":null,"project_activity_id":null,"start_date":null},{"id":18,"title":"System Modification","description":null,"due_date":"2026-05-07T00:00:00.000000Z","priority":"medium","status":"completed","completed_at":"2026-05-07T00:00:00.000000Z","progress_updated_at":null,"completed":0,"user_id":11,"project_id":3,"created_at":"2026-05-25T03:54:10.000000Z","updated_at":"2026-05-25T03:54:10.000000Z","completion_rate":"0.00","task_weight":"10.00","remarks":null,"completion_image":null,"project_activity_id":null,"start_date":null}],"members":[{"id":2,"project_id":3,"user_id":11,"role":"manager","joined_at":"2026-05-25T01:08:52.000000Z","created_at":"2026-05-25T01:08:52.000000Z","updated_at":"2026-05-25T01:08:52.000000Z","user":{"id":11,"name":"Super Admin","first_name":"Super","last_name":"Admin","title_id":1,"division_id":null,"section_id":null,"is_superadmin":true,"is_active":true,"email":"superadmin@todoapp.com","phone_number":null,"address":null,"bio":null,"email_verified_at":"2026-05-21T17:09:15.000000Z","google2fa":"RDN7PZYNA74LD24J","isBound":true,"created_at":"2026-05-21T17:09:15.000000Z","updated_at":"2026-05-25T00:54:36.000000Z","photo":null,"rank_id":null},"designations":[]},{"id":3,"project_id":3,"user_id":9,"role":"member","joined_at":"2026-05-25T01:08:52.000000Z","created_at":"2026-05-25T01:08:52.000000Z","updated_at":"2026-05-25T01:08:52.000000Z","user":{"id":9,"name":"Adelwisa F Paniza","first_name":"Adelwisa F","last_name":"Paniza","title_id":5,"division_id":7,"section_id":13,"is_superadmin":false,"is_active":true,"email":"paniza@gmail.com","phone_number":null,"address":null,"bio":null,"email_verified_at":"2026-05-25T03:54:05.000000Z","google2fa":null,"isBound":false,"created_at":"2026-05-21T17:09:14.000000Z","updated_at":"2026-05-25T03:54:05.000000Z","photo":null,"rank_id":22},"designations":[]},{"id":4,"project_id":3,"user_id":2,"role":"member","joined_at":"2026-05-25T01:08:52.000000Z","created_at":"2026-05-25T01:08:52.000000Z","updated_at":"2026-05-25T01:08:52.000000Z","user":{"id":2,"name":"ALVIN O DELA CRUZ","first_name":"ALVIN O","last_name":"DELA CRUZ","title_id":5,"division_id":7,"section_id":13,"is_superadmin":false,"is_active":true,"email":"delacruz@gmail.com","phone_number":null,"address":null,"bio":null,"email_verified_at":"2026-05-25T03:54:08.000000Z","google2fa":null,"isBound":false,"created_at":"2026-05-21T17:09:10.000000Z","updated_at":"2026-05-25T03:54:08.000000Z","photo":null,"rank_id":13},"designations":[]},{"id":5,"project_id":3,"user_id":8,"role":"member","joined_at":"2026-05-25T01:08:52.000000Z","created_at":"2026-05-25T01:08:52.000000Z","updated_at":"2026-05-25T01:08:52.000000Z","user":{"id":8,"name":"Andrew Keith M Caludac","first_name":"Andrew Keith M","last_name":"Caludac","title_id":5,"division_id":7,"section_id":13,"is_superadmin":false,"is_active":true,"email":"caludac@gmail.com","phone_number":null,"address":null,"bio":null,"email_verified_at":"2026-05-25T03:54:05.000000Z","google2fa":null,"isBound":false,"created_at":"2026-05-21T17:09:13.000000Z","updated_at":"2026-05-25T03:54:05.000000Z","photo":null,"rank_id":22},"designations":[]},{"id":6,"project_id":3,"user_id":3,"role":"member","joined_at":"2026-05-25T01:08:52.000000Z","created_at":"2026-05-25T01:08:52.000000Z","updated_at":"2026-05-25T01:08:52.000000Z","user":{"id":3,"name":"Arnold Z Lanuza","first_name":"Arnold Z","last_name":"Lanuza","title_id":4,"division_id":7,"section_id":13,"is_superadmin":false,"is_active":true,"email":"lanuza@gmail.com","phone_number":null,"address":null,"bio":null,"email_verified_at":"2026-05-25T03:54:04.000000Z","google2fa":null,"isBound":false,"created_at":"2026-05-21T17:09:11.000000Z","updated_at":"2026-05-25T03:54:04.000000Z","photo":null,"rank_id":22},"designations":[]},{"id":7,"project_id":3,"user_id":5,"role":"member","joined_at":"2026-05-25T01:08:52.000000Z","created_at":"2026-05-25T01:08:52.000000Z","updated_at":"2026-05-25T01:08:52.000000Z","user":{"id":5,"name":"Pat Bruce Kelly L Bronzal","first_name":"Pat Bruce Kelly L","last_name":"Bronzal","title_id":5,"division_id":7,"section_id":13,"is_superadmin":false,"is_active":true,"email":"bronzal@gmail.com","phone_number":null,"address":null,"bio":null,"email_verified_at":"2026-05-25T03:54:04.000000Z","google2fa":null,"isBound":false,"created_at":"2026-05-21T17:09:11.000000Z","updated_at":"2026-05-25T03:54:04.000000Z","photo":null,"rank_id":21},"designations":[]},{"id":8,"project_id":3,"user_id":7,"role":"member","joined_at":"2026-05-25T01:08:52.000000Z","created_at":"2026-05-25T01:08:52.000000Z","updated_at":"2026-05-25T01:08:52.000000Z","user":{"id":7,"name":"Christian John P Bajamonde","first_name":"Christian John P","last_name":"Bajamonde","title_id":5,"division_id":7,"section_id":13,"is_superadmin":false,"is_active":true,"email":"bajamonde@gmail.com","phone_number":null,"address":null,"bio":null,"email_verified_at":"2026-05-25T03:54:05.000000Z","google2fa":null,"isBound":false,"created_at":"2026-05-21T17:09:13.000000Z","updated_at":"2026-05-25T03:54:05.000000Z","photo":null,"rank_id":22},"designations":[]},{"id":9,"project_id":3,"user_id":10,"role":"member","joined_at":"2026-05-25T01:08:52.000000Z","created_at":"2026-05-25T01:08:52.000000Z","updated_at":"2026-05-25T01:08:52.000000Z","user":{"id":10,"name":"Honeyleth P Tabio","first_name":"Honeyleth P","last_name":"Tabio","title_id":5,"division_id":7,"section_id":13,"is_superadmin":false,"is_active":true,"email":"tabio@gmail.com","phone_number":null,"address":null,"bio":null,"email_verified_at":"2026-05-25T03:54:05.000000Z","google2fa":null,"isBound":false,"created_at":"2026-05-21T17:09:14.000000Z","updated_at":"2026-05-25T03:54:05.000000Z","photo":null,"rank_id":22},"designations":[]},{"id":10,"project_id":3,"user_id":4,"role":"member","joined_at":"2026-05-25T01:08:52.000000Z","created_at":"2026-05-25T01:08:52.000000Z","updated_at":"2026-05-25T01:08:52.000000Z","user":{"id":4,"name":"John Elmar A Huerno","first_name":"John Elmar A","last_name":"Huerno","title_id":5,"division_id":7,"section_id":13,"is_superadmin":false,"is_active":true,"email":"huerno@gmail.com","phone_number":null,"address":null,"bio":null,"email_verified_at":"2026-05-25T03:54:04.000000Z","google2fa":null,"isBound":false,"created_at":"2026-05-21T17:09:11.000000Z","updated_at":"2026-05-25T03:54:04.000000Z","photo":null,"rank_id":22},"designations":[]},{"id":11,"project_id":3,"user_id":1,"role":"member","joined_at":"2026-05-25T01:08:52.000000Z","created_at":"2026-05-25T01:08:52.000000Z","updated_at":"2026-05-25T01:08:52.000000Z","user":{"id":1,"name":"JON JASON G ANDANAR","first_name":"JON JASON G","last_name":"ANDANAR","title_id":5,"division_id":7,"section_id":13,"is_superadmin":false,"is_active":true,"email":"andanar@gmail.com","phone_number":null,"address":null,"bio":null,"email_verified_at":"2026-05-25T03:54:03.000000Z","google2fa":null,"isBound":false,"created_at":"2026-05-21T17:09:10.000000Z","updated_at":"2026-05-25T03:54:03.000000Z","photo":null,"rank_id":12},"designations":[]},{"id":12,"project_id":3,"user_id":6,"role":"member","joined_at":"2026-05-25T01:08:52.000000Z","created_at":"2026-05-25T01:08:52.000000Z","updated_at":"2026-05-25T01:08:52.000000Z","user":{"id":6,"name":"Marie Francisse Therese A Arce","first_name":"Marie Francisse Therese A","last_name":"Arce","title_id":5,"division_id":7,"section_id":13,"is_superadmin":false,"is_active":true,"email":"arce@gmail.com","phone_number":null,"address":null,"bio":null,"email_verified_at":"2026-05-25T03:54:04.000000Z","google2fa":null,"isBound":false,"created_at":"2026-05-21T17:09:12.000000Z","updated_at":"2026-05-25T03:54:04.000000Z","photo":null,"rank_id":22},"designations":[]}]}};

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
        var projectsTable;
        try {
          console.log('Attempting to initialize simple DataTable...');

          // Create a simple data array for the DataTable
          var tableData = [];
                                    tableData.push([
                'WELLNESS APP',                                    // 0: Project
                'No description',        // 1: Description
                '2025-09-01', // 2: Start Date
                '2026-05-31', // 3: Target Date
                'Information Technology Management Service',             // 4: Owner
                'Completed',      // 5: Status
                'medium',                  // 6: Priority
                '3',                                     // 7: Project ID for Modules
                '6',                         // 8: Completion rate (calculated dynamically)
                '11',                       // 9: Members count
                '3'                                      // 10: Project ID for Actions
              ]);
                      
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
                            <input type="hidden" name="_token" value="">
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

        // View toggle functionality
        $('#viewToggle').on('change', function () {
          const selectedView = $(this).val();
          console.log('View toggle changed to:', selectedView);

          if (selectedView === 'tiles') {
            console.log('Showing tiles view');
            $('#tilesView').removeClass('d-none');
            $('#detailedView').addClass('d-none');
            // Hide export button in tiles view
            $('#exportExcelBtn').addClass('d-none');
          } else {
            console.log('Showing detailed view');
            $('#tilesView').addClass('d-none');
            $('#detailedView').removeClass('d-none');
            // Show export button in detailed view
            $('#exportExcelBtn').removeClass('d-none');

            // Redraw DataTable to ensure proper sizing
            if (projectsTable) {
              console.log('Redrawing DataTable...');
              try {
                projectsTable.columns.adjust();
              } catch (error) {
                console.error('Error redrawing DataTable:', error);
              }
            }
          }
        });

        // Store view preference
        $('#viewToggle').on('change', function () {
          localStorage.setItem('projectsViewPreference', $(this).val());
        });

        // Export to Excel functionality
        $('#exportExcelBtn').on('click', function () {
          if (projectsTable) {
            // Trigger the Excel export
            projectsTable.button('.buttons-excel').trigger();
          }
        });

        // Restore view preference on page load
        const savedView = localStorage.getItem('projectsViewPreference');
        if (savedView) {
          console.log('Restoring saved view preference:', savedView);
          $('#viewToggle').val(savedView).trigger('change');
        }

        console.log('Projects page initialization complete');
      }); // End of waitForDataTables callback
    });
  