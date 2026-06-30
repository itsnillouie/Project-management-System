/**
 * Gantt Chart Configuration
 * Centralized configuration for API endpoints, UI text, styling, and other constants
 */

window.GanttConfig = {
    // API Endpoints
    api: {
        baseUrl: '/api',
        endpoints: {
            projects: '/api/projects',
            data: '/gantt-chart/data',
            activities: '/api/project-activities',
            projectMembers: (projectId) => `/api/project-members/${projectId}`
        }
    },

    // DOM Selectors
    selectors: {
        chart: '#gantt-chart',
        stats: '#stats-container',
        overallProgress: '#overall-progress',
        progressDetail: '#progress-detail',
        currentDateDisplay: '#current-date-display',
        tooltip: '#tooltip',
        modal: '#task-modal',
        projectSelect: '#project-select',
        viewSelect: '#view-select',
        prevBtn: '#prev-btn',
        nextBtn: '#next-btn',
        todayBtn: '#today-btn',
        monthFilter: '#month-filter',
        exportDropdownTrigger: '#export-dropdown-trigger',
        exportCSVBtn: '#export-csv-btn',
        exportExcelBtn: '#export-excel-btn',
        exportPDFBtn: '#export-pdf-btn',
        exportPrintBtn: '#export-print-btn',
        taskBar: '.task-bar',
        projectRow: '.gantt-row.project-row',
        timelineHeader: '.timeline-header',
        projectExpandToggle: '.project-expand-toggle',
        exportButtonsGroup: '.export-buttons-group'
    },

    // UI Text & Messages
    labels: {
        noProjectSelected: 'No Project Selected',
        viewAllProjects: 'View All Projects',
        noProjectMessage: 'Select a project from the dropdown above to view its tasks and Gantt chart.',
        noTasksToExport: 'No tasks to export. Please select a project first.',
        exportingPDF: 'Generating PDF...',
        csvExportSuccess: (count) => `CSV exported successfully! (${count} tasks)`,
        excelExportSuccess: (count) => `Excel file exported! (${count} tasks)`,
        pdfExportSuccess: 'PDF downloaded successfully!',
        printSuccess: 'Print dialog opened',
        failedToLoadProjects: 'Failed to load projects: ',
        failedToLoadActivities: 'Error loading activities:',
        failedToLoadUsers: 'Error loading users:',
        errorLoadingModal: 'Error loading task details',
        csvExportFailed: 'Export failed: ',
        excelExportFailed: 'Export failed: ',
        pdfExportFailed: 'Error generating PDF: ',
        pdfLibraryFailed: 'Failed to load PDF library. Please try again.',
        printNotAllowed: 'Please allow pop-ups to print',
        progressTitle: 'Overall Project Progress',
        progressDetail: (count) => `Based on ${count} tasks`,
        selectedProjectProgress: (name, count) => `Overall progress across ${count} tasks`,
        statsLabels: {
            totalTasks: 'Total Tasks',
            inProgress: 'In Progress',
            overdue: 'Overdue',
            completed: 'Completed'
        },
        statusText: {
            pending: 'Pending',
            inProgress: 'In Progress',
            completed: 'Completed',
            overdue: 'Overdue',
            blocked: 'Blocked'
        },
        exportLabels: {
            exportToCSV: '📄 Export to CSV',
            exportToExcel: '📊 Export to Excel (.xls)',
            exportToPDF: '📑 Export as PDF',
            printView: '🖨️ Print View'
        }
    },

    // Colors & Styling
    colors: {
        primary: '#3b82f6',
        primaryDark: '#1e40af',
        background: '#f8fafc',
        backgroundLight: '#fff',
        border: '#e5e7eb',
        borderLight: '#edf2f7',
        text: {
            primary: '#0f172a',
            secondary: '#475569',
            tertiary: '#64748b'
        },
        status: {
            pending: '#f59e0b',
            inProgress: '#3b82f6',
            completed: '#10b981',
            overdue: '#ef4444',
            blocked: '#8b5cf6'
        },
        badge: {
            background: '#e2e8f0',
            text: '#1e293b'
        }
    },

    // Status Mappings
    statusMapping: {
        cssClassToStatus: {
            'status-completed': 'completed',
            'status-progress': 'in-progress',
            'status-pending': 'pending',
            'status-overdue': 'overdue',
            'status-blocked': 'blocked'
        },
        statusPriority: {
            overdue: 1,
            completed: 2,
            inProgress: 3,
            pending: 4,
            blocked: 5
        }
    },

    // Export Configuration
    export: {
        csvHeaders: ['Task Name', 'Project', 'Status', 'Priority', 'Progress (%)', 'Start Date', 'End Date', 'Assignee', 'Description', 'Task Weight', 'Remarks'],
        excelHeaders: ['Task Name', 'Project', 'Status', 'Priority', 'Progress (%)', 'Start Date', 'End Date', 'Assignee', 'Description', 'Task Weight'],
        pdfLibraryUrl: 'https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js',
        filenamePrefix: 'gantt-export',
        pdf: {
            margin: 10,
            orientation: 'landscape',
            unit: 'mm',
            format: 'a4',
            imageQuality: 0.98
        }
    },

    // Timing & Performance
    timing: {
        autoRefresh: 10000,
        statsRefresh: 5000,
        notificationDisplay: 3000,
        animationDuration: 300,
        syncThrottle: 1000,
        resizeDebounce: 250
    },

    // Layout
    layout: {
        taskColumnWidth: 200,
        timelineRowHeight: 64,
        dayWidth: {
            week: 50,
            month: 28,
            quarter: 16,
            year: 10
        },
        responsiveDayWidth: {
            week: { min: 40, max: 60 },
            month: { min: 26, max: 36 },
            quarter: { min: 10, max: 18 },
            year: { min: 3, max: 6 }
        }
    },

    // Views
    views: {
        week: 7,
        month: 31,
        quarter: 92,
        year: 365
    },

    // Z-Index Values
    zIndex: {
        tooltip: 10000,
        modal: 10001,
        sticky: 5,
        hover: 5
    },

    // Performance Limits
    limits: {
        taskCacheSize: 1000
    },

    // Localization
    locale: 'en-US',

    /**
     * Get a color by path (supports nested properties)
     * @param {string} path - Path to color (e.g., 'status.pending')
     * @returns {string} Color value
     */
    getColor(path) {
        const keys = path.split('.');
        let value = this.colors;
        for (const key of keys) {
            value = value?.[key];
        }
        return value || '#000';
    },

    /**
     * Get a label by path
     * @param {string} path - Path to label (e.g., 'statusText.pending')
     * @returns {string} Label text
     */
    getLabel(path) {
        const keys = path.split('.');
        let value = this.labels;
        for (const key of keys) {
            value = value?.[key];
        }
        return typeof value === 'function' ? value : (value || '');
    },

    /**
     * Get API endpoint URL
     * @param {string} key - Endpoint key (e.g., 'projects', 'data')
     * @param {*} params - Parameters for dynamic endpoints
     * @returns {string} Full endpoint URL
     */
    getEndpoint(key, params = null) {
        const endpoint = this.api.endpoints[key];
        if (typeof endpoint === 'function') {
            return endpoint(params);
        }
        return endpoint || '';
    },

    /**
     * Get DOM selector
     * @param {string} key - Selector key
     * @returns {string} CSS selector
     */
    getSelector(key) {
        return this.selectors[key] || '';
    }
};
