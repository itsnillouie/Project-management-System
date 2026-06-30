            (function() {
                'use strict';

                // Configuration - Centralized settings (merged from both versions)
                const CONFIG = {
                    // Timing intervals (milliseconds)
                    timing: {
                        autoRefresh: 10000,      // 10 seconds - auto-refresh interval
                        statsRefresh: 5000,      // 5 seconds - stats update interval
                        notificationDisplay: 3000, // 3 seconds - notification display duration
                        animationDuration: 300,   // 300ms - animation duration
                        syncThrottle: 1000       // 1 second - sync throttle delay
                    },
                    
                    // Layout dimensions (pixels)
                    layout: {
                        taskColumnWidth: 200,    // Width of task name column
                        timelineRowHeight: 64,   // Height of each row
                        dayWidth: {
                            week: 50,            // Pixels per day in week view
                            month: 28,           // Pixels per day in month view
                            quarter: 16,         // Pixels per day in quarter view
                            year: 10             // Pixels per day in year view
                        }
                    },
                    
                    // View ranges (number of days)
                    views: {
                        week: 7,
                        month: 31,
                        quarter: 92,
                        year: 365
                    },
                    
                    // Localization
                    locale: 'en-US',
                    
                    // Z-index values
                    zIndex: {
                        tooltip: 10000,
                        modal: 10001,
                        sticky: 5,
                        hover: 5
                    },
                    
                    // Performance limits
                    limits: {
                        taskCacheSize: 1000   // Maximum tasks to keep in memory cache
                    }
                };

                // State management (merged)
                const state = {
                    tasks: [],
                    projects: [],
                    projectStatuses: {},
                    view: 'month',
                    currentDate: new Date(),
                    offset: 0,
                    loading: false,
                    autoRefreshEnabled: false,  // Disabled
                    autoRefreshInterval: CONFIG.timing.autoRefresh,
                    statsRefreshInterval: CONFIG.timing.statsRefresh,
                    lastDataUpdate: 0,
                    autoRefreshTimer: null,
                    statsRefreshTimer: null,
                    todoDataCache: new Map(),
                    currentTodoId: null,
                    currentTaskData: null,
                    projectTaskMap: {},   
                    expandedTasks: new Set(),     // From version 1
                    // Search state
                    searchQuery: '',
                    allTasks: [],
                    selectedProjectId: null,
                    // Sync state
                    lastSyncTimestamp: 0,
                    isSyncingExternally: false,
                    selectedMonth: null,
                    selectedQuarter: 1,       // From version 1
                    // Project hierarchy state (from version 2)
                    expandedProjects: new Set()
                };

                // DOM cache - using config selectors
                const dom = {
                    chart: document.querySelector(GanttConfig.getSelector('chart')),
                    stats: document.querySelector(GanttConfig.getSelector('stats')),
                    overallProgress: document.querySelector(GanttConfig.getSelector('overallProgress')),
                    progressDetail: document.querySelector(GanttConfig.getSelector('progressDetail')),
                    currentDateDisplay: document.querySelector(GanttConfig.getSelector('currentDateDisplay')),
                    tooltip: document.querySelector(GanttConfig.getSelector('tooltip')),
                    modal: document.querySelector(GanttConfig.getSelector('modal')),
                    projectSelect: document.querySelector(GanttConfig.getSelector('projectSelect'))
                };

                // Helper functions
                const formatDate = (date) => {
                    if (typeof date === 'string') {
                        // Parse YYYY-MM-DD format directly as local date to avoid timezone shifts
                        const parts = date.split('-');
                        if (parts.length === 3) {
                            date = new Date(parseInt(parts[0]), parseInt(parts[1]) - 1, parseInt(parts[2]));
                        } else {
                            date = new Date(date);
                        }
                    }
                    return date.toLocaleDateString(CONFIG.locale, { month: 'short', day: 'numeric' });
                };

                const parseDate = (dateString) => {
                    if (!dateString) return new Date();
                    if (typeof dateString === 'string') {
                        // Parse YYYY-MM-DD or ISO format consistently as local date
                        const parts = dateString.split('-');
                        if (parts.length === 3) {
                            // YYYY-MM-DD format - create as local date
                            return new Date(parseInt(parts[0]), parseInt(parts[1]) - 1, parseInt(parts[2]));
                        }
                        // Try ISO format
                        const date = new Date(dateString);
                        return date;
                    }
                    return new Date(dateString);
                };

                const formatDateForInput = (date) => {
                    const year = date.getFullYear();
                    const month = String(date.getMonth() + 1).padStart(2, '0');
                    const day = String(date.getDate()).padStart(2, '0');
                    return `${year}-${month}-${day}`;
                };

                const getResponsiveDayWidth = (view, dayCount = getViewRange()) => {
                    const chartContainer = dom.chart?.parentElement;
                    const containerWidth = chartContainer ? chartContainer.clientWidth : window.innerWidth;
                    const usableWidth = Math.max(700, containerWidth - CONFIG.layout.taskColumnWidth - 32);

                    if (view === 'week') return Math.max(40, Math.min(60, usableWidth / dayCount));

                    if (view === 'month') return Math.max(3, Math.min(6, usableWidth / dayCount));

                    if (view === 'quarter') return Math.max(2, Math.min(5, usableWidth / dayCount));

                    if (view === 'year') return Math.max(3, Math.min(6, usableWidth / dayCount));

                    return 28;
                };

                const isSameDay = (date1, date2) => {
                    return date1.getFullYear() === date2.getFullYear() &&
                        date1.getMonth() === date2.getMonth() &&
                        date1.getDate() === date2.getDate();
                };

                const toggleMonthFilterVisibility = () => {
                    const monthFilter = document.getElementById('month-filter');
                    if (!monthFilter) return;
                    monthFilter.style.display = 'none';
                };

                const toggleQuarterFilterVisibility = () => {
                    const quarterFilter = document.getElementById('quarter-filter');
                    if (!quarterFilter) return;
                    quarterFilter.style.display = 'none';
                };

                const DAY_MS = 1000 * 60 * 60 * 24;

                const diffDaysInclusive = (start, end) => {
                    return Math.round((end - start) / DAY_MS) + 1;
                };

                const startOfMonth = (date) => {
                    return new Date(date.getFullYear(), date.getMonth(), 1);
                };

                const endOfMonth = (date) => {
                    return new Date(date.getFullYear(), date.getMonth() + 1, 0);
                };

                const startOfQuarter = (date) => {
                    const quarterStartMonth = Math.floor(date.getMonth() / 3) * 3;
                    return new Date(date.getFullYear(), quarterStartMonth, 1);
                };

                const endOfQuarter = (date) => {
                    const quarterStartMonth = Math.floor(date.getMonth() / 3) * 3;
                    return new Date(date.getFullYear(), quarterStartMonth + 3, 0);
                };

                const getSelectedProjectDateRange = () => {
                    if (!state.tasks || state.tasks.length === 0) {
                        return null;
                    }

                    const validTasks =
                        state.selectedProjectId !== null
                            ? state.tasks.filter(task =>
                                task.project_id === state.selectedProjectId &&
                                task.start &&
                                task.end
                            )
                            : state.tasks.filter(task => task.start && task.end);

                    if (validTasks.length === 0) return null;

                    let minStart = parseDate(validTasks[0].start);
                    let maxEnd = parseDate(validTasks[0].end);

                    validTasks.forEach(task => {
                        const start = parseDate(task.start);
                        const end = parseDate(task.end);

                        if (start < minStart) minStart = start;
                        if (end > maxEnd) maxEnd = end;
                    });

                    // snap to full months so headers are cleaner
                    const start = startOfMonth(minStart);
                    const end = endOfMonth(maxEnd);

                    return {
                        start,
                        end,
                        totalDays: diffDaysInclusive(start, end)
                    };
                };

                const getMonthDateRange = () => {
                    const projectRange = getSelectedProjectDateRange();

                    // Monthly should show all covered months of the selected project
                    if (projectRange) {
                        return projectRange;
                    }

                    const year = state.currentDate.getFullYear();
                    const month =
                        state.selectedMonth !== null
                            ? state.selectedMonth
                            : state.currentDate.getMonth();

                    const start = new Date(year, month, 1);
                    const end = new Date(year, month + 1, 0);

                    return {
                        start,
                        end,
                        totalDays: diffDaysInclusive(start, end)
                    };
                };

                const getQuarterDateRange = () => {
                    const projectRange = getSelectedProjectDateRange();

                    // Quarterly should expand to the quarter(s) covered by the project
                    if (projectRange) {
                        const start = startOfQuarter(projectRange.start);
                        const end = endOfQuarter(projectRange.end);

                        return {
                            start,
                            end,
                            totalDays: diffDaysInclusive(start, end)
                        };
                    }

                    const year = state.currentDate.getFullYear() + state.offset;
                    const quarter =
                        state.selectedQuarter || (Math.floor(state.currentDate.getMonth() / 3) + 1);

                    const startMonth = (quarter - 1) * 3;
                    const start = new Date(year, startMonth, 1);
                    const end = new Date(year, startMonth + 3, 0);

                    return {
                        start,
                        end,
                        totalDays: diffDaysInclusive(start, end)
                    };
                };

                const getYearDateRange = () => {
                    const projectRange = getSelectedProjectDateRange();

                    // Make yearly behave like monthly/quarterly:
                    // use the actual covered project range, not the full Jan-Dec year
                    if (projectRange) {
                        return projectRange;
                    }

                    const year = state.currentDate.getFullYear() + state.offset;
                    const start = new Date(year, 0, 1);
                    const end = new Date(year, 11, 31);

                    return {
                        start,
                        end,
                        totalDays: diffDaysInclusive(start, end)
                    };
                };

                const getWeekStart = () => {
                    const date = new Date(state.currentDate);

                    if (state.view === 'week') {
                        date.setDate(date.getDate() - date.getDay() + (state.offset * 7));
                        return date;
                    }

                    if (state.view === 'month') {
                        return getMonthDateRange().start;
                    }

                    if (state.view === 'quarter') {
                        return getQuarterDateRange().start;
                    }

                    if (state.view === 'year') {
                        return getYearDateRange().start;
                    }

                    return date;
                };

                const getViewRange = () => {
                    if (state.view === 'week') return CONFIG.views.week;
                    if (state.view === 'month') return getMonthDateRange().totalDays;
                    if (state.view === 'quarter') return getQuarterDateRange().totalDays;
                    if (state.view === 'year') return getYearDateRange().totalDays;

                    return CONFIG.views.month;
                };

                const getTimelineLabels = () => {
                    const buildMonthSegments = (start, end) => {
                        const segments = [];
                        let cursor = new Date(start);
                        let dayCursor = 0;

                        while (cursor <= end) {
                            const monthStart = new Date(cursor.getFullYear(), cursor.getMonth(), 1);
                            const monthEnd = new Date(cursor.getFullYear(), cursor.getMonth() + 1, 0);

                            const visibleStart = monthStart < start ? new Date(start) : monthStart;
                            const visibleEnd = monthEnd > end ? new Date(end) : monthEnd;

                            const days = diffDaysInclusive(visibleStart, visibleEnd);
                            const startIndex = dayCursor;
                            const endIndex = dayCursor + days - 1;
                            const quarter = Math.floor(monthStart.getMonth() / 3) + 1;

                            segments.push({
                                label: monthStart.toLocaleDateString(CONFIG.locale, { month: 'short' }),
                                fullLabel: monthStart.toLocaleDateString(CONFIG.locale, {
                                    month: 'long',
                                    year: 'numeric'
                                }),
                                year: monthStart.getFullYear(),
                                month: monthStart.getMonth(),
                                quarter,
                                startIndex,
                                endIndex
                            });

                            dayCursor += days;
                            cursor = new Date(monthStart.getFullYear(), monthStart.getMonth() + 1, 1);
                        }

                        return segments;
                    };

                    const buildQuarterSegments = (monthSegments) => {
                        const quarters = [];

                        monthSegments.forEach(month => {
                            const label = `Q${month.quarter}`;
                            const last = quarters[quarters.length - 1];

                            if (!last || last.label !== label || last.year !== month.year) {
                                quarters.push({
                                    label,
                                    year: month.year,
                                    startIndex: month.startIndex,
                                    endIndex: month.endIndex
                                });
                            } else {
                                last.endIndex = month.endIndex;
                            }
                        });

                        return quarters;
                    };

                    const buildYearSegments = (monthSegments) => {
                        const years = [];

                        monthSegments.forEach(month => {
                            const label = `${month.year}`;
                            const last = years[years.length - 1];

                            if (!last || last.label !== label) {
                                years.push({
                                    label,
                                    startIndex: month.startIndex,
                                    endIndex: month.endIndex
                                });
                            } else {
                                last.endIndex = month.endIndex;
                            }
                        });

                        return years;
                    };

                    if (state.view === 'month') {
                        const { start, end } = getMonthDateRange();
                        const monthSegments = buildMonthSegments(start, end);
                        const weekSegments = [];

                        monthSegments.forEach(month => {
                            let cursor = month.startIndex;
                            let weekNumber = 1;

                            while (cursor <= month.endIndex) {
                                const remaining = month.endIndex - cursor + 1;
                                const size = Math.min(7, remaining);

                                weekSegments.push({
                                    label: `W${weekNumber}`,
                                    startIndex: cursor,
                                    endIndex: cursor + size - 1
                                });

                                cursor += size;
                                weekNumber++;
                            }
                        });

                        return {
                            top: monthSegments.map(m => ({
                                label: m.fullLabel,
                                startIndex: m.startIndex,
                                endIndex: m.endIndex
                            })),
                            bottom: weekSegments
                        };
                    }

                    if (state.view === 'quarter') {
                        const { start, end } = getQuarterDateRange();
                        const monthSegments = buildMonthSegments(start, end);
                        const quarterSegments = buildQuarterSegments(monthSegments);

                        return {
                            top: quarterSegments.map(q => ({
                                label: q.label,
                                startIndex: q.startIndex,
                                endIndex: q.endIndex
                            })),
                            bottom: monthSegments.map(m => ({
                                label: m.label,
                                startIndex: m.startIndex,
                                endIndex: m.endIndex
                            }))
                        };
                    }

                    if (state.view === 'year') {
                        const { start, end } = getYearDateRange();
                        const monthSegments = buildMonthSegments(start, end);
                        const quarterSegments = buildQuarterSegments(monthSegments);
                        const yearSegments = buildYearSegments(monthSegments);

                        return {
                            top: yearSegments,
                            bottom: quarterSegments.map(q => ({
                                label: q.label,
                                startIndex: q.startIndex,
                                endIndex: q.endIndex
                            }))
                        };
                    }

                    return {
                        top: [],
                        bottom: []
                    };
                };

                const getDayLabels = () => {
                    const labels = [];
                    const viewStart = getWeekStart();
                    const dayCount = getViewRange();
                    
                    for (let i = 0; i < dayCount; i++) {
                        const date = new Date(viewStart);
                        date.setDate(viewStart.getDate() + i);
                        labels.push({
                            day: i,
                            date: formatDate(date),
                            fullDate: date,
                            isWeekend: date.getDay() === 0 || date.getDay() === 6,
                            dayOfWeek: date.toLocaleDateString(CONFIG.locale, { weekday: 'short' }),
                            isToday: isSameDay(date, new Date())
                        });
                    }
                    return labels;
                };

                const escapeHtml = (text) => {
                    if (!text) return '';
                    const div = document.createElement('div');
                    div.textContent = text;
                    return div.innerHTML;
                };

                const taskCache = new Map();

                // Real-time sync listener
                const initializeRealtimeSync = () => {
                    window.addEventListener('storage', (e) => {
                        if (e.key === 'gantt-refresh-signal') {
                            const shouldRefresh = localStorage.getItem('gantt-refresh-signal');
                            if (shouldRefresh === 'true' && state.selectedProjectId) {
                                const now = Date.now();
                                if (now - state.lastSyncTimestamp > CONFIG.timing.syncThrottle) {
                                    state.lastSyncTimestamp = now;
                                    fetchTasks();
                                }
                                localStorage.removeItem('gantt-refresh-signal');
                            }
                        }
                    });

                    window.addEventListener('gantt-refresh', () => {
                        if (state.selectedProjectId) {
                            const now = Date.now();
                            if (now - state.lastSyncTimestamp > CONFIG.timing.syncThrottle) {
                                state.lastSyncTimestamp = now;
                                fetchTasks();
                            }
                        }
                    });
                };

                // Convert Frappe Gantt format to custom format (improved from version 1)
                const convertFrappeToCustomFormat = (tasks) => {
                    const viewStart = getWeekStart();
                    const customTasks = [];

                    state.projectTaskMap = {};

                    tasks.forEach(task => {
                        if (task.id.startsWith('project-')) {
                            state.projectTaskMap[task.id] = {
                                id: task.id,
                                name: task.name,
                                start: task.start,
                                end: task.end,
                                progress: task.progress,
                                type: 'project'
                            };
                        }
                    });

                    tasks.forEach(task => {
                        if (!task.id.startsWith('todo-')) return;
                        if (!task.start || !task.end) {
                            console.warn('Task missing dates:', task.id);
                            return;
                        }

                        const startDate = parseDate(task.start);
                        const endDate = parseDate(task.end);
                        const startDay = Math.floor((startDate - viewStart) / (1000 * 60 * 60 * 24));
                        const duration = Math.max(1, Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24)));

                        const projectId = task.dependencies ? parseInt(task.dependencies.replace('project-', ''), 10) : null;
                        const projectTask = projectId ? state.projectTaskMap[`project-${projectId}`] : null;

                        let status = 'pending';
                        if (task.custom_class?.includes('status-completed')) status = 'completed';
                        else if (task.custom_class?.includes('status-progress')) status = 'in-progress';
                        else if (task.custom_class?.includes('status-overdue')) status = 'overdue'; 

                        console.log('GANTT TASK DATA:', task);

                        customTasks.push({
                            id: task.id,
                            name: task.name,
                            status,
                            progress: task.progress,
                            start_day: startDay,
                            duration,
                            assignee: task.resource || 'Unassigned',
                            project_id: projectId,
                            project: projectTask?.name || 'Unknown Project',
                            priority: task.priority || 'Medium',
                            remarks: task.remarks || 'No remarks available',
                            start: task.start,
                            end: task.end,
                            due_date: task.due_date || null,
                            completion_rate: task.progress || 0,
                            task_weight: task.task_weight || 10,
                            remarks: task.remarks || '',
                            assigned_users: task.assigned_users || [],
                            subtasks: task.subtasks || task.todo?.subtasks || task.children || [],
                        });
                    });

                    return customTasks;
                };

                const toggleProjectExpanded = (projectId) => {
                    if (state.expandedProjects.has(projectId)) {
                        state.expandedProjects.delete(projectId);
                    } else {
                        state.expandedProjects.add(projectId);
                    }
                };

                const isProjectExpanded = (projectId) => {
                    return state.expandedProjects.has(projectId);
                };

                const calculateProjectStatuses = (tasks) => {
                    const projectStatuses = {};
                    const projectGroups = {};

                    tasks.forEach(task => {
                        if (!projectGroups[task.project]) projectGroups[task.project] = [];
                        projectGroups[task.project].push(task);
                    });

                    for (const [projectName, projectTasks] of Object.entries(projectGroups)) {
                        if (projectTasks.length === 0) {
                            projectStatuses[projectName] = 'pending';
                            continue;
                        }

                        const completed = projectTasks.filter(t => t.status === 'completed').length;
                        const inProgress = projectTasks.filter(t => t.status === 'in-progress').length;
                        const overdue = projectTasks.filter(t => t.status === 'overdue').length;

                        if (overdue > 0) projectStatuses[projectName] = 'overdue';
                        else if (completed === projectTasks.length) projectStatuses[projectName] = 'completed';
                        else if (inProgress > 0 || completed > 0) projectStatuses[projectName] = 'in-progress';
                        else projectStatuses[projectName] = 'pending';
                    }

                    return projectStatuses;
                };

                const applySearchAndFilters = () => {
                    let filtered = [...state.allTasks];

                    // ✅ filter only when a specific project is selected
                    if (state.selectedProjectId !== null) {
                        filtered = filtered.filter(task => task.project_id === state.selectedProjectId);
                    }

                    state.tasks = filtered;
                    state.projectStatuses = calculateProjectStatuses(state.tasks);
                    
                    renderGanttChart(state.tasks);
                };

                const renderStats = (stats) => {
                    if (!dom.stats) return;

                    const classes = ['to-do', 'in-progress', 'blocked', 'completed'];
                    const statCards = [
                        { id: 'total-tasks', label: GanttConfig.labels.statsLabels.totalTasks, value: stats.total_tasks || 0 },
                        { id: 'in-progress', label: GanttConfig.labels.statsLabels.inProgress, value: stats.in_progress || 0 },
                        { id: 'overdue', label: GanttConfig.labels.statsLabels.overdue, value: stats.overdue || stats.blocked || 0 },
                        { id: 'completed', label: GanttConfig.labels.statsLabels.completed, value: stats.completed || 0 }
                    ];
                    
                    if (dom.stats.innerHTML.length === 0) {
                        dom.stats.innerHTML = statCards.map((stat, idx) => `
                            <div class="stat-card ${classes[idx]}">
                                <div class="label">${stat.label}</div>
                                <div class="number" data-stat-id="${stat.id}">${stat.value}</div>
                            </div>
                        `).join('');
                    } else {
                        statCards.forEach((stat) => {
                            const numberElement = dom.stats.querySelector(`[data-stat-id="${stat.id}"]`);
                            if (numberElement) {
                                const oldValue = parseInt(numberElement.textContent);
                                if (oldValue !== stat.value) {
                                    numberElement.classList.add('stat-pulse');
                                    numberElement.textContent = stat.value;
                                    setTimeout(() => numberElement.classList.remove('stat-pulse'), 300);
                                }
                            }
                        });
                    }
                };

                const getCsrfToken = () => {
                    const token = document.querySelector('meta[name="csrf-token"]')?.content;
                    if (!token) console.error('CSRF token not found');
                    return token;
                };

                const loadProjects = async () => {
                    const csrfToken = getCsrfToken();
                    if (!csrfToken) return;
                    
                    try {
                        const response = await fetch(GanttConfig.getEndpoint('projects'), {
                            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                        });
                        if (!response.ok) throw new Error(`HTTP ${response.status}`);
                        const data = await response.json();
                        state.projects = data.projects || [];
                        populateProjectDropdown();
                    } catch (error) {
                        console.error(GanttConfig.labels.failedToLoadActivities, error);
                        showNotification(GanttConfig.labels.failedToLoadProjects + error.message, 'error');
                    }
                };

                const populateProjectDropdown = () => {
                    if (!dom.projectSelect) return;
                const options = `<option value="">${GanttConfig.labels.viewAllProjects}</option>` +
                    state.projects.map(project => `<option value="${project.id}">${escapeHtml(project.name)}</option>`).join('');
                    dom.projectSelect.innerHTML = options;

                    // Auto-select a project if one was passed via data-preselect (e.g. from the todos view)
                    const preselect = dom.projectSelect.dataset.preselect;
                    if (preselect) {
                        dom.projectSelect.value = preselect;
                        dom.projectSelect.dispatchEvent(new Event('change'));
                    }
                };

                const onProjectSelect = (event) => {
                    const value = event.target.value;

                    state.offset = 0;

                    if (!value) {
                        // 🔥 VIEW ALL PROJECTS MODE
                        state.selectedProjectId = null;
                    } else {
                        // Single project
                        state.selectedProjectId = parseInt(value);
                    }

                    toggleControlsState(true);
                    startAutoRefresh();
                    fetchTasks();
                };

                const showPlaceholder = () => {
                    if (!dom.chart) return;
                    toggleControlsState(false);  // Disable controls when showing placeholder
                    dom.chart.innerHTML = `
                        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 60px 20px; color: var(--text-secondary); min-height: 400px; text-align: center;">
                            <h3 style="margin: 0 0 12px 0; color: var(--text-primary); font-size: 18px;">${GanttConfig.labels.noProjectSelected}</h3>
                            <p style="margin: 0 0 24px 0; max-width: 400px;">${GanttConfig.labels.noProjectMessage}</p>
                        </div>
                    `;
                };

                const calculateOverallProgress = (tasks) => {
                    if (tasks.length === 0) return 0;
                    const total = tasks.reduce((sum, task) => sum + (task.progress || 0), 0);
                    return Math.round(total / tasks.length);
                };

                const showTooltip = (e, task, taskBarElement) => {
                    if (!dom.tooltip) return;
                    dom.tooltip.innerHTML = `<strong>${escapeHtml(task.name)}</strong><br>Status: ${task.status}<br>Progress: ${task.progress}%<br>Assignee: ${escapeHtml(task.assignee)}`;
                    dom.tooltip.classList.add('active');
                    
                    const taskBarRect = taskBarElement.getBoundingClientRect();
                    const tooltipRect = dom.tooltip.getBoundingClientRect();
                    let left = taskBarRect.left + (taskBarRect.width / 2) - (tooltipRect.width / 2);
                    let top = taskBarRect.top - tooltipRect.height - 8;
                    
                    if (left < 10) left = 10;
                    if (left + tooltipRect.width > window.innerWidth - 10) left = window.innerWidth - tooltipRect.width - 10;
                    if (top < 10) top = taskBarRect.bottom + 8;
                    
                    dom.tooltip.style.left = left + 'px';
                    dom.tooltip.style.top = top + 'px';
                };

                const hideTooltip = () => {
                    if (dom.tooltip) dom.tooltip.classList.remove('active');
                };

                const QUARTER_MONTH_WIDTH = 140;

                const calculateTaskPosition = (task, viewStart, dayCount) => {
                    const startDate = parseDate(task.start);
                    const endDate = parseDate(task.end);

                    const startDay = Math.floor((startDate - viewStart) / (1000 * 60 * 60 * 24));
                    const endDay = Math.floor((endDate - viewStart) / (1000 * 60 * 60 * 24));

                    if (endDay < 0 || startDay >= dayCount) {
                        return { left: -1000, width: 0, isVisible: false };
                    }

                    const baseDayWidth = getResponsiveDayWidth(state.view, dayCount);

                    const chartContainerWidth =
                        (dom.chart?.clientWidth || dom.chart?.parentElement?.clientWidth || window.innerWidth);

                    const availableTimelineWidth = Math.max(
                        300,
                        chartContainerWidth - CONFIG.layout.taskColumnWidth - 24
                    );

                    const totalWidth = Math.max(dayCount * baseDayWidth, availableTimelineWidth);
                    const dayWidth = totalWidth / dayCount;

                    const visibleStartDay = Math.max(0, startDay);
                    const visibleEndDay = Math.min(dayCount - 1, endDay);
                    const visibleDuration = visibleEndDay - visibleStartDay + 1;

                    const isShortRangeExpanded = totalWidth > (dayCount * baseDayWidth);

                    const barInset = isShortRangeExpanded ? 0 : 8;

                    const left = visibleStartDay * dayWidth;
                    const width = Math.max(30, visibleDuration * dayWidth - barInset);

                    return { left, width, isVisible: true };
                };

                const renderGanttChart = (tasks) => {
                    if (!dom.chart || !dom.overallProgress || !dom.progressDetail) return;

                    taskCache.clear();

                    const viewStart = getWeekStart();
                    const dayCount = getViewRange();
                    const { top, bottom } = getTimelineLabels();
                    const overallProgress = calculateOverallProgress(tasks);

                    const baseDayWidth = getResponsiveDayWidth(state.view, dayCount);

                    const chartContainerWidth =
                        (dom.chart?.clientWidth || dom.chart?.parentElement?.clientWidth || window.innerWidth);

                    const availableTimelineWidth = Math.max(
                        300,
                        chartContainerWidth - CONFIG.layout.taskColumnWidth - 24
                    );

                    const totalWidth = Math.max(dayCount * baseDayWidth, availableTimelineWidth);
                    const dayWidth = totalWidth / dayCount;

                    dom.overallProgress.textContent = overallProgress + '%';

                    const projectDropdown = document.getElementById('project-select');
                    if (projectDropdown) {
                        const selectedProjectOption = projectDropdown.options[projectDropdown.selectedIndex];
                        const selectedProjectText = selectedProjectOption?.text || 'Overall Project';

                        if (state.selectedProjectId && selectedProjectText !== GanttConfig.labels.viewAllProjects) {
                            document.getElementById('progress-title').textContent = selectedProjectText;
                            dom.progressDetail.textContent = GanttConfig.labels.selectedProjectProgress(
                                selectedProjectText,
                                tasks.length
                            );
                        } else {
                            document.getElementById('progress-title').textContent = GanttConfig.labels.progressTitle;
                            dom.progressDetail.textContent = GanttConfig.labels.progressDetail(tasks.length);
                        }
                    }

                    // Group tasks by project
                    const projectGroups = {};
                    const visibleProjectGroups = {};

                    tasks.forEach(task => {
                        if (!projectGroups[task.project]) projectGroups[task.project] = [];
                        projectGroups[task.project].push(task);
                    });

                    // Keep only projects with at least one visible task in current range
                    for (const [projectName, projectTasks] of Object.entries(projectGroups)) {
                        const visibleTasks = projectTasks.filter(task => {
                            const taskPosition = calculateTaskPosition(task, viewStart, dayCount);
                            return taskPosition.isVisible;
                        });

                        if (visibleTasks.length > 0) {
                            visibleProjectGroups[projectName] = visibleTasks;
                        }
                    }

                    const viewClass =
                        state.view === 'week'
                            ? 'week-view'
                            : state.view === 'month'
                            ? 'month-view'
                            : state.view === 'quarter'
                            ? 'quarter-view'
                            : 'year-view';

                    let html = `<div class="gantt-grid" style="position: relative;">`;

                    // Timeline header
                    html += `
                        <div class="timeline-header ${viewClass}" style="display: grid; grid-template-columns: ${CONFIG.layout.taskColumnWidth}px max-content; align-items: stretch; position: sticky; top: 0; background: #fff; z-index: 5; border-bottom: 1px solid #dbe3ea;">
                            <div class="gantt-task-column header-cell" style="width: ${CONFIG.layout.taskColumnWidth}px; min-width: ${CONFIG.layout.taskColumnWidth}px; padding: 8px 10px; background: #fff; border-right: 1px solid #e5e7eb; font-weight: 700; font-size: 13px;">
                                Tasks
                            </div>
                            <div class="timeline-days-wrapper" style="width:${totalWidth}px; min-width:${totalWidth}px; background: #fff;">
                                <div class="timeline-months" style="display:flex; width:max-content;">
                    `;

                    top.forEach((item) => {
                        const itemWidth = (item.endIndex - item.startIndex + 1) * dayWidth;
                        const topPadding = state.view === 'month' ? '10px 0' : '6px 0';
                        const topFontSize = state.view === 'month' ? '12px' : '11px';

                        html += `
                            <div class="timeline-month"
                                style="
                                    width:${itemWidth}px;
                                    min-width:${itemWidth}px;
                                    text-align:center;
                                    font-weight:700;
                                    padding:${topPadding};
                                    background:#f8fafc;
                                    font-size:${topFontSize};
                                    color:#334155;
                                    border-right:1px solid #dbe3ea;
                                    border-bottom:1px solid #e5e7eb;
                                    box-sizing:border-box;
                                ">
                                ${item.label}
                            </div>
                        `;
                    });

                    html += `</div>`;

                    // second row
                    html += `<div class="timeline-weeks" style="display:flex; width:max-content;">`;

                    bottom.forEach((item) => {
                        const itemWidth = (item.endIndex - item.startIndex + 1) * dayWidth;
                        const bottomPadding = state.view === 'quarter' ? '2px 0' : '3px 0';
                        const bottomFontSize = '10px';

                        html += `
                            <div class="timeline-week"
                                style="
                                    width:${itemWidth}px;
                                    min-width:${itemWidth}px;
                                    text-align:center;
                                    padding:${bottomPadding};
                                    background:#ffffff;
                                    font-size:${bottomFontSize};
                                    font-weight:600;
                                    color:#64748b;
                                    border-right:1px solid #edf2f7;
                                    box-sizing:border-box;
                                ">
                                ${item.label}
                            </div>
                        `;
                    });

                    html += `</div>`;

                    html += `
                            </div>
                        </div>
                    `;

                    // Render project and task rows
                    for (const [projectName, projectTasks] of Object.entries(visibleProjectGroups)) {
                        const projectStatus = state.projectStatuses[projectName] || 'pending';
                        const projectId = `project-${Object.keys(visibleProjectGroups).indexOf(projectName)}`;
                        const isExpanded = isProjectExpanded(projectId);

                        html += `
                            <div class="gantt-row project-row ${viewClass}" data-project-id="${projectId}" style="display: grid; grid-template-columns: ${CONFIG.layout.taskColumnWidth}px max-content; align-items: stretch; min-height: 36px; border-bottom: 1px solid #edf2f7; background: #f8fafc;">
                                <div class="gantt-task-column" style="width: ${CONFIG.layout.taskColumnWidth}px; min-width: ${CONFIG.layout.taskColumnWidth}px; padding: 6px 8px; background: #fff; border-right: 1px solid #e5e7eb; display: flex; align-items: center; gap: 6px;">
                                    <button class="project-expand-toggle" data-project-id="${projectId}" style="background: none; border: none; cursor: pointer; min-width: 20px;">
                                        <span style="display:inline-block; transform: rotate(${isExpanded ? 90 : 0}deg); transition:0.2s;">▶</span>
                                    </button>
                                    <div>
                                        <div style="font-size:12px; font-weight:600;">${escapeHtml(projectName)}</div>
                                        <div style="font-size:9px; color:#64748b;">${projectTasks.length} tasks • ${projectStatus}</div>
                                    </div>
                                </div>
                                <div class="gantt-timeline" style="width:${totalWidth}px;"></div>
                            </div>
                        `;

                        if (isExpanded) {
                            projectTasks.forEach(task => {
                                const taskPosition = calculateTaskPosition(task, viewStart, dayCount);
                                if (!taskPosition.isVisible) return;

                                const hasSubtasks = task.subtasks && task.subtasks.length > 0;
                                const isTaskExpanded = state.expandedTasks.has(task.id);

                                html += `
                                    <div class="gantt-row ${viewClass}" style="display:grid; grid-template-columns:${CONFIG.layout.taskColumnWidth}px max-content;">
                                        <div class="gantt-task-column" style="padding:6px 8px; display:flex; gap:6px;">
                                            ${
                                                hasSubtasks
                                                    ? `<button class="task-subtask-toggle" data-task-id="${task.id}" style="border:none;background:none;cursor:pointer;transform:rotate(${isTaskExpanded ? 90 : 0}deg);">▶</button>`
                                                    : `<span style="width:16px;"></span>`
                                            }
                                            <div>
                                                <div style="font-size:11px;font-weight:600;">${escapeHtml(task.name)}</div>
                                                <div style="font-size:9px;color:#64748b;">P: ${task.priority} • ${task.progress}%</div>
                                            </div>
                                        </div>

                                        <div class="gantt-timeline" style="position:relative; width:${totalWidth}px;">
                                            <div style="position:absolute; left:${taskPosition.left}px; width:${taskPosition.width}px; top:5px;">
                                                <div style="height:24px; border-radius:6px; background:#3b82f6; color:white; font-size:10px; display:flex; align-items:center; padding:0 6px;">
                                                    ${task.progress}%
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                `;

                                if (hasSubtasks && isTaskExpanded) {
                                    task.subtasks.forEach(subtask => {
                                        const subtaskStart = subtask.start_date || subtask.start || task.start;
                                        const subtaskEnd = subtask.due_date || subtask.end || task.end;

                                        const subtaskForPosition = {
                                            ...subtask,
                                            start: subtaskStart,
                                            end: subtaskEnd
                                        };

                                        const subtaskPosition = calculateTaskPosition(subtaskForPosition, viewStart, dayCount);
                                        const subtaskProgress = subtask.progress || subtask.completion_rate || 0;
                                        const subtaskStatus = subtask.status || 'pending';

                                        html += `
                                            <div class="gantt-row subtask-row ${viewClass}" style="display: grid; grid-template-columns: ${CONFIG.layout.taskColumnWidth}px max-content; align-items: stretch; min-height: 46px; border-bottom: 1px solid #edf2f7; background:#f8fafc;">
                                                <div class="gantt-task-column" style="width: ${CONFIG.layout.taskColumnWidth}px; min-width: ${CONFIG.layout.taskColumnWidth}px; padding: 6px 8px 6px 32px; background:#f8fafc; border-right: 1px solid #e5e7eb;">
                                                    <div class="task-name" style="font-size:10px; font-weight:600; line-height:1.2;">
                                                        ↳ ${escapeHtml(subtask.title || subtask.name || 'Untitled Subtask')}
                                                    </div>
                                                    <div class="task-meta" style="font-size:9px; color:#64748b; display:flex; gap:6px; flex-wrap:wrap;">
                                                        <span>P: <strong>${subtask.priority || 'Low'}</strong></span>
                                                        <span>PRG: <strong>${subtaskProgress}%</strong></span>
                                                    </div>
                                                </div>

                                                <div class="gantt-timeline" style="position: relative; min-height: 46px; width:${totalWidth}px; min-width:${totalWidth}px; background: repeating-linear-gradient(to right, #f8fafc 0, #f8fafc 1px, transparent 1px, transparent ${dayWidth}px);">
                                                    ${
                                                        subtaskPosition.isVisible
                                                            ? `
                                                                <div class="task-bar-container" style="position:absolute; left:${subtaskPosition.left}px; top:7px; width:${subtaskPosition.width}px;">
                                                                    <div class="task-bar subtask-bar ${subtaskStatus}" style="height:22px; border-radius:5px; background:${subtaskStatus === 'completed' ? GanttConfig.colors.status.completed : GanttConfig.colors.primary}; width:100%; position:relative; overflow:hidden; box-shadow:0 1px 3px rgba(0,0,0,0.12); display:flex; align-items:center; padding:0 7px;">
                                                                        <div class="task-progress-fill" style="position:absolute; left:0; top:0; height:100%; background:rgba(255,255,255,0.3); width:${subtaskProgress}%; border-radius:5px;"></div>
                                                                        <span style="position:relative; z-index:1; font-size:10px; font-weight:600; color:white;">${subtaskProgress}%</span>
                                                                    </div>
                                                                    <div style="margin-top:3px; font-size:8px; color:#64748b; white-space:nowrap;">
                                                                        ${formatDate(parseDate(subtaskStart))} → ${formatDate(parseDate(subtaskEnd))}
                                                                    </div>
                                                                </div>
                                                            `
                                                            : ''
                                                    }
                                                </div>
                                            </div>
                                        `;
                                    });
                                }
                            });
                        }
                    }

                    if (Object.keys(visibleProjectGroups).length === 0) {
                        html += `
                            <div class="gantt-row empty-period-row" style="display: grid; grid-template-columns: ${CONFIG.layout.taskColumnWidth}px max-content; min-height: 48px; border-bottom: 1px solid #edf2f7;">
                                <div class="gantt-task-column gantt-task-info" style="padding: 6px 8px; display: flex; flex-direction: column; justify-content: center;">
                                    <div class="task-name" style="font-size: 11px; font-weight: 600;">No tasks</div>
                                    <div class="task-meta" style="font-size: 9px; color: #94a3b8; margin-top: 2px;">Try another date range</div>
                                </div>
                                <div class="gantt-timeline empty-period-timeline" style="width:${totalWidth}px; min-width:${totalWidth}px;"></div>
                            </div>
                        `;
                    }

                    html += `</div>`;
                    dom.chart.innerHTML = html;

                    document.querySelectorAll('.task-subtask-toggle').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();

                        const taskId = btn.getAttribute('data-task-id');

                        if (!state.expandedTasks) {
                            state.expandedTasks = new Set();
                        }

                        if (state.expandedTasks.has(taskId)) {
                            state.expandedTasks.delete(taskId);
                        } else {
                            state.expandedTasks.add(taskId);
                        }

                        applySearchAndFilters();
                    });
                });

                    addGanttStyles(dayWidth);

                    document.querySelectorAll('.task-bar').forEach(bar => {
                        const taskId = bar.getAttribute('data-task-id');
                        const taskData = taskCache.get(taskId);

                        if (taskData) {
                            bar.addEventListener('click', (e) => {
                                e.stopPropagation();
                                showTaskModal(taskData);
                            });

                            let tooltipTimeout;
                            bar.addEventListener('mouseenter', (e) => {
                                clearTimeout(tooltipTimeout);
                                showTooltip(e, taskData, bar);
                            });

                            bar.addEventListener('mouseleave', () => {
                                tooltipTimeout = setTimeout(() => hideTooltip(), 100);
                            });
                        }
                    });

                    document.querySelectorAll('.project-expand-toggle').forEach(btn => {
                        btn.addEventListener('click', (e) => {
                            e.stopPropagation();
                            const projectId = btn.getAttribute('data-project-id');
                            toggleProjectExpanded(projectId);
                            applySearchAndFilters();
                        });
                    });

                    // setTimeout(() => drawTaskArrows(), 100);
                };

                const addGanttStyles = (dayWidth) => {
                    const styleId = 'gantt-combined-styles';
                    if (document.getElementById(styleId)) return;
                    
                    const style = document.createElement('style');
                    style.id = styleId;
                    style.textContent = `
                        .gantt-grid { width: 100%; overflow-x: auto; border: 1px solid #dbe3ea; border-radius: 10px; background: #fff; }
                        .task-bar { transition: all 0.2s ease; }
                        .task-bar:hover { transform: translateY(-2px) scaleX(1.02); filter: brightness(1.1); box-shadow: 0 4px 8px rgba(0,0,0,0.15) !important; }
                        .task-progress-fill { transition: width 0.3s ease; }
                        .task-progress-label { transition: all 0.2s ease; }
                        .task-bar:hover .task-progress-label { text-shadow: 0 1px 3px rgba(0,0,0,0.2); }
                        #tooltip { position: fixed; background: rgba(0, 0, 0, 0.9); color: white; padding: 8px 12px; border-radius: 6px; font-size: 12px; pointer-events: none; z-index: 10000; white-space: nowrap; box-shadow: 0 2px 8px rgba(0,0,0,0.2); transition: opacity 0.2s ease; opacity: 0; }
                        #tooltip.active { opacity: 1; }
                        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
                        @keyframes slideOut { from { transform: translateX(0); opacity: 1; } to { transform: translateX(100%); opacity: 0; } }
                        @keyframes statPulse { 0% { transform: scale(1); opacity: 1; } 50% { transform: scale(1.15); opacity: 0.7; } 100% { transform: scale(1); opacity: 1; } }
                        .stat-pulse { animation: statPulse 0.3s ease-out !important; }
                    `;
                    document.head.appendChild(style);
                };
            
                // Task Modal functions (from version 1, fully functional)
                const showTaskModal = (task) => {
                    const viewMode = document.getElementById('view-mode');
                    const editMode = document.getElementById('edit-mode');
                    const editBtn = document.getElementById('modal-edit-todo');
                    const saveBtn = document.getElementById('modal-save-todo');
                    
                    if (!viewMode || !editMode || !editBtn || !saveBtn) {
                        console.error('Modal elements not found');
                        showNotification('Error loading task details', 'error');
                        return;
                    }
                    
                    state.currentTaskData = task;
                    state.currentTodoId = task.id.replace('todo-', '');
                    
                    viewMode.style.display = 'block';
                    editMode.style.display = 'none';
                    editBtn.style.display = 'inline-block';
                    editBtn.disabled = false;
                    editBtn.textContent = 'Edit';
                    saveBtn.style.display = 'none';
                    saveBtn.disabled = false;
                    
                    // Populate view mode
                    const titleElement = document.getElementById('modal-task-title');
                    const statusElement = document.getElementById('modal-task-status');
                    const remarksElement = document.getElementById('modal-task-remarks');
                    const datesElement = document.getElementById('modal-task-dates');
                    const assigneeElement = document.getElementById('modal-task-assignee');
                    const priorityElement = document.getElementById('modal-task-priority');
                    
                    if (titleElement) titleElement.textContent = task.name;
                    if (statusElement) {
                        statusElement.textContent = task.status.replace('_', ' ');
                        statusElement.className = `status-badge ${task.status}`;
                    }
                    const statusTextElement = document.getElementById('modal-task-status-text');
                    if (statusTextElement) {
                        statusTextElement.textContent = task.status.replace('_', ' ');
                    }
                    if (remarksElement) remarksElement.textContent = task.remarks || 'No remarks available';
                    if (datesElement) datesElement.textContent = `${task.start || 'N/A'} - ${task.end || 'N/A'}`;
                    if (assigneeElement) assigneeElement.textContent = task.assignee || 'Unassigned';
                    if (priorityElement) priorityElement.textContent = (task.priority || 'Medium').charAt(0).toUpperCase() + (task.priority?.slice(1) || 'edium');
                    
                    const progressPercent = task.progress || 0;
                    const progressNumElement = document.getElementById('modal-task-progress-num');
                    const circle = document.getElementById('modal-progress-circle');
                    if (progressNumElement) progressNumElement.textContent = progressPercent;
                    if (circle) {
                        const circumference = 2 * Math.PI * 45;
                        const offset = circumference - (progressPercent / 100) * circumference;
                        circle.style.strokeDashoffset = offset;
                    }
                    
                    // Render subtasks
                    const renderSubtasks = (subtasks) => {
                        const subtasksList = document.getElementById('modal-subtasks-list');
                        const subtaskCount = document.getElementById('subtask-count');
                        
                        if (!subtasksList || !subtaskCount) return;
                        
                        subtaskCount.textContent = subtasks?.length || 0;
                        subtasksList.innerHTML = '';
                        
                        if (!subtasks || subtasks.length === 0) {
                            subtasksList.innerHTML = '<div class="subtask-empty">No subtasks</div>';
                            return;
                        }
                        
                        subtasks.forEach(subtask => {
                            const subtaskEl = document.createElement('div');
                            subtaskEl.className = 'subtask-item';
                            
                            const statusColor = subtask.status || 'pending';
                            const priorityClass = (subtask.priority || 'medium').toLowerCase();
                            const assigneeName = subtask.assigned_users && subtask.assigned_users.length > 0 
                                ? subtask.assigned_users.map(u => u.name).join(', ')
                                : 'Unassigned';
                            
                            subtaskEl.innerHTML = `
                                <div class="subtask-status-indicator ${statusColor}"></div>
                                <div class="subtask-content">
                                    <div class="subtask-title">${subtask.title || 'Untitled'}</div>
                                    <div class="subtask-meta">
                                        <span class="subtask-priority ${priorityClass}">${(subtask.priority || 'Medium').charAt(0).toUpperCase() + (subtask.priority?.slice(1) || 'edium')}</span>
                                        <span>${assigneeName}</span>
                                        ${subtask.due_date ? `<span>${formatDate(parseDate(subtask.due_date))}</span>` : ''}
                                    </div>
                                </div>
                            `;
                            
                            subtasksList.appendChild(subtaskEl);
                        });
                    };
                    
                    // Fetch and display subtasks
                    const fetchAndRenderSubtasks = async () => {
                        try {
                            const todoId = state.currentTodoId;
                            const csrfToken = getCsrfToken();
                            if (!csrfToken) throw new Error('CSRF token not available');
                            
                            const response = await fetch(`/todos/${todoId}`, {
                                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                            });
                            
                            if (!response.ok) throw new Error('Failed to fetch subtasks');
                            const todoData = await response.json();
                            
                            renderSubtasks(todoData.subtasks || []);
                        } catch (error) {
                            console.error('Error fetching subtasks:', error);
                            renderSubtasks([]);
                        }
                    };
                    
                    // Fetch subtasks on modal open
                    fetchAndRenderSubtasks();
                    
                    // Clone buttons to remove old listeners
                    const newEditBtn = editBtn.cloneNode(true);
                    editBtn.parentNode.replaceChild(newEditBtn, editBtn);
                    const newSaveBtn = saveBtn.cloneNode(true);
                    saveBtn.parentNode.replaceChild(newSaveBtn, saveBtn);
                    
                    const finalEditBtn = document.getElementById('modal-edit-todo');
                    const finalSaveBtn = document.getElementById('modal-save-todo');
                    
                    if (finalEditBtn) {
                        finalEditBtn.onclick = async function(e) {
                            e.preventDefault();
                            if (this.disabled) return;
                            this.disabled = true;
                            this.textContent = 'Loading...';
                            
                            try {
                                const todoId = state.currentTodoId;
                                let todoData = state.todoDataCache.get(todoId);
                                if (!todoData) {
                                    const csrfToken = getCsrfToken();
                                    if (!csrfToken) throw new Error('CSRF token not available');
                                    const response = await fetch(`/todos/${todoId}`, {
                                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                                    });
                                    if (!response.ok) throw new Error('Failed to fetch task details');
                                    todoData = await response.json();
                                    state.todoDataCache.set(todoId, todoData);
                                }
                                
                                if (viewMode) viewMode.style.display = 'none';
                                if (editMode) editMode.style.display = 'block';
                                
                                const editTitle = document.getElementById('edit-title');
                                const editDescription = document.getElementById('edit-description');
                                const editPriority = document.getElementById('edit-priority');
                                const editStatus = document.getElementById('edit-status');
                                const editStartDate = document.getElementById('edit-start-date');
                                const editDueDate = document.getElementById('edit-due-date');
                                const editCompletionRate = document.getElementById('edit-completion-rate');
                                const editTaskWeight = document.getElementById('edit-task-weight');
                                
                                if (editTitle) editTitle.value = todoData.title || '';
                                if (editDescription) editDescription.value = todoData.description || '';
                                if (editPriority) editPriority.value = todoData.priority || 'medium';
                                if (editStatus) editStatus.value = todoData.status || 'pending';
                                if (editStartDate) editStartDate.value = todoData.created_at ? todoData.created_at.split('T')[0] : '';
                                if (editDueDate) editDueDate.value = todoData.due_date ? todoData.due_date.split('T')[0] : '';
                                if (editCompletionRate) editCompletionRate.value = todoData.completion_rate || 0;
                                if (editTaskWeight) editTaskWeight.value = todoData.task_weight || 10;
                                
                                await loadProjectActivities(todoData.project_activity_id);
                                if (todoData.project_id) {
                                    await loadAssignedUsers(todoData.project_id, todoData.assigned_users);
                                }
                                
                                if (finalEditBtn) finalEditBtn.style.display = 'none';
                                if (finalSaveBtn) {
                                    finalSaveBtn.style.display = 'inline-block';
                                    finalSaveBtn.disabled = false;
                                }
                            } catch (error) {
                                console.error('Error:', error);
                                showNotification('Failed to load task details: ' + error.message, 'error');
                                this.disabled = false;
                                this.textContent = 'Edit';
                            }
                        };
                    }
                    
                    if (finalSaveBtn) {
                        finalSaveBtn.onclick = async function(e) {
                            e.preventDefault();
                            if (this.disabled) return;
                            
                            const titleInput = document.getElementById('edit-title');
                            const title = titleInput?.value.trim();
                            if (!title) {
                                showNotification('Task title is required', 'error');
                                return;
                            }
                            
                            this.disabled = true;
                            const originalText = this.textContent;
                            this.textContent = 'Saving...';
                            
                            try {
                                const todoId = state.currentTodoId;
                                const csrfToken = getCsrfToken();
                                if (!csrfToken) throw new Error('CSRF token not available');
                                
                                const assignedUsersSelect = document.getElementById('edit-assigned-users');
                                const assignedTo = assignedUsersSelect ? Array.from(assignedUsersSelect.selectedOptions).map(opt => opt.value) : [];
                                
                                const formData = {
                                    title: title,
                                    remarks: document.getElementById('edit-remarks')?.value || '',
                                    priority: document.getElementById('edit-priority')?.value || 'medium',
                                    status: document.getElementById('edit-status')?.value || 'pending',
                                    created_at: document.getElementById('edit-start-date')?.value || null,
                                    due_date: document.getElementById('edit-due-date')?.value || null,
                                    completion_rate: parseInt(document.getElementById('edit-completion-rate')?.value) || 0,
                                    task_weight: parseFloat(document.getElementById('edit-task-weight')?.value) || 10,
                                    project_activity_id: document.getElementById('edit-project-activity')?.value || null,
                                    assigned_to: assignedTo
                                };
                                
                                const response = await fetch(`/todos/${todoId}`, {
                                    method: 'PUT',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': csrfToken,
                                        'X-Requested-With': 'XMLHttpRequest'
                                    },
                                    body: JSON.stringify(formData)
                                });
                                
                                if (!response.ok) {
                                    let errorMsg = 'Failed to save task';
                                    try {
                                        const errorData = await response.json();
                                        errorMsg = errorData.message || errorData.errors ? Object.values(errorData.errors).flat().join(', ') : response.statusText;
                                    } catch (parseError) {
                                        errorMsg = response.statusText || `HTTP ${response.status} Error`;
                                    }
                                    throw new Error(errorMsg);
                                }
                                
                                const updatedTodo = await response.json();
                                state.todoDataCache.set(todoId, updatedTodo);
                                
                                if (viewMode) viewMode.style.display = 'block';
                                if (editMode) editMode.style.display = 'none';
                                
                                // Refresh subtasks display
                                renderSubtasks(updatedTodo.subtasks || []);
                                
                                if (titleElement) titleElement.textContent = updatedTodo.title;
                                if (statusElement) {
                                    statusElement.textContent = updatedTodo.status.replace('_', ' ');
                                    statusElement.className = `status-badge ${updatedTodo.status}`;
                                }
                                if (remarksElement) remarksElement.textContent = updatedTodo.remarks || 'No remarks';
                                if (datesElement) {
                                    const startDate = updatedTodo.created_at ? formatDate(parseDate(updatedTodo.created_at)) : 'N/A';
                                    const endDate = updatedTodo.due_date ? formatDate(parseDate(updatedTodo.due_date)) : 'N/A';
                                    datesElement.textContent = `${startDate} - ${endDate}`;
                                }
                                if (assigneeElement) assigneeElement.textContent = updatedTodo.assigned_users?.map(u => u.name).join(', ') || 'Unassigned';
                                
                                if (finalEditBtn) {
                                    finalEditBtn.style.display = 'inline-block';
                                    finalEditBtn.disabled = false;
                                    finalEditBtn.textContent = 'Edit';
                                }
                                this.style.display = 'none';
                                this.disabled = false;
                                this.textContent = originalText;
                                
                                showNotification('✓ Task updated successfully!', 'success');
                                await fetchTasks();
                                closeTaskModal();
                            } catch (error) {
                                console.error('Save error:', error);
                                showNotification('Failed to save: ' + error.message, 'error');
                                this.textContent = originalText;
                                this.disabled = false;
                            }
                        };
                    }
                    
                    if (dom.modal) {
                        dom.modal.classList.add('active');
                        document.body.style.overflow = 'hidden';
                    }
                };

                const loadProjectActivities = async (selectedId) => {
                    try {
                        const response = await fetch(GanttConfig.getEndpoint('activities'), { headers: { 'Accept': 'application/json' } });
                        if (response.ok) {
                            const activities = await response.json();
                            const select = document.getElementById('edit-project-activity');
                            if (select) {
                                select.innerHTML = '<option value="">Select Project Activity</option>';
                                activities.forEach(activity => {
                                    const option = document.createElement('option');
                                    option.value = activity.id;
                                    option.textContent = activity.name;
                                    if (activity.id === selectedId) option.selected = true;
                                    select.appendChild(option);
                                });
                            }
                        }
                    } catch (error) {
                        console.error(GanttConfig.labels.failedToLoadActivities, error);
                    }
                };

                const loadAssignedUsers = async (projectId, selectedUsers) => {
                    try {
                        const response = await fetch(GanttConfig.getEndpoint('projectMembers', projectId), { headers: { 'Accept': 'application/json' } });
                        if (response.ok) {
                            const members = await response.json();
                            const select = document.getElementById('edit-assigned-users');
                            if (select) {
                                select.innerHTML = '';
                                members.forEach(member => {
                                    const option = document.createElement('option');
                                    option.value = member.user.id;
                                    option.textContent = member.user.name;
                                    if (selectedUsers && selectedUsers.some(u => u.id === member.user.id)) option.selected = true;
                                    select.appendChild(option);
                                });
                            }
                        }
                    } catch (error) {
                        console.error(GanttConfig.labels.failedToLoadUsers, error);
                    }
                };

                window.closeTaskModal = () => {
                    if (dom.modal) dom.modal.classList.remove('active');

                    document.body.style.overflow = '';

                    const viewMode = document.getElementById('view-mode');
                    const editMode = document.getElementById('edit-mode');
                    if (viewMode) viewMode.style.display = 'block';
                    if (editMode) editMode.style.display = 'none';
                    state.currentTodoId = null;
                    state.currentTaskData = null;

                    const editBtn = document.getElementById('modal-edit-todo');
                    const saveBtn = document.getElementById('modal-save-todo');
                    if (editBtn) {
                        editBtn.style.display = 'inline-block';
                        editBtn.disabled = false;
                        editBtn.textContent = 'Edit';
                    }
                    if (saveBtn) {
                        saveBtn.style.display = 'none';
                        saveBtn.disabled = false;
                    }
                };

                const changeQuarterFilter = () => {
                    const quarterFilter = document.getElementById('quarter-filter');
                    if (!quarterFilter) return;

                        state.selectedQuarter = parseInt(quarterFilter.value, 10) || 1;
                        state.offset = 0;
                        fetchTasks();
        };

                const changeView = () => {
                    const viewSelect = document.querySelector(GanttConfig.getSelector('viewSelect'));
                    if (viewSelect) {
                        state.view = viewSelect.value;
                        state.offset = 0;

                        if (state.view !== 'month') state.selectedMonth = null;

                        if (state.view === 'quarter') {
                            state.selectedQuarter = 1;
                        }

                        toggleMonthFilterVisibility();
                        toggleQuarterFilterVisibility();

                        fetchTasks();
                    }
                };

                const changeMonthFilter = () => {
                    const monthFilter = document.querySelector(GanttConfig.getSelector('monthFilter'));
                    if (!monthFilter) return;
                    state.selectedMonth = monthFilter.value === '' ? null : parseInt(monthFilter.value, 10);
                    state.offset = 0;
                    fetchTasks();
                };

                const navigate = (direction) => {
                    state.offset += direction;
                    fetchTasks();
                };

                const resetToToday = () => {
                    state.offset = 0;
                    state.currentDate = new Date();
                    fetchTasks();
                };

                // Enhanced Export Functions (from version 2)
