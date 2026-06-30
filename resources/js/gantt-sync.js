/**
 * Gantt Chart Real-time Sync Module
 * Handles cross-page synchronization of todo updates with the Gantt chart
 */

(function() {
    'use strict';

    // Send refresh signal to Gantt chart when todo is updated
    const triggerGanttRefresh = () => {
        try {
            // Signal via localStorage for other tabs/windows
            localStorage.setItem('gantt-refresh-signal', 'true');
            console.log('🔄 Gantt refresh signal sent via localStorage');
        } catch (e) {
            console.warn('localStorage unavailable for Gantt sync:', e.message);
        }
    };

    // Monitor AJAX requests for todo updates
    const initializeAjaxMonitoring = () => {
        // Intercept fetch API calls
        const originalFetch = window.fetch;
        window.fetch = async function(...args) {
            const response = await originalFetch.apply(this, args);
            
            // Check if this was a successful todo update request
            if (response.ok && args[0] && typeof args[0] === 'string') {
                const url = args[0].toLowerCase();
                const method = (args[1]?.method || 'GET').toUpperCase();
                
                // Check for todo update requests
                if ((method === 'PUT' || method === 'PATCH') && url.includes('/todos/')) {
                    console.log('✅ Todo updated, triggering Gantt refresh...');
                    // Debounce rapid updates
                    clearTimeout(window.ganttRefreshTimeout);
                    window.ganttRefreshTimeout = setTimeout(() => {
                        triggerGanttRefresh();
                    }, 500);
                }
            }
            
            return response;
        };
    };

    // Listen for form submissions (traditional form updates)
    const initializeFormMonitoring = () => {
        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (form && (form.action.includes('/todos') || form.classList.contains('todo-form'))) {
                const formData = new FormData(form);
                const method = formData.get('_method') || form.method || 'POST';
                
                // Check if it's an update or create operation
                if (method.toUpperCase() === 'PUT' || method.toUpperCase() === 'PATCH' || 
                    form.action.match(/\/todos\/\d+/)) {
                    // Initial trigger on form submission
                    triggerGanttRefresh();
                    
                    // Trigger again after a short delay (to ensure backend processing)
                    setTimeout(() => {
                        triggerGanttRefresh();
                    }, 1000);
                }
            }
        });
    };

    // Export functions for direct triggering
    window.GanttSync = {
        refresh: triggerGanttRefresh,
        trigger: triggerGanttRefresh
    };

    // Initialize on DOM ready
    const initialize = () => {
        console.log('🚀 Gantt Sync module initialized');
        initializeAjaxMonitoring();
        initializeFormMonitoring();
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initialize);
    } else {
        initialize();
    }
})();
