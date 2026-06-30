    @extends('layouts/contentNavbarLayoutPMS')

    @section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

    @vite(['resources/css/gantt-chart/gantt-chart.css', 'resources/js/gantt-chart/gantt-config.js', 'resources/js/gantt-chart/gantt-chart.js', 'resources/js/gantt-sync.js'])

    <!-- SVG Definitions for Progress Circle -->
    <svg style="display: none;">
        <defs>
            <linearGradient id="progressGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" style="stop-color:#3b82f6;stop-opacity:1" />
                <stop offset="100%" style="stop-color:#2563eb;stop-opacity:1" />
            </linearGradient>
        </defs>
    </svg>

    <div class="gantt-wrapper">
        <!-- Header -->
        <div class="header">
            <h1>Gantt Chart</h1>
        </div>

        <!-- Progress & Stats Row -->
        <div class="progress-stats-row">
            <!-- Progress Card -->
            <div class="progress-card">
                <div class="percentage" id="overall-progress">0%</div>
                <div class="progress-info">
                    <div class="title" id="progress-title">Overall Project Progress</div>
                    <div class="date" id="progress-detail">Based on 0 tasks</div>
                </div>
            </div>

            <!-- Stats -->
            <div class="stats-grid" id="stats-container"></div>
        </div>

        <!-- Project Selector -->
        <div class="project-selector-bar">
            <label for="project-select" class="project-selector-label">Select Project:</label>

            <select id="project-select" class="project-selector-select" data-preselect="{{ $projectId ?? '' }}">
                <option value="">View All Projects</option>
            </select>

            <select id="view-select" class="project-selector-select" style="width: 160px; margin-left: 12px;">
                <option value="month" selected>Monthly</option>
                <option value="quarter">Quarterly</option>
                <option value="year">Yearly</option>
            </select>

            <select id="quarter-filter" class="form-control" style="display:none;">
                <option value="1">1st Quarter</option>
                <option value="2">2nd Quarter</option>
                <option value="3">3rd Quarter</option>
            </select>

            <select id="month-filter" class="project-selector-select" style="width: 160px; margin-left: 12px;">
                <option value="">All Months</option>
                <option value="0">January</option>
                <option value="1">February</option>
                <option value="2">March</option>
                <option value="3">April</option>
                <option value="4">May</option>
                <option value="5">June</option>
                <option value="6">July</option>
                <option value="7">August</option>
                <option value="8">September</option>
                <option value="9">October</option>
                <option value="10">November</option>
                <option value="11">December</option>
            </select>

            <div class="export-buttons-group" style="margin-left:auto;">
                <button id="open-project-btn" class="export-btn" title="Open selected project" disabled>
                    🔗 Open Project
                </button>

                <button id="export-csv-btn" class="export-btn export-csv" title="Report for Development Team" disabled>
                    📋 Report for Development Team
                </button>

                <button id="export-excel-btn" class="export-btn export-excel" title="Report for Director" disabled>
                    📊 Report for Director
                </button>
            </div>
        </div>

        <!-- Gantt Chart -->
        <div class="gantt-container">
            <div id="gantt-chart" class="loading">
                <div class="spinner"></div>
                Loading timeline...
            </div>
        </div>
    </div>

    <!-- Tooltip -->
    <div class="tooltip" id="tooltip"></div>

    <!-- Task Modal -->
  <!-- Task Modal -->
    <div class="modal-overlay" id="task-modal">
        <div class="modal-content modern-task-modal">
            <!-- Header -->
            <div class="task-modal-header modern-header">
                <div class="header-top">
                    <div class="header-title-wrap">
                        <p class="modal-eyebrow">Task Details</p>
                        <h2 id="modal-task-title">Task Details</h2>
                        <p class="modal-subtitle">Review progress, assignee, remarks, and update the task smoothly.</p>
                    </div>
                    <button class="modal-close-btn" onclick="closeTaskModal()" type="button">✕</button>
                </div>

                <div class="header-status-row">
                    <span class="status-badge modern-status-badge" id="modal-task-status">Pending</span>
                </div>
            </div>

            <div class="modal-body modern-modal-body">
                <!-- View Mode -->
                <div id="view-mode" class="view-mode-container modern-view-mode">
                    <div class="view-top-grid">
                        <!-- Progress -->
                        <div class="progress-panel">
                            <div class="section-label">Progress Overview</div>
                            <div class="progress-section modern-progress-section">
                                <div class="progress-circle">
                                    <svg viewBox="0 0 100 100">
                                        <circle cx="50" cy="50" r="45" class="progress-circle-bg"></circle>
                                        <circle cx="50" cy="50" r="45" class="progress-circle-fill" id="modal-progress-circle"></circle>
                                    </svg>
                                    <div class="progress-text">
                                        <span class="progress-percent" id="modal-task-progress-num">0</span>
                                        <span class="progress-label">%</span>
                                    </div>
                                </div>
                                <div class="progress-summary-text">
                                    <h4>Task Completion</h4>
                                    <p>Track the current completion progress of this task.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Quick info -->
                        <div class="info-panel">
                            <div class="section-label">Task Information</div>
                            <div class="details-grid modern-details-grid">
                                <div class="detail-card">
                                    <div class="detail-content">
                                        <div class="detail-label">Timeline</div>
                                        <div class="detail-value" id="modal-task-dates">Start - End</div>
                                    </div>
                                </div>

                                <div class="detail-card">
                                    <div class="detail-content">
                                        <div class="detail-label">Assigned To</div>
                                        <div class="detail-value" id="modal-task-assignee">Unassigned</div>
                                    </div>
                                </div>

                                <div class="detail-card">
                                    <div class="detail-content">
                                        <div class="detail-label">Priority</div>
                                        <div class="detail-value" id="modal-task-priority">Medium</div>
                                    </div>
                                </div>

                                <div class="detail-card">
                                    <div class="detail-content">
                                        <div class="detail-label">Status</div>
                                        <div class="detail-value" id="modal-task-status-text">Pending</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-section-card">
                        <div class="section-label">Remarks</div>
                        <div class="remarks-section modern-remarks-section">
                            <p id="modal-task-remarks">No remarks available</p>
                        </div>
                    </div>

                    <div class="modal-section-card">
                        <div class="section-label">Subtasks</div>
                        <div class="subtasks-section modern-subtasks-section">
                            <div class="subtasks-header-line">
                                <h4>Subtasks</h4>
                                <span id="subtask-count" class="subtask-badge">0</span>
                            </div>
                            <div id="modal-subtasks-list" class="subtasks-list">
                                <!-- Subtasks will be populated here -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Mode -->
                <div id="edit-mode" class="modern-edit-mode" style="display: none;">
                    <form id="todo-edit-form">
                        <div class="modal-section-card">
                            <div class="section-label">Basic Information</div>

                            <div class="form-group">
                                <label class="form-label" for="edit-title">Task Title</label>
                                <input type="text" class="form-control modern-control" id="edit-title" placeholder="Enter task title" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="edit-remarks">Remarks</label>
                                <textarea class="form-control modern-control modern-textarea" id="edit-remarks" placeholder="Enter task remarks..."></textarea>
                            </div>
                        </div>

                        <div class="modal-section-card">
                            <div class="section-label">Task Setup</div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="edit-priority">Priority</label>
                                    <select class="form-control modern-control" id="edit-priority">
                                        <option value="low">Low</option>
                                        <option value="medium">Medium</option>
                                        <option value="high">High</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="edit-status">Status</label>
                                    <select class="form-control modern-control" id="edit-status">
                                        <option value="pending">Pending</option>
                                        <option value="in_progress">In Progress</option>
                                        <option value="completed">Completed</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="edit-start-date">Start Date</label>
                                    <input type="date" class="form-control modern-control" id="edit-start-date">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="edit-due-date">Due Date</label>
                                    <input type="date" class="form-control modern-control" id="edit-due-date">
                                </div>
                            </div>
                        </div>

                        <div class="modal-section-card">
                            <div class="section-label">Progress & Assignment</div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="edit-completion-rate">Completion Rate (%)</label>
                                    <input type="number" class="form-control modern-control" id="edit-completion-rate" min="0" max="100" step="1" value="0">
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="edit-task-weight">Task Weight (%)</label>
                                    <input type="number" class="form-control modern-control" id="edit-task-weight" min="0" max="100" step="0.01" value="10">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="edit-project-activity">Project Activity</label>
                                    <select class="form-control modern-control" id="edit-project-activity">
                                        <option value="">Select Project Activity</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="edit-assigned-users">Assign To</label>
                                <select class="form-control modern-control modern-multi-select" id="edit-assigned-users" multiple>
                                    <!-- Options will be populated via AJAX -->
                                </select>
                                <small class="field-hint">Hold Ctrl or Cmd to select multiple users.</small>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

                <div class="modal-actions modern-modal-actions">
                    <button class="btn-modal btn-modal-secondary" onclick="closeTaskModal()" type="button">Close</button>
                    <button class="btn-modal btn-modal-primary" id="modal-edit-todo" type="button">Edit Task</button>
                    <button class="btn-modal btn-modal-success" id="modal-save-todo" type="button" style="display: none;">Save Changes</button>
                </div>
            </div>
        </div>
    @endsection