const ExportToexcel = () => {
    if (!state.tasks || state.tasks.length === 0) {
        showNotification(GanttConfig.labels.noTasksToExport, 'error');
        return;
    }

    try {
        const validTasks = state.tasks.filter(t => t.start && t.end);

        const minDate = new Date(Math.min(...validTasks.map(t => parseDate(t.start))));
        const maxDate = new Date(Math.max(...validTasks.map(t => parseDate(t.end))));

        const monthList = [];
        let cursor = new Date(minDate.getFullYear(), minDate.getMonth(), 1);

        while (cursor <= maxDate) {
            const year = cursor.getFullYear();
            const month = cursor.getMonth();
            const weeks = Math.ceil(new Date(year, month + 1, 0).getDate() / 7);

            monthList.push({
                name: cursor.toLocaleDateString('en-US', { month: 'long', year: 'numeric' }),
                year,
                month,
                weeks
            });

            cursor = new Date(year, month + 1, 1);
        }

        const weekCells = [];

        monthList.forEach(m => {
            for (let i = 1; i <= m.weeks; i++) {
                weekCells.push({
                    label: `W${i}`,
                    year: m.year,
                    month: m.month,
                    week: i
                });
            }
        });

        const rows = [];

        state.tasks.forEach((task, index) => {
            const mainNumber = index + 1;

            rows.push(`
                <tr>
                    <td>${mainNumber}</td>
                    <td class="activity bold">${mainNumber}. ${escapeHtml(task.name || '')}</td>
                    <td>${escapeHtml(task.assignee || 'Unassigned')}</td>
                    ${weekCells.map(cell => `<td class="${isTaskInWeek(task, cell) ? 'green' : ''}"></td>`).join('')}
                    <td>${escapeHtml(task.remarks || '')}</td>
                </tr>
            `);

            if (task.subtasks && task.subtasks.length > 0) {
                task.subtasks.forEach((subtask, subIndex) => {
                    const subNumber = `${mainNumber}.${subIndex + 1}`;

                    const subtaskData = {
                        start: subtask.start_date || subtask.start || task.start,
                        end: subtask.due_date || subtask.end || task.end
                    };

                    rows.push(`
                        <tr>
                            <td></td>
                            <td class="activity subtask">${subNumber} ${escapeHtml(subtask.title || subtask.name || 'Untitled Subtask')}</td>
                            <td>${escapeHtml(
                                subtask.assigned_users?.map(u => u.name).join(', ') ||
                                task.assignee ||
                                'Unassigned'
                            )}</td>
                            ${weekCells.map(cell => `<td class="${isTaskInWeek(subtaskData, cell) ? 'green' : ''}"></td>`).join('')}
                            <td>${escapeHtml(subtask.remarks || subtask.description || '')}</td>
                        </tr>
                    `);
                });
            }
        });

        const dateRange = `${minDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })} - ${maxDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}`;

        const excelHtml = `
            <html>
            <head>
                <meta charset="UTF-8">
                <style>
                    table { border-collapse: collapse; font-family: Arial, sans-serif; font-size: 11px; }
                    td, th { border: 1px solid #000; padding: 5px; text-align: center; vertical-align: middle; }
                    .title { font-size: 16px; font-weight: bold; text-align: center; border: none; }
                    .subtitle { font-size: 13px; font-weight: bold; text-align: center; border: none; }
                    .activity { text-align: left; width: 420px; }
                    .subtask { padding-left: 35px; font-size: 10px; }
                    .assigned { width: 180px; }
                    .week { width: 35px; }
                    .remarks { width: 280px; }
                    .green { background: #70ad47; }
                    .bold { font-weight: bold; }
                </style>
            </head>
            <body>
                <table>
                    <tr>
                        <td colspan="${weekCells.length + 4}" class="title">
                            Police Community Relations Management Information System (PCRMIS) - SCND Module
                        </td>
                    </tr>
                    <tr>
                        <td colspan="${weekCells.length + 4}" class="subtitle">SCHEDULE OF ACTIVITIES (SoA)</td>
                    </tr>
                    <tr>
                        <td colspan="${weekCells.length + 4}" class="subtitle">${dateRange}</td>
                    </tr>

                    <tr>
                        <th rowspan="2">No.</th>
                        <th rowspan="2">ACTIVITIES</th>
                        <th rowspan="2" class="assigned">ASSIGNED TO</th>
                        ${monthList.map(m => `<th colspan="${m.weeks}">${m.name}</th>`).join('')}
                        <th rowspan="2" class="remarks">REMARKS</th>
                    </tr>

                    <tr>
                        ${weekCells.map(w => `<th class="week">${w.label}</th>`).join('')}
                    </tr>

                    ${rows.join('')}
                </table>
            </body>
            </html>
        `;

        const blob = new Blob(['\uFEFF' + excelHtml], {
            type: 'application/vnd.ms-excel;charset=utf-8;'
        });

        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = `schedule-of-activities-${new Date().toISOString().split('T')[0]}.xls`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        showNotification('Development Team report exported successfully!', 'success');

    } catch (error) {
        console.error('Excel Export error:', error);
        showNotification('Excel export failed: ' + error.message, 'error');
    }
};

const isTaskInWeek = (task, cell) => {
    if (!task.start || !task.end) return false;

    const taskStart = parseDate(task.start);
    const taskEnd = parseDate(task.end);

    const weekStart = new Date(cell.year, cell.month, ((cell.week - 1) * 7) + 1);
    const weekEnd = new Date(cell.year, cell.month, cell.week * 7);

    return taskStart <= weekEnd && taskEnd >= weekStart;
};

            const exportToExcel = () => {
                if (!state.tasks || state.tasks.length === 0) {
                    showNotification(GanttConfig.labels.noTasksToExport, 'error');
                    return;
                }

                try {
                    const validTasks = state.tasks.filter(t => t.start && t.end);

                    const minDate = new Date(Math.min(...validTasks.map(t => parseDate(t.start))));
                    const maxDate = new Date(Math.max(...validTasks.map(t => parseDate(t.end))));

                    const monthList = [];
                    let cursor = new Date(minDate.getFullYear(), minDate.getMonth(), 1);

                    while (cursor <= maxDate) {
                        const year = cursor.getFullYear();
                        const month = cursor.getMonth();
                        const monthName = cursor.toLocaleDateString('en-US', { month: 'long' }).toUpperCase();
                        const weeksInMonth = Math.ceil(new Date(year, month + 1, 0).getDate() / 7);

                        monthList.push({
                            name: monthName,
                            year,
                            month,
                            weeks: weeksInMonth
                        });

                        cursor = new Date(year, month + 1, 1);
                    }

                    const weekCells = [];

                    monthList.forEach(m => {
                        for (let i = 1; i <= m.weeks; i++) {
                            weekCells.push({
                                label: `W${i}`,
                                year: m.year,
                                month: m.month,
                                week: i
                            });
                        }
                    });

                    const totalWeekCount = weekCells.length;

                    const totalWeight = state.tasks.reduce((sum, task) => {
                        return sum + Number(task.task_weight || 10);
                    }, 0);

                    const totalCompletion = state.tasks.reduce((sum, task) => {
                        const weight = Number(task.task_weight || 10);
                        const progress = Number(task.progress || 0);
                        return sum + ((weight * progress) / 100);
                    }, 0).toFixed(2);

                    let excelHtml = `
                        <html>
                        <head>
                            <meta charset="UTF-8">
                            <style>
                                table { border-collapse: collapse; font-family: Arial, sans-serif; font-size: 11px; }
                                th, td { border: 1px solid #000; padding: 5px; text-align: center; vertical-align: middle; }
                                .title { background:#001b45; color:#fff; font-weight:bold; font-size:16px; }
                                .blue-head { background:#b8c9e6; font-weight:bold; }
                                .activity { text-align:left; }
                                .planned { background:#777; }
                                .active { background:#ffff00; }
                                .done { background:#002060; }
                                .overall td { background:#b8c9e6; font-weight:bold; }
                            </style>
                        </head>
                        <body>
                            <table>
                                <tr>
                                    <th colspan="${totalWeekCount + 7}" class="title">
                                        GANTT CHART<br>SCHEDULE OF ACTIVITIES
                                    </th>
                                </tr>

                                <tr>
                                    <th rowspan="3" class="blue-head">ACTIVITIES</th>
                                    <th rowspan="3" class="blue-head">Allotted<br>Weight</th>
                                    <th colspan="${totalWeekCount}">${minDate.getFullYear()}</th>
                                    <th colspan="2" class="blue-head">Current<br>Week</th>
                                    <th colspan="2" class="blue-head">Progress</th>
                                    <th rowspan="3" class="blue-head">Remarks</th>
                                </tr>

                                <tr>
                                    ${monthList.map(m => `<th colspan="${m.weeks}">${m.name}</th>`).join('')}
                                    <th class="blue-head">Actual<br>Status</th>
                                    <th class="blue-head">%</th>
                                    <th class="blue-head">Actual<br>Status</th>
                                    <th class="blue-head">%</th>
                                </tr>

                                <tr>
                                    ${weekCells.map(w => `<th>${w.label}</th>`).join('')}
                                    <th class="blue-head"></th>
                                    <th class="blue-head"></th>
                                    <th class="blue-head"></th>
                                    <th class="blue-head"></th>
                                </tr>

                                ${state.tasks.map(task => {
                                    const weight = Number(task.task_weight || 10);
                                    const progress = Number(task.progress || 0);
                                    const weightedCompletion = ((weight * progress) / 100).toFixed(2);

                                    const taskStart = parseDate(task.start);
                                    const taskEnd = parseDate(task.end);

                                    return `
                                        <tr>
                                            <td class="activity">${escapeHtml(task.name || '')}</td>
                                            <td>${weight}%</td>

                                            ${weekCells.map(cell => {
                                                const weekStart = new Date(cell.year, cell.month, ((cell.week - 1) * 7) + 1);
                                                const weekEnd = new Date(cell.year, cell.month, cell.week * 7);

                                                if (taskEnd < weekStart || taskStart > weekEnd) {
                                                    return `<td class="planned"></td>`;
                                                }

                                                if (progress >= 100) {
                                                    return `<td class="done"></td>`;
                                                }

                                                return `<td class="active"></td>`;
                                            }).join('')}

                                            <td>${progress >= 100 ? '100%' : '-'}</td>
                                            <td>${progress >= 100 ? weightedCompletion + '%' : '-'}</td>
                                            <td>${progress ? progress + '%' : '-'}</td>
                                            <td>${weightedCompletion}%</td>
                                            <td>${escapeHtml(task.remarks || 'Auto-created default project task')}</td>
                                        </tr>
                                    `;
                                }).join('')}

                                <tr class="overall">
                                    <td>Overall Percentage</td>
                                    <td>${totalWeight}%</td>
                                    ${weekCells.map(() => `<td></td>`).join('')}
                                    <td colspan="2">-</td>
                                    <td colspan="2">${totalCompletion}%</td>
                                    <td></td>
                                </tr>
                            </table>
                        </body>
                        </html>
                    `;

                    const BOM = '\uFEFF';
                    const blob = new Blob([BOM + excelHtml], {
                        type: 'application/vnd.ms-excel'
                    });

                    const timestamp = new Date().toISOString().split('T')[0];
                    const link = document.createElement('a');
                    link.href = URL.createObjectURL(blob);
                    link.download = `schedule-of-activities-${timestamp}.xls`;
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);

                    showNotification('Excel schedule exported successfully!', 'success');

                } catch (error) {
                    console.error('Excel Export error:', error);
                    showNotification('Excel export failed: ' + error.message, 'error');
                }
            };

            const setupExportDropdown = () => {
                const exportContainer = document.querySelector(GanttConfig.getSelector('exportButtonsGroup'));
                if (!exportContainer) return;

                exportContainer.innerHTML = `
                    <button id="open-project-btn" class="export-btn" style="padding: 8px 16px;" title="Open selected project" disabled>
                        🔗 Open Project
                    </button>

                    <div class="export-dropdown" style="position: relative; display: inline-block;">
                        <button class="export-btn" id="export-dropdown-trigger" style="padding: 8px 16px; background: ${GanttConfig.colors.primary}; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 500;">
                            📥 Export <span class="dropdown-icon" style="font-size: 10px; transition: transform 0.2s;">▼</span>
                        </button>

                        <div class="export-menu" style="
                            position: absolute;
                            top: calc(100% + 8px);
                            right: 0;
                            background: white;
                            border-radius: 12px;
                            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
                            min-width: 220px;
                            z-index: 1000;
                            border: 1px solid #e2e8f0;
                            overflow: hidden;
                            opacity: 0;
                            visibility: hidden;
                            transform: translateY(-8px);
                            transition: all 0.2s ease;
                        ">

                         <button id="export-csv-btn" style="
                            width: 100%;
                            display: flex;
                            align-items: center;
                            gap: 12px;
                            padding: 12px 16px;
                            background: white;
                            border: none;
                            font-size: 13px;
                            font-weight: 600;
                            cursor: pointer;
                            white-space: nowrap;
                            text-align: left;
                        ">
                                📋 Report for Development Team
                            </button>

                            <button id="export-excel-btn" style="
                                width: 100%;
                                display: flex;
                                align-items: center;
                                gap: 10px;
                                padding: 10px 14px;
                                background: white;
                                border: none;
                                font-size: 13px;
                                font-weight: 500;
                                cursor: pointer;
                            ">
                                📊 Report for Director
                            </button>

                        </div>
                    </div>
                `;

                const trigger = document.getElementById('export-dropdown-trigger');
                const dropdown = document.querySelector('.export-dropdown');
                const menu = document.querySelector('.export-menu');
                const openProjectBtn = document.getElementById('open-project-btn');

                // Dropdown toggle
                if (trigger && dropdown && menu) {
                    trigger.addEventListener('click', (e) => {
                        e.stopPropagation();
                        const isActive = dropdown.classList.contains('active');

                        dropdown.classList.toggle('active');
                        menu.style.opacity = isActive ? '0' : '1';
                        menu.style.visibility = isActive ? 'hidden' : 'visible';
                        menu.style.transform = isActive ? 'translateY(-8px)' : 'translateY(0)';

                        const icon = trigger.querySelector('.dropdown-icon');
                        if (icon) icon.style.transform = isActive ? 'rotate(0deg)' : 'rotate(180deg)';
                    });

                    document.addEventListener('click', (e) => {
                        if (!dropdown.contains(e.target)) {
                            dropdown.classList.remove('active');
                            menu.style.opacity = '0';
                            menu.style.visibility = 'hidden';
                            menu.style.transform = 'translateY(-8px)';

                            const icon = trigger.querySelector('.dropdown-icon');
                            if (icon) icon.style.transform = 'rotate(0deg)';
                        }
                    });
                }

                // ✅ BUTTON ACTIONS (THIS IS THE FIX)
                const devBtn = document.getElementById('export-csv-btn');
                const directorBtn = document.getElementById('export-excel-btn');

                if (devBtn) {
                    devBtn.addEventListener('click', () => {
                        ExportToexcel(); // your new function
                        dropdown?.classList.remove('active');
                    });
                }

                if (directorBtn) {
                    directorBtn.addEventListener('click', () => {
                        exportToExcel(); // existing function
                        dropdown?.classList.remove('active');
                    });
                }

                if (openProjectBtn) {
                    openProjectBtn.addEventListener('click', () => {
                        if (!state.selectedProjectId) return;
                        window.location.href = `/todos?project=${state.selectedProjectId}`;
                    });
                }

                updateOpenProjectButtonState();
            };

                const escapeCSVField = (field) => {
                    if (field === null || field === undefined) return '';
                    const str = String(field);
                    if (str.includes(',') || str.includes('"') || str.includes('\n') || str.includes('\r')) {
                        return '"' + str.replace(/"/g, '""') + '"';
                    }
                    return str;
                };

                const updateExportButtonState = () => {
                    const trigger = document.querySelector(GanttConfig.getSelector('exportDropdownTrigger'));
                    if (trigger) {
                        const isDisabled = !state.selectedProjectId || state.tasks.length === 0;
                        trigger.disabled = isDisabled;
                        trigger.style.opacity = isDisabled ? '0.5' : '1';
                        trigger.style.cursor = isDisabled ? 'not-allowed' : 'pointer';
                    }
                };

                const updateOpenProjectButtonState = () => {
                    const openProjectBtn = document.getElementById('open-project-btn');
                    if (!openProjectBtn) return;

                    const isDisabled = !state.selectedProjectId;
                    openProjectBtn.disabled = isDisabled;
                    openProjectBtn.style.opacity = isDisabled ? '0.5' : '1';
                    openProjectBtn.style.cursor = isDisabled ? 'not-allowed' : 'pointer';
                };

            const toggleControlsState = (enabled) => {
            const prevBtn = document.querySelector(GanttConfig.getSelector('prevBtn'));
            const nextBtn = document.querySelector(GanttConfig.getSelector('nextBtn'));
            const todayBtn = document.querySelector(GanttConfig.getSelector('todayBtn'));
            const viewSelect = document.querySelector(GanttConfig.getSelector('viewSelect'));
            const monthFilter = document.querySelector(GanttConfig.getSelector('monthFilter'));
            const quarterFilter = document.getElementById('quarter-filter');
            const exportBtn = document.querySelector(GanttConfig.getSelector('exportDropdownTrigger'));
            const openProjectBtn = document.getElementById('open-project-btn');

            const controls = [prevBtn, nextBtn, todayBtn, viewSelect, monthFilter, quarterFilter, exportBtn, openProjectBtn];
            controls.forEach(control => {
                if (control) {
                    control.disabled = !enabled;
                    control.style.opacity = enabled ? '1' : '0.5';
                    control.style.cursor = enabled ? 'pointer' : 'not-allowed';
                }
            });

            updateOpenProjectButtonState();
        };

                const startAutoRefresh = () => {
                    if (state.autoRefreshTimer) clearInterval(state.autoRefreshTimer);
                    if (state.autoRefreshEnabled) {
                        state.autoRefreshTimer = setInterval(() => {
                            if (state.selectedProjectId && !state.loading) fetchTasks();
                        }, state.autoRefreshInterval);
                    }
                };

                const stopAutoRefresh = () => {
                    if (state.autoRefreshTimer) {
                        clearInterval(state.autoRefreshTimer);
                        state.autoRefreshTimer = null;
                    }
                };

                const fetchTopLevelStats = async () => {
                    const csrfToken = getCsrfToken();
                    if (!csrfToken) return;
                    
                    try {
                        const response = await fetch(GanttConfig.getEndpoint('data'), {
                            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                        });
                        if (!response.ok) throw new Error(`HTTP ${response.status}`);
                        const data = await response.json();
                        state.stats = data.stats;
                        renderStats(data.stats);
                    } catch (error) {
                        console.error('Error fetching top-level stats:', error);
                    }
                };

                const fetchStatsOnly = async () => {
                    if (!state.selectedProjectId) return;
                    
                    const csrfToken = getCsrfToken();
                    if (!csrfToken) return;
                    
                    try {
                        const url = new URL(GanttConfig.getEndpoint('data'), window.location.origin);
                        if (state.selectedProjectId) url.searchParams.append('projectId', state.selectedProjectId);
                        const response = await fetch(url, {
                            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                        });
                        if (!response.ok) throw new Error(`HTTP ${response.status}`);
                        const data = await response.json();
                        state.stats = data.stats;
                        renderStats(data.stats);
                        const convertedTasks = convertFrappeToCustomFormat(data.tasks);
                        const overallProgress = calculateOverallProgress(convertedTasks);
                        if (dom.overallProgress) dom.overallProgress.textContent = overallProgress + '%';
                    } catch (error) {
                        console.error('Error fetching stats:', error);
                    }
                };

                const attachSubtasksToTasks = async (tasks) => {
                const csrfToken = getCsrfToken();

                return await Promise.all(tasks.map(async (task) => {
                    try {
                        const todoId = task.id.replace('todo-', '');

                        const response = await fetch(`/todos/${todoId}`, {
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            }
                        });

                        if (!response.ok) return task;

                        const todoData = await response.json();

                        return {
                            ...task,
                            subtasks: todoData.subtasks || []
                        };
                    } catch (error) {
                        console.error('Failed to load subtasks for:', task.id, error);
                        return task;
                    }
                }));
            };

                const fetchTasks = async () => {
                    if (state.loading) return;

                    if (!state.projects || state.projects.length === 0) {
                        showPlaceholder();
                        updateExportButtonState();
                        return;
                    }

                    state.loading = true;

                    try {
                        let url = '/gantt-chart/data';

                        if (state.selectedProjectId !== null) {
                            url += `?projectId=${state.selectedProjectId}`;
                        }

                        const csrfToken = getCsrfToken();

                        const response = await fetch(url, {
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            }
                        });

                        if (!response.ok) {
                            throw new Error(`HTTP ${response.status}`);
                        }

                        const data = await response.json();

                        const convertedTasks = convertFrappeToCustomFormat(data.tasks || []);
                        state.allTasks = await attachSubtasksToTasks(convertedTasks);

                        renderStats(data.stats || {});
                        applySearchAndFilters();
                        updateExportButtonState();

                    } catch (error) {
                        console.error('Failed to fetch tasks:', error);
                        showNotification('Failed to load Gantt chart data: ' + error.message, 'error');
                    } finally {
                        state.loading = false;
                    }
                };

                const validateRequiredElements = () => {
                    const requiredElements = ['chart', 'stats', 'overallProgress', 'modal', 'projectSelect'];
                    const missing = requiredElements.filter(elem => !dom[elem]);
                    if (missing.length > 0) {
                        console.error('Missing required DOM elements:', missing.join(', '));
                        return false;
                    }
                    return true;
                };

                const init = () => {
                    if (!validateRequiredElements()) {
                        console.error('Cannot initialize Gantt chart - missing required elements');
                        return;
                    }

                    toggleControlsState(false);  // Disable controls initially (no project selected)
                    toggleMonthFilterVisibility();
                    initializeRealtimeSync();
                    renderStats({ total_tasks: 0, in_progress: 0, overdue: 0, completed: 0 });
                    fetchTopLevelStats();

                    if (state.statsRefreshTimer) clearInterval(state.statsRefreshTimer);
                    state.statsRefreshTimer = setInterval(() => {
                        if (state.selectedProjectId) fetchStatsOnly();
                        else fetchTopLevelStats();
                    }, state.statsRefreshInterval);

                    const viewSelect = document.querySelector(GanttConfig.getSelector('viewSelect'));
                    const prevBtn = document.querySelector(GanttConfig.getSelector('prevBtn'));
                    const nextBtn = document.querySelector(GanttConfig.getSelector('nextBtn'));
                    const todayBtn = document.querySelector(GanttConfig.getSelector('todayBtn'));
                    const monthFilter = document.querySelector(GanttConfig.getSelector('monthFilter'));
                    const quarterFilter = document.getElementById('quarter-filter');

                    if (viewSelect) viewSelect.addEventListener('change', changeView);
                    if (prevBtn) prevBtn.addEventListener('click', () => navigate(-1));
                    if (nextBtn) nextBtn.addEventListener('click', () => navigate(1));
                    if (todayBtn) todayBtn.addEventListener('click', resetToToday);
                    if (monthFilter) monthFilter.addEventListener('change', changeMonthFilter);
                    if (quarterFilter) quarterFilter.addEventListener('change', changeQuarterFilter);

                    if (dom.projectSelect) dom.projectSelect.addEventListener('change', onProjectSelect);
                    if (dom.modal) dom.modal.addEventListener('click', (e) => { if (e.target === dom.modal) closeTaskModal(); });
                    
                    document.addEventListener('keydown', (e) => {
                        if (e.key === 'Escape' && dom.modal && dom.modal.classList.contains('active')) closeTaskModal();
                    });

                    setupExportDropdown();
                    startAutoRefresh();
                    loadProjects();
                    showPlaceholder();
                    toggleMonthFilterVisibility();
                    toggleQuarterFilterVisibility();
                };

                const cleanup = () => {
                    if (state.statsRefreshTimer) clearInterval(state.statsRefreshTimer);
                    if (state.autoRefreshTimer) clearInterval(state.autoRefreshTimer);
                    taskCache.clear();
                    state.todoDataCache.clear();
                };

                document.addEventListener('DOMContentLoaded', init);
                window.addEventListener('beforeunload', cleanup);
                
                let resizeTimeout;
                window.addEventListener('resize', () => {
                    clearTimeout(resizeTimeout);
                    resizeTimeout = setTimeout(() => {
                        if (state.tasks.length > 0) renderGanttChart(state.tasks);
                    }, 250);
                });
            })();