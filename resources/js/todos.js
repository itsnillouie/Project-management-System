const todosPageDataElement = document.getElementById('todos-page-data');
let todosPageData = {};

if (todosPageDataElement) {
    try {
        todosPageData = JSON.parse(todosPageDataElement.textContent || '{}');
    } catch (error) {
        console.error('Invalid todos page data JSON:', error);
        todosPageData = {};
    }
}

const projectId = Number(todosPageData.projectId || 0);
const projectStartDate = todosPageData.projectStartDate || null;
const projectEndDate = todosPageData.projectEndDate || null;
const assignableUsers = Array.isArray(todosPageData.assignableUsers)
    ? todosPageData.assignableUsers
    : [];

// Function to apply project date restrictions to date inputs
function applyProjectDateRestrictions() {
    // Apply min/max to create todo modal date inputs
    const createStartDate = document.getElementById('start_date');
    const createDueDate = document.getElementById('due_date');
    
    if (createStartDate) {
        if (projectStartDate) createStartDate.min = projectStartDate;
        if (projectEndDate) createStartDate.max = projectEndDate;
    }
    
    if (createDueDate) {
        if (projectStartDate) createDueDate.min = projectStartDate;
        if (projectEndDate) createDueDate.max = projectEndDate;
    }
    
    // Apply min/max to edit todo modal date inputs
    const editStartDate = document.getElementById('edit_start_date');
    const editDueDate = document.getElementById('edit_due_date');
    const editCompletedAt = document.getElementById('edit_completed_at');
    
    if (editStartDate) {
        if (projectStartDate) editStartDate.min = projectStartDate;
        if (projectEndDate) editStartDate.max = projectEndDate;
    }
    
    if (editDueDate) {
        if (projectStartDate) editDueDate.min = projectStartDate;
        if (projectEndDate) editDueDate.max = projectEndDate;
    }
    
    if (editCompletedAt) {
        if (projectStartDate) editCompletedAt.min = projectStartDate;
        if (projectEndDate) editCompletedAt.max = projectEndDate;
    }
    
    // Apply min/max to subtask due date inputs
    const subtaskStartDate = document.getElementById('subtask_start_date');
    const subtaskDueDate = document.getElementById('subtask_due_date');
    const editSubtaskStartDate = document.getElementById('edit_subtask_start_date');
    const editSubtaskDueDate = document.getElementById('edit_subtask_due_date');

    if (subtaskStartDate) {
        if (projectStartDate) subtaskStartDate.min = projectStartDate;
        if (projectEndDate) subtaskStartDate.max = projectEndDate;
    }
    
    if (subtaskDueDate) {
        if (projectStartDate) subtaskDueDate.min = projectStartDate;
        if (projectEndDate) subtaskDueDate.max = projectEndDate;
    }

    if (editSubtaskStartDate) {
        if (projectStartDate) editSubtaskStartDate.min = projectStartDate;
        if (projectEndDate) editSubtaskStartDate.max = projectEndDate;
    }
    
    if (editSubtaskDueDate) {
        if (projectStartDate) editSubtaskDueDate.min = projectStartDate;
        if (projectEndDate) editSubtaskDueDate.max = projectEndDate;
    }
}

// Store the current project stats for dynamic updates
    let currentProjectStats = {
        overallCompletion: Number(todosPageData.currentProjectStats?.overallCompletion || 0),
        totalTodos: Number(todosPageData.currentProjectStats?.totalTodos || 0),
        completedTodos: Number(todosPageData.currentProjectStats?.completedTodos || 0),
        inProgressTodos: Number(todosPageData.currentProjectStats?.inProgressTodos || 0)
    };
    
    // Store the todos data for dynamic updates
    let currentTodosList = Array.isArray(todosPageData.todosList) ? todosPageData.todosList : [];
    currentTodosList = currentTodosList.map(todo => ({
        ...todo,
        completion_date: todo.completion_date || (todo.completion_date_raw ? formatSnapshotDisplayDate(todo.completion_date_raw) : (todo.completed_at || 'Not completed')),
        completion_date_raw: todo.completion_date_raw || todo.completed_at_raw || null,
    }));
    let selectedSnapshotIds = [];
    let currentSubtasks = [];
let currentViewSubtasks = [];
let currentEditingSubtaskId = null;
let currentViewTodoId = null;
let currentEditingTodoSchedule = {
    startDate: null,
    dueDate: null
};
    // Current todo in Edit modal for subtask table updates
    let currentEditingTodoId = null;

    const todoStatusLabels = {
        delay: 'Delay',
        pending: 'Pending',
        in_progress: 'In-progress',
        completed: 'Complete'
    };

    function parseSnapshotDate(dateValue) {
        if (!dateValue || dateValue === 'No due date' || dateValue === 'Not completed' || dateValue === null) {
            return null;
        }
        if (dateValue instanceof Date) {
            return Number.isNaN(dateValue.getTime()) ? null : dateValue;
        }
        if (typeof dateValue !== 'string') {
            return null;
        }

        let date = new Date(dateValue);
        if (Number.isNaN(date.getTime())) {
            const isoMatch = /^\d{4}-\d{2}-\d{2}$/.exec(dateValue);
            if (isoMatch) {
                date = new Date(`${dateValue}T00:00:00`);
            }
        }
        if (Number.isNaN(date.getTime())) {
            const altMatch = /^([A-Za-z]+ \d{1,2}, \d{4})$/.exec(dateValue);
            if (altMatch) {
                date = new Date(altMatch[1]);
            }
        }
        return Number.isNaN(date.getTime()) ? null : date;
    }

    function getWeekKeyFromDate(dateValue) {
        const date = parseSnapshotDate(dateValue);
        if (!date) return 'no-date';

        const day = date.getDay();
        const diffToMonday = day === 0 ? -6 : (1 - day);
        const monday = new Date(date);
        monday.setDate(date.getDate() + diffToMonday);

        const y = monday.getFullYear();
        const m = String(monday.getMonth() + 1).padStart(2, '0');
        const d = String(monday.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function formatSnapshotDisplayDate(value) {
        const date = parseSnapshotDate(value);
        if (!date) return 'Not completed';
        return date.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
    }

    function getTodoStatusBadgeClass(status) {
        if (status === 'completed') {
            return 'bg-label-success';
        }

        if (status === 'in_progress') {
            return 'bg-label-primary';
        }

        if (status === 'delay') {
            return 'bg-label-danger';
        }

        return 'bg-label-warning';
    }

    function buildTodoStatusDisplay(status) {
        const normalizedStatus = status || 'pending';
        return `
            <span class="badge ${getTodoStatusBadgeClass(normalizedStatus)}">
                ${todoStatusLabels[normalizedStatus] || 'Pending'}
            </span>
        `;
    }

    function getTodoStatusSelectClasses(status) {
        const baseClasses = ['form-select', 'form-select-sm', 'fw-semibold', 'todo-status-select'];

        if (status === 'completed') {
            baseClasses.push('border-success', 'text-success');
        } else if (status === 'in_progress') {
            baseClasses.push('border-primary', 'text-primary');
        } else if (status === 'delay') {
            baseClasses.push('border-danger', 'text-danger');
        } else {
            baseClasses.push('border-warning', 'text-warning');
        }

        return baseClasses.join(' ');
    }

    function updateTodoStatusSelectAppearance(selectElement) {
        if (!selectElement) {
            return;
        }

        selectElement.className = getTodoStatusSelectClasses(selectElement.value);
    }

    function handleTodoStatusChange(selectElement) {
        updateTodoStatusSelectAppearance(selectElement);
        selectElement.form.submit();
    }

    function getTodoStatusMetaFromCell(statusCell) {
        const select = statusCell ? statusCell.querySelector('select[name="status"]') : null;
        if (select) {
            return {
                value: select.value,
                text: select.options[select.selectedIndex]?.text?.trim() || todoStatusLabels[select.value] || 'Pending'
            };
        }

        const badge = statusCell ? statusCell.querySelector('.badge') : null;
        const text = badge ? badge.textContent.trim() : 'Pending';
        const value = Object.entries(todoStatusLabels).find(([, label]) => label.toLowerCase() === text.toLowerCase())?.[0] || 'pending';

        return { value, text };
    }

    function setInputDateRange(input, minDate, maxDate) {
        if (!input) {
            return;
        }

        input.min = minDate || '';
        input.max = maxDate || '';
    }

    function applySubtaskParentDateRestrictions() {
        const minDate = currentEditingTodoSchedule.startDate || projectStartDate || null;
        const maxDate = currentEditingTodoSchedule.dueDate || projectEndDate || null;

        setInputDateRange(document.getElementById('subtask_start_date'), minDate, maxDate);
        setInputDateRange(document.getElementById('subtask_due_date'), minDate, maxDate);
        setInputDateRange(document.getElementById('edit_subtask_start_date'), minDate, maxDate);
        setInputDateRange(document.getElementById('edit_subtask_due_date'), minDate, maxDate);
    }

    function syncSubtaskCompletionRateField(statusInputId, completionRateInputId) {
        const statusInput = document.getElementById(statusInputId);
        const completionRateInput = document.getElementById(completionRateInputId);

        if (!statusInput || !completionRateInput) {
            return;
        }

        if (statusInput.value === 'completed') {
            completionRateInput.value = '100';
            completionRateInput.disabled = true;
        } else if (statusInput.value === 'pending') {
            completionRateInput.value = '0';
            completionRateInput.disabled = true;
        } else {
            completionRateInput.disabled = false;
            if (completionRateInput.value === '' || Number.isNaN(Number(completionRateInput.value))) {
                completionRateInput.value = '0';
            }
        }
    }

    function handleCreateSubtaskStatusChange() {
        syncSubtaskCompletionRateField('subtask_status', 'subtask_completion_rate');
    }

    function handleEditSubtaskStatusChange() {
        syncSubtaskCompletionRateField('edit_subtask_status', 'edit_subtask_completion_rate');
    }

    function syncSubtaskChecklistWithTodoStatus(statusValue) {
        const checklistBoxes = document.querySelectorAll('#editTodoSubtasksTable .subtask-checkbox');
        const selectAllCheckbox = document.getElementById('selectAllSubtasks');

        if (!checklistBoxes.length) {
            return;
        }

        if (statusValue === 'completed') {
            if (Array.isArray(currentSubtasks) && currentSubtasks.length > 0) {
                currentSubtasks = currentSubtasks.map((subtask) => ({
                    ...subtask,
                    status: 'completed',
                    completion_rate: 100,
                }));
                renderSubtasksTable(currentSubtasks);
                updateSubtasksProgressDisplay();
            }

            checklistBoxes.forEach((checkbox) => {
                checkbox.checked = true;
            });

            if (selectAllCheckbox) {
                selectAllCheckbox.checked = true;
            }
        } else if (statusValue === 'pending') {
            if (Array.isArray(currentSubtasks) && currentSubtasks.length > 0) {
                currentSubtasks = currentSubtasks.map((subtask) => ({
                    ...subtask,
                    status: 'pending',
                    completion_rate: 0,
                }));
                renderSubtasksTable(currentSubtasks);
                updateSubtasksProgressDisplay();
            }

            checklistBoxes.forEach((checkbox) => {
                checkbox.checked = false;
            });

            if (selectAllCheckbox) {
                selectAllCheckbox.checked = false;
            }
        }
    }

    function handleEditTodoStatusChange() {
        const statusInput = document.getElementById('edit_status');
        const completionRateInput = document.getElementById('edit_completion_rate');
        const completedAtInput = document.getElementById('edit_completed_at');

        if (!statusInput || !completionRateInput) {
            return;
        }

        if (statusInput.value === 'completed') {
            completionRateInput.value = '100';
            completionRateInput.disabled = true;
            syncSubtaskChecklistWithTodoStatus('completed');
            
            // Auto-set completion date to today if not already set
            if (completedAtInput && !completedAtInput.value) {
                const today = new Date().toISOString().split('T')[0];
                completedAtInput.value = today;
            }
        } else if (statusInput.value === 'pending') {
            completionRateInput.value = '0';
            completionRateInput.disabled = true;
            syncSubtaskChecklistWithTodoStatus('pending');
            
            // Clear completion date when marking as pending
            if (completedAtInput) {
                completedAtInput.value = '';
            }
        } else {
            completionRateInput.disabled = false;
            if (completionRateInput.value === '') {
                completionRateInput.value = '0';
            }
            
            // Clear completion date for in-progress and other statuses
            if (completedAtInput) {
                completedAtInput.value = '';
            }
        }
    }

    function buildTodoStatusDropdown(todoId, status) {
        const normalizedStatus = status || 'pending';
        const optionsHtml = Object.entries(todoStatusLabels)
            .map(([value, label]) => `<option value="${value}" ${normalizedStatus === value ? 'selected' : ''}>${label}</option>`)
            .join('');

        return `
            <form action="/todos/${todoId}/toggle" method="POST" class="d-inline-block">
                <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').getAttribute('content')}">
                <input type="hidden" name="_method" value="PUT">
                <select name="status" class="${getTodoStatusSelectClasses(normalizedStatus)}" style="min-width: 135px;" onchange="handleTodoStatusChange(this)">
                    ${optionsHtml}
                </select>
            </form>
        `;
    }

    // Subtask helper functions
    function renderSubtasksTable(subtasks) {
        const tbody = document.querySelector('#editTodoSubtasksTable tbody');
        if (!tbody) return;

        currentSubtasks = Array.isArray(subtasks) ? subtasks : [];

        if (!subtasks || subtasks.length === 0) {
            tbody.innerHTML = '<tr><td colspan="9" class="text-center text-muted py-3">No subtasks added yet.</td></tr>';
            updateSubtasksWeightSummary([]);
            updateSubtasksProgress(0, 0);
            return;
        }

        tbody.innerHTML = subtasks.map(subtask => {
            const assigned = (subtask.assigned_users || subtask.assignedUsers || [])
                .map(user => user.name)
                .join(', ') || 'Unassigned';

            const isCompleted = subtask.status === 'completed';

            return `
                <tr>
                    <td>
                        <input type="checkbox" class="subtask-checkbox" data-subtask-id="${subtask.id}" 
                            ${isCompleted ? 'checked' : ''} 
                            onchange="handleSubtaskCheckChange(${subtask.id}, this.checked)" />
                    </td>
                    <td><span class="${isCompleted ? 'text-decoration-line-through text-muted' : ''}">${subtask.title || ''}</span></td>
                    <td>${(subtask.priority || '').replace(/\b\w/g, l => l.toUpperCase()) || 'Medium'}</td>
                    <td>${subtask.start_date ? new Date(subtask.start_date).toLocaleDateString() : 'No start date'}</td>
                    <td>${Number(subtask.completion_rate ?? (isCompleted ? 100 : 0)).toFixed(2)}%</td>
                    <td>${Number(subtask.task_weight ?? 5).toFixed(2)}%</td>
                    <td>${assigned}</td>
                    <td>${subtask.due_date ? new Date(subtask.due_date).toLocaleDateString() : 'No due date'}</td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                            <button type="button" class="btn btn-outline-warning btn-sm" onclick="openEditSubtaskModal(${subtask.id})" title="Edit Subtask">
                                <i class="bx bx-edit"></i>
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteSubtask(${subtask.id})" title="Delete Subtask">
                                <i class="bx bx-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');

        updateSubtasksWeightSummary(subtasks);
        updateSubtasksProgressDisplay();
    }

    function updateSubtasksWeightSummary(subtasks) {
        const totalBadge = document.getElementById('subtasksWeightTotalBadge');
        const createWeightInfo = document.getElementById('subtaskWeightInfo');
        const totalWeight = (Array.isArray(subtasks) ? subtasks : []).reduce((sum, subtask) => {
            return sum + Number(subtask.task_weight ?? 5);
        }, 0);

        const totalText = `Total Weight: ${totalWeight.toFixed(2)}%`;
        if (totalBadge) {
            totalBadge.textContent = totalText;
        }
        if (createWeightInfo) {
            createWeightInfo.textContent = `Current subtask total: ${totalWeight.toFixed(2)}%`;
        }

        validateSubtaskWeightInput();
    }

    function validateSubtaskWeightInput() {
        const weightInput = document.getElementById('subtask_task_weight');
        const errorElement = document.getElementById('subtaskWeightError');
        const infoElement = document.getElementById('subtaskWeightInfo');
        const submitButton = document.querySelector('#createSubtaskModal button[form="createSubtaskForm"]');

        if (!weightInput) {
            return true;
        }

        const currentTotal = currentSubtasks.reduce((sum, subtask) => sum + Number(subtask.task_weight ?? 5), 0);
        const requestedWeight = Number(weightInput.value || 0);
        const newTotal = currentTotal + requestedWeight;
        const remainingWeight = Math.max(0, 100 - currentTotal);

        if (infoElement) {
            infoElement.textContent = `Current subtask total: ${currentTotal.toFixed(2)}% | Remaining: ${remainingWeight.toFixed(2)}%`;
        }

        const exceedsLimit = newTotal > 100;
        if (errorElement) {
            if (exceedsLimit) {
                errorElement.textContent = `Total subtask weight would exceed 100%. Current total: ${currentTotal.toFixed(2)}%, Remaining: ${remainingWeight.toFixed(2)}%, Requested: ${requestedWeight.toFixed(2)}%`;
                errorElement.classList.remove('d-none');
            } else {
                errorElement.textContent = '';
                errorElement.classList.add('d-none');
            }
        }

        if (submitButton) {
            submitButton.disabled = exceedsLimit || remainingWeight <= 0;
        }

        return !exceedsLimit;
    }

    function renderViewSubtasksTable(subtasks) {
        const tbody = document.querySelector('#viewTodoSubtasksTable tbody');
        if (!tbody) return;

        currentViewSubtasks = Array.isArray(subtasks) ? subtasks : [];

        if (!currentViewSubtasks.length) {
            tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-3">No subtasks found for this todo.</td></tr>';
            updateViewSubtasksWeightSummary([]);
            updateViewSubtasksProgress(0, 0, 0, 'view');
            return;
        }

        tbody.innerHTML = currentViewSubtasks.map(subtask => {
            const assigned = (subtask.assigned_users || subtask.assignedUsers || [])
                .map(user => user.name)
                .join(', ') || 'Unassigned';

            const isCompleted = subtask.status === 'completed';
            const priorityText = (subtask.priority || '').replace(/\b\w/g, l => l.toUpperCase()) || 'Medium';

            return `
                <tr>
                    <td>
                        <input type="checkbox" class="subtask-checkbox" data-subtask-id="${subtask.id}"
                            ${isCompleted ? 'checked' : ''}
                            onchange="handleSubtaskCheckChange(${subtask.id}, this.checked)" />
                    </td>
                    <td><span class="${isCompleted ? 'text-decoration-line-through text-muted' : ''}">${subtask.title || ''}</span></td>
                    <td>${priorityText}</td>
                    <td>${subtask.start_date ? new Date(subtask.start_date).toLocaleDateString() : 'No start date'}</td>
                    <td>${Number(subtask.completion_rate ?? (isCompleted ? 100 : 0)).toFixed(2)}%</td>
                    <td>${Number(subtask.task_weight ?? 5).toFixed(2)}%</td>
                    <td>${assigned}</td>
                    <td>${subtask.due_date ? new Date(subtask.due_date).toLocaleDateString() : 'No due date'}</td>
                </tr>
            `;
        }).join('');

        updateViewSubtasksWeightSummary(currentViewSubtasks);
        updateViewSubtasksProgressDisplay();
    }

    function updateViewSubtasksWeightSummary(subtasks) {
        const totalBadge = document.getElementById('viewSubtasksWeightTotalBadge');
        const totalWeight = (Array.isArray(subtasks) ? subtasks : []).reduce((sum, subtask) => {
            return sum + Number(subtask.task_weight ?? 5);
        }, 0);

        if (totalBadge) {
            totalBadge.textContent = `Total Weight: ${totalWeight.toFixed(2)}%`;
        }
    }

    function updateViewSubtasksProgressDisplay() {
        const checkboxes = document.querySelectorAll('#viewTodoSubtasksTable .subtask-checkbox');
        const checkedCount = document.querySelectorAll('#viewTodoSubtasksTable .subtask-checkbox:checked').length;
        const totalCount = checkboxes.length;
        updateViewSubtasksProgress(checkedCount, totalCount, 'view');
    }

    function updateViewSubtasksProgress(checkedCount, totalCount, section = 'edit') {
        const badge = document.getElementById(section === 'view' ? 'viewSubtasksProgressBadge' : 'subtasksProgressBadge');
        const progressBar = document.getElementById(section === 'view' ? 'viewSubtasksProgressBar' : 'subtasksProgressBar');
        const progressText = document.getElementById(section === 'view' ? 'viewSubtasksProgressText' : 'subtasksProgressText');

        if (totalCount === 0) {
            if (badge) badge.textContent = '0%';
            if (progressBar) {
                progressBar.style.width = '0%';
                progressBar.getAttribute('aria-valuenow') !== null && progressBar.setAttribute('aria-valuenow', '0');
            }
            if (progressText) progressText.textContent = '0 / 0 completed';
            return;
        }

        const percentage = (checkedCount / totalCount) * 100;

        if (badge) badge.textContent = percentage.toFixed(0) + '%';
        if (progressBar) {
            progressBar.style.width = percentage + '%';
            progressBar.getAttribute('aria-valuenow') !== null && progressBar.setAttribute('aria-valuenow', percentage.toFixed(0));
        }
        if (progressText) progressText.textContent = `${checkedCount} / ${totalCount} completed`;
    }

    function loadViewSubtasksForTodo(todoId) {
        if (!todoId) {
            renderViewSubtasksTable([]);
            return;
        }

        fetch(`/todos/${todoId}/subtasks`, {
            headers: {
                'Accept': 'application/json'
            }
        })
            .then(res => res.json())
            .then(data => {
                if (data.success && Array.isArray(data.subtasks)) {
                    renderViewSubtasksTable(data.subtasks);
                } else {
                    console.error('Failed to load subtasks for view modal:', data);
                    renderViewSubtasksTable([]);
                }
            })
            .catch(err => {
                console.error('Error loading subtasks for view modal:', err);
                renderViewSubtasksTable([]);
            });
    }

    function validateEditSubtaskWeightInput() {
        const weightInput = document.getElementById('edit_subtask_task_weight');
        const errorElement = document.getElementById('editSubtaskWeightError');
        const infoElement = document.getElementById('editSubtaskWeightInfo');
        const submitButton = document.querySelector('#editSubtaskModal button[form="editSubtaskForm"]');

        if (!weightInput) {
            return true;
        }

        const currentTotal = currentSubtasks.reduce((sum, subtask) => {
            if (Number(subtask.id) === Number(currentEditingSubtaskId)) {
                return sum;
            }
            return sum + Number(subtask.task_weight ?? 5);
        }, 0);

        const requestedWeight = Number(weightInput.value || 0);
        const newTotal = currentTotal + requestedWeight;
        const remainingWeight = Math.max(0, 100 - currentTotal);

        if (infoElement) {
            infoElement.textContent = `Current subtask total excluding this subtask: ${currentTotal.toFixed(2)}% | Remaining: ${remainingWeight.toFixed(2)}%`;
        }

        const exceedsLimit = newTotal > 100;
        if (errorElement) {
            if (exceedsLimit) {
                errorElement.textContent = `Total subtask weight would exceed 100%. Current total: ${currentTotal.toFixed(2)}%, Remaining: ${remainingWeight.toFixed(2)}%, Requested: ${requestedWeight.toFixed(2)}%`;
                errorElement.classList.remove('d-none');
            } else {
                errorElement.textContent = '';
                errorElement.classList.add('d-none');
            }
        }

        if (submitButton) {
            submitButton.disabled = exceedsLimit;
        }

        return !exceedsLimit;
    }

    function updateSubtasksProgressDisplay() {
        const subtasks = Array.isArray(currentSubtasks) ? currentSubtasks : [];
        const totalCount = subtasks.length;

        if (totalCount === 0) {
            updateSubtasksProgress(0, 0, 0);
            const emptyCompletionRate = document.getElementById('edit_completion_rate');
            if (emptyCompletionRate) {
                emptyCompletionRate.value = '0.00';
            }
            return;
        }

        const completedCount = subtasks.filter(subtask => {
            const completion = Number(subtask.completion_rate ?? (subtask.status === 'completed' ? 100 : 0));
            return completion >= 100 || subtask.status === 'completed';
        }).length;

        const weighted = subtasks.reduce((acc, subtask) => {
            const weight = Number(subtask.task_weight ?? 0);
            const completion = Number(subtask.completion_rate ?? (subtask.status === 'completed' ? 100 : 0));

            return {
                weightedCompletionSum: acc.weightedCompletionSum + (weight > 0 ? completion * weight : 0),
                totalWeight: acc.totalWeight + (weight > 0 ? weight : 0),
                completionSum: acc.completionSum + completion,
            };
        }, { weightedCompletionSum: 0, totalWeight: 0, completionSum: 0 });

        const progressPercentage = weighted.totalWeight > 0
            ? (weighted.weightedCompletionSum / weighted.totalWeight)
            : (weighted.completionSum / totalCount);

        updateSubtasksProgress(progressPercentage, completedCount, totalCount);

        const editCompletionRate = document.getElementById('edit_completion_rate');
        if (editCompletionRate) {
            editCompletionRate.value = Number(progressPercentage).toFixed(2);
        }
    }

    function updateSubtasksProgress(completionPercentage, completedCount, totalCount) {
        const badge = document.getElementById('subtasksProgressBadge');
        const progressBar = document.getElementById('subtasksProgressBar');
        const progressText = document.getElementById('subtasksProgressText');

        if (totalCount === 0) {
            if (badge) badge.textContent = '0%';
            if (progressBar) progressBar.style.width = '0%';
            if (progressText) progressText.textContent = '0 / 0 completed';
            return;
        }

        const safePercentage = Math.max(0, Math.min(100, completionPercentage));

        if (badge) badge.textContent = safePercentage.toFixed(0) + '%';
        if (progressBar) {
            progressBar.style.width = safePercentage + '%';
            progressBar.getAttribute('aria-valuenow') !== null && progressBar.setAttribute('aria-valuenow', safePercentage.toFixed(0));
        }
        if (progressText) progressText.textContent = `${completedCount} / ${totalCount} completed`;
    }

    function handleSubtaskCheckChange(subtaskId, isChecked) {
        const newStatus = isChecked ? 'completed' : 'pending';

        // Get the checkbox row to extract existing data
        const checkbox = document.querySelector(`[data-subtask-id="${subtaskId}"]`);
        const row = checkbox ? checkbox.closest('tr') : null;

        if (!row) {
            alert('Error: Could not find subtask row');
            return;
        }

        // Extract existing data from the row
        const titleCell = row.querySelector('td:nth-child(2)');
        const priorityCell = row.querySelector('td:nth-child(3)');
        const title = titleCell ? titleCell.textContent.trim() : '';
        const priority = priorityCell ? priorityCell.textContent.trim().toLowerCase() : 'medium';

        if (!title) {
            alert('Error: Could not retrieve subtask title');
            return;
        }

        // Send update with title, priority, and status
        fetch(`/subtasks/${subtaskId}`, {
            method: 'PUT',
            body: JSON.stringify({
                title: title,
                priority: priority,
                status: newStatus,
                completion_rate: isChecked ? 100 : 0
            }),
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Update local subtask cache first so status decisions use latest values.
                    if (Array.isArray(currentSubtasks) && currentSubtasks.length > 0) {
                        currentSubtasks = currentSubtasks.map((subtask) => {
                            if (Number(subtask.id) !== Number(subtaskId)) {
                                return subtask;
                            }

                            return {
                                ...subtask,
                                status: newStatus,
                                completion_rate: isChecked ? 100 : 0,
                            };
                        });
                    }

                    // Keep the parent todo edit status aligned with checklist interactions.
                    const editStatusInput = document.getElementById('edit_status');
                    const editTodoModal = document.getElementById('editTodoModal');
                    const isEditModalOpen = editTodoModal && editTodoModal.classList.contains('show');
                    if (editStatusInput && isEditModalOpen) {
                        const allSubtasksCompleted = Array.isArray(currentSubtasks)
                            && currentSubtasks.length > 0
                            && currentSubtasks.every((subtask) => {
                                const completion = Number(subtask.completion_rate ?? (subtask.status === 'completed' ? 100 : 0));
                                return completion >= 100 || subtask.status === 'completed';
                            });

                        editStatusInput.value = allSubtasksCompleted ? 'completed' : 'in_progress';
                        handleEditTodoStatusChange();
                    }

                    // Update the progress display
                    updateSubtasksProgressDisplay();
                    
                    // Reload subtasks to ensure state is persisted
                    if (currentEditingTodoId) {
                        loadSubtasksForTodo(currentEditingTodoId);
                    }
                    if (currentViewTodoId) {
                        loadViewSubtasksForTodo(currentViewTodoId);
                    }

                    // Sync todo row and project stats with new computed completion percentage
                    const refreshTodoId = currentViewTodoId || currentEditingTodoId;
                    if (refreshTodoId) {
                        refreshTodoRow(refreshTodoId);
                    }
                    refreshProjectStats();
                } else {
                    alert('Error updating subtask: ' + (data.message || 'Unknown error'));
                    // Revert the checkbox
                    if (checkbox) checkbox.checked = !isChecked;
                }
            })
            .catch(error => {
                console.error('Error updating subtask:', error);
                alert('Error updating subtask. Please try again.');
                // Revert the checkbox
                if (checkbox) checkbox.checked = !isChecked;
            });
    }

    function toggleAllSubtasks() {
        const selectAllCheckbox = document.getElementById('selectAllSubtasks');
        const subtaskCheckboxes = document.querySelectorAll('.subtask-checkbox');

        subtaskCheckboxes.forEach(checkbox => {
            if (checkbox.checked !== selectAllCheckbox.checked) {
                checkbox.checked = selectAllCheckbox.checked;
                handleSubtaskCheckChange(checkbox.dataset.subtaskId, selectAllCheckbox.checked);
            }
        });
    }

    function loadSubtasksForTodo(todoId) {
        if (!todoId) {
            renderSubtasksTable([]);
            return;
        }

        fetch(`/todos/${todoId}/subtasks`, {
            headers: {
                'Accept': 'application/json'
            }
        })
            .then(res => res.json())
            .then(data => {
                if (data.success && Array.isArray(data.subtasks)) {
                    renderSubtasksTable(data.subtasks);
                    updateSubtasksProgressDisplay();
                } else {
                    console.error('Failed to load subtasks:', data);
                    renderSubtasksTable([]);
                }
            })
            .catch(err => {
                console.error('Error loading subtasks:', err);
                renderSubtasksTable([]);
            });
    }

    function openEditSubtaskModal(subtaskId) {
        const subtask = currentSubtasks.find(item => Number(item.id) === Number(subtaskId));
        if (!subtask) {
            alert('Subtask details could not be loaded. Please try again.');
            return;
        }

        currentEditingSubtaskId = subtask.id;

        const assignedIds = (subtask.assigned_users || subtask.assignedUsers || []).map(user => Number(user.id));

        const titleInput = document.getElementById('edit_subtask_title');
        const descriptionInput = document.getElementById('edit_subtask_description');
        const priorityInput = document.getElementById('edit_subtask_priority');
        const statusInput = document.getElementById('edit_subtask_status');
        const startDateInput = document.getElementById('edit_subtask_start_date');
        const dueDateInput = document.getElementById('edit_subtask_due_date');
        const completionRateInput = document.getElementById('edit_subtask_completion_rate');
        const taskWeightInput = document.getElementById('edit_subtask_task_weight');
        const assignedInput = document.getElementById('edit_subtask_assigned_to');
        const idInput = document.getElementById('edit_subtask_id');

        if (idInput) idInput.value = subtask.id;
        if (titleInput) titleInput.value = subtask.title || '';
        if (descriptionInput) descriptionInput.value = subtask.description || '';
        if (priorityInput) priorityInput.value = subtask.priority || 'medium';
        if (statusInput) statusInput.value = subtask.status || 'pending';
        if (startDateInput) startDateInput.value = subtask.start_date ? String(subtask.start_date).split('T')[0] : '';
        if (dueDateInput) dueDateInput.value = subtask.due_date ? String(subtask.due_date).split('T')[0] : '';
        if (completionRateInput) completionRateInput.value = Number(subtask.completion_rate ?? (subtask.status === 'completed' ? 100 : 0)).toFixed(2);
        if (taskWeightInput) taskWeightInput.value = Number(subtask.task_weight ?? 5).toFixed(2);

        if (assignedInput) {
            const todoId = subtask.todo_id || currentEditingTodoId;
            populateSubtaskAssignedToOptions(assignedInput, todoId, assignedIds);
        }

        applySubtaskParentDateRestrictions();
        handleEditSubtaskStatusChange();
        validateEditSubtaskWeightInput();
        openModal('editSubtaskModal');
    }

    function handleEditSubtaskSubmit(event) {
        event.preventDefault();

        if (!validateEditSubtaskWeightInput()) {
            alert('Total subtask weight cannot exceed 100%.');
            return;
        }

        const subtaskId = document.getElementById('edit_subtask_id')?.value;
        if (!subtaskId) {
            alert('Subtask ID is missing.');
            return;
        }

        const submitBtn = document.querySelector('#editSubtaskModal button[form="editSubtaskForm"]');
        const originalText = submitBtn ? submitBtn.innerHTML : 'Update Subtask';

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Updating...';
        }

        const payload = {
            title: document.getElementById('edit_subtask_title')?.value?.trim() || '',
            description: document.getElementById('edit_subtask_description')?.value || '',
            priority: document.getElementById('edit_subtask_priority')?.value || 'medium',
            status: document.getElementById('edit_subtask_status')?.value || 'pending',
            start_date: document.getElementById('edit_subtask_start_date')?.value || null,
            due_date: document.getElementById('edit_subtask_due_date')?.value || null,
            completion_rate: Number(document.getElementById('edit_subtask_completion_rate')?.value || 0),
            task_weight: Number(document.getElementById('edit_subtask_task_weight')?.value || 0),
            assigned_to: Array.from(document.getElementById('edit_subtask_assigned_to')?.selectedOptions || []).map(option => Number(option.value))
        };

        fetch(`/subtasks/${subtaskId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        })
            .then(async response => {
                const data = await response.json();
                return { ok: response.ok, data };
            })
            .then(({ ok, data }) => {
                if (!ok || !data.success) {
                    const validationMessage = data.errors?.task_weight?.[0] || data.errors?.start_date?.[0] || data.errors?.due_date?.[0] || data.errors?.completion_rate?.[0];
                    throw new Error(validationMessage || data.message || 'Failed to update subtask.');
                }

                closeModal('editSubtaskModal');
                showSuccessMessage(data.message || 'Subtask updated successfully!');

                if (currentEditingTodoId) {
                    loadSubtasksForTodo(currentEditingTodoId);
                    refreshTodoRow(currentEditingTodoId);
                }
                refreshProjectStats();
            })
            .catch(error => {
                console.error('Error updating subtask:', error);
                alert(error.message || 'Error updating subtask.');
            })
            .finally(() => {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            });
    }

    function deleteSubtask(subtaskId) {
        if (!window.confirm('Are you sure you want to delete this subtask?')) {
            return;
        }

        fetch(`/subtasks/${subtaskId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                'Accept': 'application/json'
            }
        })
            .then(async response => {
                const data = await response.json();
                return { ok: response.ok, data };
            })
            .then(({ ok, data }) => {
                if (!ok || !data.success) {
                    throw new Error(data.message || 'Failed to delete subtask.');
                }

                showSuccessMessage(data.message || 'Subtask deleted successfully!');
                if (currentEditingTodoId) {
                    loadSubtasksForTodo(currentEditingTodoId);
                    refreshTodoRow(currentEditingTodoId);
                }
                refreshProjectStats();
            })
            .catch(error => {
                console.error('Error deleting subtask:', error);
                alert(error.message || 'Error deleting subtask.');
            });
    }

    function refreshTodoRow(todoId) {
        if (!todoId) return Promise.resolve();

        return fetch(`/todos/${todoId}`, {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
            .then(response => response.json())
            .then(data => {
                const todo = data.todo || (data.id ? data : null);
                if (!todo) {
                    return;
                }
                const todoRow = document.querySelector(`#todosTable tbody tr[data-todo-id="${todoId}"]`);
                if (!todoRow) return;

                const statusCell = todoRow.cells[0];
                if (statusCell) {
                    statusCell.innerHTML = buildTodoStatusDisplay(todo.status);
                }

                const progressCell = todoRow.cells[6];
                if (progressCell) {
                    const completionRate = Number(todo.completion_rate || 0).toFixed(2);
                    const progressText = progressCell.querySelector('span.fw-medium');

                    if (progressText) {
                        progressText.textContent = `${completionRate}%`;
                        progressText.className = `fw-medium ${todo.status === 'completed' ? 'text-success' : 'text-muted'}`;
                    } else {
                        progressCell.innerHTML = `<span class="fw-medium ${todo.status === 'completed' ? 'text-success' : 'text-muted'}">${completionRate}%</span>`;
                    }
                }

                const weightCell = todoRow.cells[7];
                if (weightCell) {
                    const taskWeight = Number(todo.task_weight || 10).toFixed(2);
                    const weightText = weightCell.querySelector('span.fw-medium');

                    if (weightText) {
                        weightText.textContent = taskWeight;
                    } else {
                        weightCell.innerHTML = `<span class="fw-medium text-muted">${taskWeight}</span>`;
                    }
                }

                const subtaskCell = todoRow.cells[8];
                if (subtaskCell) {
                    const totalSubtasks = Array.isArray(todo.subtasks) ? todo.subtasks.length : 0;
                    subtaskCell.innerHTML = `<span class="badge bg-secondary">${totalSubtasks}</span>`;
                }
            })
            .catch(err => {
                console.error('Error refreshing todo row:', err);
            });
    }

    // Snapshot Functions
    function openSnapshotModal() {
        // Update stats before opening modal
        updateCurrentStats();
        
        // Reset form
        const form = document.getElementById('snapshotForm');
        if (form) {
            form.reset();
        }
        
        syncEditingTodoCompletionDateToCurrentList();
        
        // Set current date and time
        const now = new Date();
        // Format: YYYY-MM-DDTHH:MM (required for datetime-local input)
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const dateTimeString = `${year}-${month}-${day}T${hours}:${minutes}`;
        
        const weekEndingInput = document.getElementById('snapshot_week_ending');
        if (weekEndingInput) {
            weekEndingInput.value = dateTimeString;
        }
        
        // Update modal with current stats and todos
        updateSnapshotModalStats();
        updateSnapshotTodosTable();
        
        // Open modal
        const modal = new bootstrap.Modal(document.getElementById('snapshotModal'));
        modal.show();
    }
    
    function updateCurrentStats() {
        // Get the overall completion from the page
        const overallElement = document.getElementById('overallCompletionRate');
        if (overallElement) {
            const overallText = overallElement.textContent;
            currentProjectStats.overallCompletion = parseFloat(overallText) || 0;
        }
        
        // Count todos from the table
        const todoRows = document.querySelectorAll('#todosTable tbody tr');
        currentProjectStats.totalTodos = todoRows.length;
        
        let completed = 0;
        let inProgress = 0;
        
        todoRows.forEach(row => {
            const statusCell = row.cells[0];
            if (statusCell) {
                const statusMeta = getTodoStatusMetaFromCell(statusCell);
                if (statusMeta.value === 'completed') {
                    completed++;
                } else if (statusMeta.value === 'in_progress') {
                    inProgress++;
                }
            }
        });
        
        currentProjectStats.completedTodos = completed;
        currentProjectStats.inProgressTodos = inProgress;
        
        // Update todos list data
        updateCurrentTodosList();
    }
    
    function updateCurrentTodosList() {
        // First, try to get data from the page JSON data (which includes start_date)
        if (currentTodosList && currentTodosList.length > 0 && currentTodosList[0].start_date !== undefined) {
            // Data already has start_date from initialization, just update dynamic fields from DOM
            currentTodosList.forEach(todo => {
                const row = document.querySelector(`#todosTable tbody tr[data-todo-id="${todo.id}"]`);
                if (!row) return;
                
                const statusCell = row.cells[0];
                const progressCell = row.cells[6];
                const completionDateCell = row.cells[9];
                
                // Update status from DOM
                const statusMeta = getTodoStatusMetaFromCell(statusCell);
                todo.status = statusMeta.value;
                todo.status_text = statusMeta.text;
                
                // Update completion rate from DOM
                let completionRate = todo.completion_rate || 0;
                if (progressCell) {
                    const rateSpan = progressCell.querySelector('span.fw-medium');
                    if (rateSpan) {
                        completionRate = parseFloat(rateSpan.textContent) || 0;
                    } else {
                        const rateInput = progressCell.querySelector('input');
                        if (rateInput) {
                            completionRate = parseFloat(rateInput.value) || 0;
                        }
                    }
                }
                todo.completion_rate = completionRate;
                todo.weighted_completion = (completionRate * (todo.task_weight || 10) / 100);
                
                // Update completion date from DOM if a dedicated completion-date input exists
                if (completionDateCell) {
                    const completionInput = completionDateCell.querySelector('input[type="date"]');
                    if (completionInput) {
                        if (completionInput.value) {
                            todo.completion_date_raw = completionInput.value;
                            const d = new Date(completionInput.value + 'T00:00:00');
                            todo.completion_date = d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
                        } else {
                            todo.completion_date_raw = null;
                            todo.completion_date = 'Not completed';
                        }
                    }
                }
            });
        } else {
            // Fallback: build from DOM (original behavior)
            const todoRows = document.querySelectorAll('#todosTable tbody tr');
            const updatedTodos = [];
            
            todoRows.forEach(row => {
                const todoId = row.getAttribute('data-todo-id');
                const titleCell = row.cells[1];
                const statusCell = row.cells[0];
                const priorityCell = row.cells[2];
                const progressCell = row.cells[6];
                const weightCell = row.cells[7];
                const assignedCell = row.cells[4];
                const dueDateCell = row.cells[5];
                const completionDateCell = row.cells[9];
                
                // Get values from cells
                const title = titleCell ? titleCell.querySelector('.fw-medium')?.textContent || '' : '';
                const statusMeta = getTodoStatusMetaFromCell(statusCell);
                const status = statusMeta.value;
                const statusText = statusMeta.text;
                const prioritySpan = priorityCell ? priorityCell.querySelector('span') : null;
                const priority = prioritySpan ? prioritySpan.textContent.trim().toLowerCase() : '';
                
                // Get completion rate
                let completionRate = 0;
                if (progressCell) {
                    const rateSpan = progressCell.querySelector('span.fw-medium');
                    if (rateSpan) {
                        completionRate = parseFloat(rateSpan.textContent) || 0;
                    } else {
                        const rateInput = progressCell.querySelector('input');
                        if (rateInput) {
                            completionRate = parseFloat(rateInput.value) || 0;
                        }
                    }
                }
                
                let weight = 10;
                if (weightCell) {
                    const weightSpan = weightCell.querySelector('span.fw-medium');
                    if (weightSpan) {
                        weight = parseFloat(weightSpan.textContent) || 10;
                    }
                }
                
                // Get assigned users
                let assignedTo = '';
                if (assignedCell) {
                    const badges = assignedCell.querySelectorAll('.badge');
                    assignedTo = Array.from(badges).map(badge => badge.textContent.trim().replace('bx bx-user me-1', '').trim()).join(', ');
                }
                
                // Get due date
                let dueDate = 'No due date';
                if (dueDateCell) {
                    const dueSpan = dueDateCell.querySelector('span.small');
                    if (dueSpan) {
                        dueDate = dueSpan.textContent.trim();
                    }
                }
                
                // Get completion date
                let completionDate = 'Not completed';
                let completionDateRaw = null;
                if (completionDateCell) {
                    const completionInput = completionDateCell.querySelector('input[type="date"]');
                    if (completionInput && completionInput.value) {
                        // Store raw date value for week grouping
                        completionDateRaw = completionInput.value;
                        // Format YYYY-MM-DD to a readable date for display
                        const d = new Date(completionInput.value + 'T00:00:00');
                        completionDate = d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
                    }
                }
                
                updatedTodos.push({
                    id: todoId,
                    title: title,
                    status: status,
                    status_text: statusText,
                    priority: priority,
                    completion_rate: completionRate,
                    task_weight: weight,
                    weighted_completion: (completionRate * weight / 100),
                    assigned_to: assignedTo || 'Not assigned',
                    due_date: dueDate,
                    start_date: null, // Not available from DOM
                    completion_date: completionDate,
                    completion_date_raw: completionDateRaw
                });
            });
            
            currentTodosList = updatedTodos;
        }
    }
    
    function updateSnapshotModalStats() {
        const overallElement = document.getElementById('snapshotOverallCompletion');
        const totalTodosElement = document.getElementById('snapshotTotalTodos');
        const completedTodosElement = document.getElementById('snapshotCompletedTodos');
        const inProgressTodosElement = document.getElementById('snapshotInProgressTodos');
        
        if (overallElement) {
            overallElement.textContent = currentProjectStats.overallCompletion.toFixed(2) + '%';
        }
        if (totalTodosElement) {
            totalTodosElement.textContent = currentProjectStats.totalTodos;
        }
        if (completedTodosElement) {
            completedTodosElement.textContent = currentProjectStats.completedTodos;
        }
        if (inProgressTodosElement) {
            inProgressTodosElement.textContent = currentProjectStats.inProgressTodos;
        }
    }
    
    function updateSnapshotTodosTable() {
        const container = document.getElementById('snapshotTodosTableBody');
        if (!container) return;

        if (currentTodosList.length === 0) {
            container.innerHTML = '<div class="text-center py-4">No todos found for this project.</div>';
            return;
        }


        function getWeekKeysBetween(startKey, endKey) {
            const keys = [];
            let current = new Date(startKey);
            let end = new Date(endKey);
            if (Number.isNaN(current.getTime()) || Number.isNaN(end.getTime())) return keys;

            while (current < end) {
                const y = current.getFullYear();
                const m = String(current.getMonth() + 1).padStart(2, '0');
                const d = String(current.getDate()).padStart(2, '0');
                keys.push(`${y}-${m}-${d}`);
                current.setDate(current.getDate() + 7);
            }

            return keys;
        }

        const grouped = {};
        
        currentTodosList.forEach(todo => {
            // Use start_date for grouping (the week the todo is planned to start)
            // If no start_date, fall back to due_date
            const startWeekKey = getWeekKeyFromDate(todo.start_date || todo.created_at || todo.due_date);
            
            // Get the completion week (when the todo was actually completed)
            // Use completion_date_raw if available (from the input field), otherwise use completion_date or completed_at
            const completionWeekKey = todo.status === 'completed'
                ? getWeekKeyFromDate(todo.completion_date_raw || todo.completed_at_raw || todo.completion_date || todo.completed_at)
                : 'no-date';
            
            if (todo.status === 'completed' && completionWeekKey !== 'no-date') {
                // For completed todos:
                // 1. Always show in the completion week as "completed"
                if (!grouped[completionWeekKey]) grouped[completionWeekKey] = [];
                grouped[completionWeekKey].push({
                    ...todo,
                    status: 'completed',
                    status_text: 'Complete',
                    completion_rate: 100,
                    weighted_completion: todo.task_weight || 10
                });
                
                // 2. If completed in a different week than start date, show "in_progress" rows for every week prior to completion
                if (startWeekKey !== 'no-date' && startWeekKey !== completionWeekKey) {
                    const intermediateWeekKeys = getWeekKeysBetween(startWeekKey, completionWeekKey);
                    intermediateWeekKeys.forEach(weekKey => {
                        if (!grouped[weekKey]) grouped[weekKey] = [];
                        grouped[weekKey].push({
                            ...todo,
                            status: 'in_progress',
                            status_text: 'In-progress',
                            completion_date: 'Not completed',
                            weighted_completion: (todo.completion_rate || 0) * (todo.task_weight || 10) / 100
                        });
                    });
                }
            } else if (todo.status === 'in_progress' || todo.status === 'pending') {
                // For in-progress and pending todos, show in their start date week
                if (startWeekKey !== 'no-date') {
                    if (!grouped[startWeekKey]) grouped[startWeekKey] = [];
                    grouped[startWeekKey].push(todo);
                } else {
                    // Fallback to no-date group
                    if (!grouped['no-date']) grouped['no-date'] = [];
                    grouped['no-date'].push(todo);
                }
            } else {
                // For todos with other statuses (like delay)
                if (!grouped['no-date']) grouped['no-date'] = [];
                grouped['no-date'].push(todo);
            }
        });

        const datedKeys = Object.keys(grouped).filter(k => k !== 'no-date').sort((a, b) => a.localeCompare(b));
        const sortedKeys = grouped['no-date'] ? [...datedKeys, 'no-date'] : datedKeys;

        const sectionsHtml = sortedKeys.map((weekKey, index) => {
            const weekLabel = `Week ${index + 1}`;
            const collapseId = `snapshotWeekSection${index + 1}`;
            const rowsHtml = grouped[weekKey].map(todo => `
                <tr data-todo-id="${todo.id}">
                    <td data-label="Title" class="fw-medium">${escapeHtml(todo.title)}</td>
                    <td data-label="Status">
                        <span class="badge ${getTodoStatusBadgeClass(todo.status)}">
                            ${escapeHtml(todo.status_text || todoStatusLabels[todo.status] || 'Unknown')}
                        </span>
                    </td>
                    <td data-label="Priority">
                        <span class="badge ${todo.priority === 'high' ? 'bg-label-danger' : (todo.priority === 'medium' ? 'bg-label-warning' : 'bg-label-success')}">
                            ${todo.priority.charAt(0).toUpperCase() + todo.priority.slice(1)}
                        </span>
                    </td>
                    <td data-label="Completion Rate" class="text-center">${Number(todo.completion_rate || 0).toFixed(2)}%</td>
                    <td data-label="Task Weight" class="text-center">${Number(todo.task_weight || 0).toFixed(2)}%</td>
                    <td data-label="Weighted Completion" class="text-center fw-bold">${Number(todo.weighted_completion || 0).toFixed(2)}%</td>
                    <td data-label="Assigned To">${escapeHtml(todo.assigned_to || 'Not assigned')}</td>
                    <td data-label="Due Date">${escapeHtml(todo.due_date || 'No due date')}</td>
                    <td data-label="Completion Date">${escapeHtml(todo.completion_date || formatSnapshotDisplayDate(todo.completion_date_raw || todo.completed_at_raw || todo.completed_at))}</td>
                </tr>
            `).join('');

            const noDateNote = weekKey === 'no-date' ? '<small class="ms-2 text-muted">(No completion date)</small>' : '';

            return `
                <div class="snapshot-week-section mb-2 border rounded overflow-hidden" data-week-key="${weekKey}">
                    <div class="d-flex align-items-center justify-content-between px-3 py-2" style="background-color: #c7c7c9; color: #111;">
                        <button type="button"
                                class="btn btn-link text-start text-decoration-none d-flex align-items-center p-0 snapshot-week-toggle"
                                data-bs-toggle="collapse"
                                data-bs-target="#${collapseId}"
                                aria-expanded="true"
                                aria-controls="${collapseId}"
                                style="color: #111;">
                            <span class="fw-bold">${weekLabel}${noDateNote}</span>
                            <i class="bx bx-chevron-down fs-5 ms-2"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-info" onclick="takeWeekSnapshot('${weekKey}', '${weekLabel}', this)">
                            <i class="bx bx-camera me-1"></i>Take Snapshot
                        </button>
                    </div>
                    <div class="collapse show" id="${collapseId}">
                        <div class="table-responsive mb-0">
                            <table class="table table-sm mb-0 snapshot-table" style="background-color: #d7d7d9;">
                                <thead>
                                    <tr>
                                        <th style="min-width: 200px;">Title</th>
                                        <th style="width: 100px;">Status</th>
                                        <th style="width: 80px;">Priority</th>
                                        <th style="width: 100px;">Completion Rate</th>
                                        <th style="width: 90px;">Task Weight</th>
                                        <th style="width: 120px;">Weighted Completion</th>
                                        <th style="min-width: 150px;">Assigned To</th>
                                        <th style="width: 100px;">Due Date</th>
                                        <th style="width: 120px;">Completion Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${rowsHtml}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        container.innerHTML = sectionsHtml;
    }

    function takeWeekSnapshot(weekKey, weekLabel, buttonEl) {
        const form = document.getElementById('snapshotForm');
        if (!form) {
            alert('Snapshot form not found. Please refresh and try again.');
            return;
        }

        // Filter todos that belong to this week based on start_date (same as display grouping)
        const weekTodos = currentTodosList.filter(todo => {
            // Use start_date for grouping (the week the todo is planned to start)
            // If no start_date, fall back to due_date
            const startWeekKey = getWeekKeyFromDate(todo.start_date || todo.created_at || todo.due_date);
            
            // Check if this todo belongs to the current week
            if (startWeekKey === weekKey) return true;
            
            // For completed todos: also include if completion week matches
            if (todo.status === 'completed') {
                const completionWeekKey = getWeekKeyFromDate(todo.completion_date_raw || todo.completed_at_raw || todo.completion_date || todo.completed_at);
                if (completionWeekKey === weekKey) return true;
            }
            
            return false;
        });

        const uniqueWeekTodos = Array.from(new Map(weekTodos.map(todo => [todo.id, todo])).values());

        if (uniqueWeekTodos.length === 0) {
            alert('No todos found in this week to snapshot.');
            return;
        }

        const totalTodos = uniqueWeekTodos.length;
        const completedTodos = uniqueWeekTodos.filter(t => t.status === 'completed').length;
        const inProgressTodos = uniqueWeekTodos.filter(t => t.status === 'in_progress').length;
        const pendingTodos = uniqueWeekTodos.filter(t => t.status === 'pending').length;

        const totalWeight = uniqueWeekTodos.reduce((sum, t) => sum + (Number(t.task_weight) || 0), 0);
        const weightedCompletion = uniqueWeekTodos.reduce((sum, t) => sum + (Number(t.completion_rate) || 0) * (Number(t.task_weight) || 0) / 100, 0);
        const overallCompletion = totalWeight > 0 ? (weightedCompletion / totalWeight) * 100 : 0;

        const formData = new FormData(form);
        formData.set('overall_completion', overallCompletion.toFixed(2));
        formData.set('total_todos', totalTodos);
        formData.set('completed_todos', completedTodos);
        formData.set('in_progress_todos', inProgressTodos);
        formData.set('pending_todos', pendingTodos);
        formData.set('notes', `${weekLabel} snapshot`);
        formData.set('todos_data', JSON.stringify(uniqueWeekTodos));

        const originalHtml = buttonEl ? buttonEl.innerHTML : '';
        if (buttonEl) {
            buttonEl.disabled = true;
            buttonEl.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Saving...';
        }

        fetch('/project-snapshots', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccessMessage(data.message || `${weekLabel} snapshot taken successfully!`);
                refreshSnapshotsListIfOpen();
            } else {
                alert(data.message || 'Failed to take weekly snapshot. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error taking weekly snapshot:', error);
            alert('Error taking weekly snapshot. Please check your network and try again.');
        })
        .finally(() => {
            if (buttonEl) {
                buttonEl.disabled = false;
                buttonEl.innerHTML = originalHtml;
            }
        });
    }
    
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    function handleSnapshotSubmit() {
        const form = document.getElementById('snapshotForm');
        if (!form) {
            console.error('Snapshot form not found');
            alert('Form not found. Please refresh the page and try again.');
            return;
        }
        
        const formData = new FormData(form);
        
        // Get the submit button
        const submitBtn = document.querySelector('#snapshotModal .btn-info');
        const originalText = submitBtn ? submitBtn.innerHTML : '';
        
        // Show loading state
        if (submitBtn) {
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Taking Snapshot...';
            submitBtn.disabled = true;
        }
        
        // Add current stats to form data
        formData.append('overall_completion', currentProjectStats.overallCompletion);
        formData.append('total_todos', currentProjectStats.totalTodos);
        formData.append('completed_todos', currentProjectStats.completedTodos);
        formData.append('in_progress_todos', currentProjectStats.inProgressTodos);
        
        // Add todos data to form data
        formData.append('todos_data', JSON.stringify(currentTodosList));
        
        fetch('/project-snapshots', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Close the modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('snapshotModal'));
                if (modal) modal.hide();
                
                // Show success message
                showSuccessMessage(data.message || 'Snapshot taken successfully!');

                // Keep "View Snapshots" current after creating a new snapshot.
                refreshSnapshotsListIfOpen();
                
                // Reset form
                form.reset();
            } else {
                console.error('Failed to take snapshot:', data);
                alert(data.message || 'Failed to take snapshot. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error taking snapshot:', error);
            alert('Error taking snapshot. Please check your network connection and try again.');
        })
        .finally(() => {
            // Restore button state
            if (submitBtn) {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });
    }
    
    // Function to refresh stats after any todo update
    function refreshProjectStats() {
        updateCurrentStats();

        // Recalculate weighted overall completion live from current todo data.
        const totalProjectWeight = currentTodosList.reduce((sum, todo) => {
            return sum + (Number(todo.task_weight) || 0);
        }, 0);

        const weightedCompletionTotal = currentTodosList.reduce((sum, todo) => {
            const todoWeight = Number(todo.task_weight) || 0;
            const todoCompletion = Number(todo.completion_rate) || 0;
            return sum + (todoCompletion * todoWeight / 100);
        }, 0);

        currentProjectStats.overallCompletion = totalProjectWeight > 0
            ? (weightedCompletionTotal / totalProjectWeight) * 100
            : 0;

        updateSnapshotModalStats();
        updateSnapshotTodosTable();

        const remainingProjectWeight = 100 - totalProjectWeight;
        
        // Also update the main overall completion display if it exists
        const overallElement = document.getElementById('overallCompletionRate');
        if (overallElement) {
            overallElement.textContent = currentProjectStats.overallCompletion.toFixed(2) + '%';
        }

        const projectTodosOverallCompletion = document.getElementById('projectTodosOverallCompletion');
        if (projectTodosOverallCompletion) {
            projectTodosOverallCompletion.textContent = currentProjectStats.overallCompletion.toFixed(2) + '%';
        }

        const totalProjectWeightElement = document.getElementById('totalProjectWeight');
        if (totalProjectWeightElement) {
            totalProjectWeightElement.textContent = totalProjectWeight.toFixed(2) + '%';
        }

        const projectTodosTotalWeight = document.getElementById('projectTodosTotalWeight');
        if (projectTodosTotalWeight) {
            projectTodosTotalWeight.textContent = totalProjectWeight.toFixed(2) + '%';
        }

        const projectCurrentTotalWeight = document.getElementById('projectCurrentTotalWeight');
        if (projectCurrentTotalWeight) {
            projectCurrentTotalWeight.textContent = totalProjectWeight.toFixed(2) + '%';
        }

        const projectRemainingWeight = document.getElementById('projectRemainingWeight');
        if (projectRemainingWeight) {
            projectRemainingWeight.textContent = remainingProjectWeight.toFixed(2) + '%';
            projectRemainingWeight.classList.toggle('text-danger', remainingProjectWeight < 0);
        }

        const projectTodosRemainingWeight = document.getElementById('projectTodosRemainingWeight');
        if (projectTodosRemainingWeight) {
            projectTodosRemainingWeight.textContent = remainingProjectWeight.toFixed(2) + '%';
            projectTodosRemainingWeight.classList.toggle('text-danger', remainingProjectWeight < 0);
        }

        // Update the project progress display in the header
        const projectProgressDisplay = document.querySelector('.projectProgressDisplay');
        if (projectProgressDisplay) {
            projectProgressDisplay.textContent = currentProjectStats.overallCompletion.toFixed(2) + '%';
        }
    }
    
    // Load snapshots function
    function refreshSnapshotsListIfOpen() {
        const snapshotsModal = document.getElementById('snapshotsListModal');
        if (snapshotsModal && snapshotsModal.classList.contains('show')) {
            loadSnapshots();
        }
    }

    function updateCompareSnapshotsButton() {
        const compareButton = document.getElementById('compareSnapshotsBtn');
        if (!compareButton) return;

        const readyToCompare = selectedSnapshotIds.length === 2;
        compareButton.disabled = !readyToCompare;
        compareButton.innerHTML = readyToCompare
            ? '<i class="bx bx-git-compare me-1"></i>Compare Snapshots'
            : `<i class="bx bx-git-compare me-1"></i>Compare Snapshots (${selectedSnapshotIds.length}/2)`;
    }

    function toggleSnapshotSelection(snapshotId, isChecked, checkbox) {
        const normalizedId = Number(snapshotId);

        if (isChecked && selectedSnapshotIds.length >= 2) {
            if (checkbox) {
                checkbox.checked = false;
            }
            alert('Select only two snapshots to compare.');
            return;
        }

        if (isChecked) {
            if (!selectedSnapshotIds.includes(normalizedId)) {
                selectedSnapshotIds.push(normalizedId);
            }
        } else {
            selectedSnapshotIds = selectedSnapshotIds.filter(id => id !== normalizedId);
        }

        updateCompareSnapshotsButton();
    }

    function formatSnapshotCompareDate(value, includeTime = false) {
        if (!value) return '-';

        const date = new Date(value);
        if (Number.isNaN(date.getTime())) {
            return value;
        }

        if (includeTime) {
            return date.toLocaleString('en-US', {
                month: 'short',
                day: 'numeric',
                year: 'numeric',
                hour: 'numeric',
                minute: '2-digit'
            });
        }

        return date.toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric'
        });
    }

    function formatSnapshotDelta(value, suffix = '') {
        const numericValue = Number(value || 0);
        const absoluteValue = Math.abs(numericValue).toFixed(2).replace(/\.00$/, '');

        if (numericValue > 0) {
            return `+${absoluteValue}${suffix}`;
        }
        if (numericValue < 0) {
            return `-${absoluteValue}${suffix}`;
        }
        return `0${suffix}`;
    }

    function getSnapshotDeltaClass(value) {
        if (value > 0) return 'bg-success-subtle text-success';
        if (value < 0) return 'bg-danger-subtle text-danger';
        return 'bg-secondary-subtle text-muted';
    }

    function buildSnapshotTodoMap(snapshotTodos) {
        const todoMap = new Map();

        (snapshotTodos || []).forEach((todo, index) => {
            const key = String(todo.id ?? todo.title ?? index);
            todoMap.set(key, todo);
        });

        return todoMap;
    }

    function buildTodoComparisonRows(earlierSnapshot, laterSnapshot) {
        const earlierTodos = Array.isArray(earlierSnapshot.snapshot_data?.todos) ? earlierSnapshot.snapshot_data.todos : [];
        const laterTodos = Array.isArray(laterSnapshot.snapshot_data?.todos) ? laterSnapshot.snapshot_data.todos : [];
        const earlierMap = buildSnapshotTodoMap(earlierTodos);
        const laterMap = buildSnapshotTodoMap(laterTodos);
        const allKeys = new Set([...earlierMap.keys(), ...laterMap.keys()]);
        const rows = [];

        allKeys.forEach(key => {
            const earlierTodo = earlierMap.get(key);
            const laterTodo = laterMap.get(key);

            if (!earlierTodo && laterTodo) {
                rows.push(`
                    <tr>
                        <td>${escapeHtml(laterTodo.title || 'Untitled')}</td>
                        <td><span class="badge bg-success-subtle text-success">Added</span></td>
                        <td>-</td>
                        <td>${escapeHtml(String(laterTodo.status || '-').replace('_', ' '))}</td>
                        <td>-</td>
                        <td>${Number(laterTodo.completion_rate || 0).toFixed(2)}%</td>
                        <td><span class="badge bg-success-subtle text-success">${formatSnapshotDelta(Number(laterTodo.completion_rate || 0), '%')}</span></td>
                    </tr>
                `);
                return;
            }

            if (earlierTodo && !laterTodo) {
                rows.push(`
                    <tr>
                        <td>${escapeHtml(earlierTodo.title || 'Untitled')}</td>
                        <td><span class="badge bg-danger-subtle text-danger">Removed</span></td>
                        <td>${escapeHtml(String(earlierTodo.status || '-').replace('_', ' '))}</td>
                        <td>-</td>
                        <td>${Number(earlierTodo.completion_rate || 0).toFixed(2)}%</td>
                        <td>-</td>
                        <td><span class="badge bg-danger-subtle text-danger">${formatSnapshotDelta(-Number(earlierTodo.completion_rate || 0), '%')}</span></td>
                    </tr>
                `);
                return;
            }

            const earlierRate = Number(earlierTodo?.completion_rate || 0);
            const laterRate = Number(laterTodo?.completion_rate || 0);
            const progressDelta = laterRate - earlierRate;
            const earlierStatus = String(earlierTodo?.status || '-');
            const laterStatus = String(laterTodo?.status || '-');

            if (earlierStatus !== laterStatus || progressDelta !== 0) {
                rows.push(`
                    <tr>
                        <td>${escapeHtml(laterTodo?.title || earlierTodo?.title || 'Untitled')}</td>
                        <td><span class="badge bg-info-subtle text-info">Updated</span></td>
                        <td>${escapeHtml(earlierStatus.replace('_', ' '))}</td>
                        <td>${escapeHtml(laterStatus.replace('_', ' '))}</td>
                        <td>${earlierRate.toFixed(2)}%</td>
                        <td>${laterRate.toFixed(2)}%</td>
                        <td><span class="badge ${getSnapshotDeltaClass(progressDelta)}">${formatSnapshotDelta(progressDelta, '%')}</span></td>
                    </tr>
                `);
            }
        });

        if (rows.length === 0) {
            return '<tr><td colspan="7" class="text-center text-muted py-3">No todo changes found between these snapshots.</td></tr>';
        }

        return rows.join('');
    }

    function renderSnapshotComparison(snapshotA, snapshotB) {
        const comparisonContent = document.getElementById('snapshotComparisonContent');
        if (!comparisonContent) return;

        const [earlierSnapshot, laterSnapshot] = [snapshotA, snapshotB].sort((left, right) => {
            return new Date(left.week_ending).getTime() - new Date(right.week_ending).getTime();
        });

        const overallDelta = Number(laterSnapshot.overall_completion || 0) - Number(earlierSnapshot.overall_completion || 0);
        const totalDelta = Number(laterSnapshot.total_todos || 0) - Number(earlierSnapshot.total_todos || 0);
        const completedDelta = Number(laterSnapshot.completed_todos || 0) - Number(earlierSnapshot.completed_todos || 0);
        const inProgressDelta = Number(laterSnapshot.in_progress_todos || 0) - Number(earlierSnapshot.in_progress_todos || 0);
        const pendingDelta = Number(laterSnapshot.pending_todos || 0) - Number(earlierSnapshot.pending_todos || 0);

        comparisonContent.innerHTML = `
            <div class="mb-4">
                <div class="alert alert-info d-flex align-items-start gap-2 mb-4">
                    <i class="bx bx-git-compare fs-4"></i>
                    <div>
                        <strong>Comparison range</strong>
                        <div>${formatSnapshotCompareDate(earlierSnapshot.week_ending)} to ${formatSnapshotCompareDate(laterSnapshot.week_ending)}</div>
                    </div>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="card border h-100">
                            <div class="card-body">
                                <h6 class="card-title mb-3">Earlier Snapshot</h6>
                                <p class="mb-2"><strong>Week Ending:</strong> ${formatSnapshotCompareDate(earlierSnapshot.week_ending)}</p>
                                <p class="mb-2"><strong>Taken By:</strong> ${escapeHtml(earlierSnapshot.created_by_user?.name || 'Unknown')}</p>
                                <p class="mb-2"><strong>Created:</strong> ${formatSnapshotCompareDate(earlierSnapshot.created_at, true)}</p>
                                <p class="mb-0"><strong>Notes:</strong> ${escapeHtml(earlierSnapshot.notes || '-')}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border h-100">
                            <div class="card-body">
                                <h6 class="card-title mb-3">Later Snapshot</h6>
                                <p class="mb-2"><strong>Week Ending:</strong> ${formatSnapshotCompareDate(laterSnapshot.week_ending)}</p>
                                <p class="mb-2"><strong>Taken By:</strong> ${escapeHtml(laterSnapshot.created_by_user?.name || 'Unknown')}</p>
                                <p class="mb-2"><strong>Created:</strong> ${formatSnapshotCompareDate(laterSnapshot.created_at, true)}</p>
                                <p class="mb-0"><strong>Notes:</strong> ${escapeHtml(laterSnapshot.notes || '-')}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Metric</th>
                                <th>Earlier</th>
                                <th>Later</th>
                                <th>Change</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Overall Completion</td>
                                <td>${Number(earlierSnapshot.overall_completion || 0).toFixed(2)}%</td>
                                <td>${Number(laterSnapshot.overall_completion || 0).toFixed(2)}%</td>
                                <td><span class="badge ${getSnapshotDeltaClass(overallDelta)}">${formatSnapshotDelta(overallDelta, '%')}</span></td>
                            </tr>
                            <tr>
                                <td>Total Todos</td>
                                <td>${Number(earlierSnapshot.total_todos || 0)}</td>
                                <td>${Number(laterSnapshot.total_todos || 0)}</td>
                                <td><span class="badge ${getSnapshotDeltaClass(totalDelta)}">${formatSnapshotDelta(totalDelta)}</span></td>
                            </tr>
                            <tr>
                                <td>Completed Todos</td>
                                <td>${Number(earlierSnapshot.completed_todos || 0)}</td>
                                <td>${Number(laterSnapshot.completed_todos || 0)}</td>
                                <td><span class="badge ${getSnapshotDeltaClass(completedDelta)}">${formatSnapshotDelta(completedDelta)}</span></td>
                            </tr>
                            <tr>
                                <td>In Progress Todos</td>
                                <td>${Number(earlierSnapshot.in_progress_todos || 0)}</td>
                                <td>${Number(laterSnapshot.in_progress_todos || 0)}</td>
                                <td><span class="badge ${getSnapshotDeltaClass(inProgressDelta)}">${formatSnapshotDelta(inProgressDelta)}</span></td>
                            </tr>
                            <tr>
                                <td>Pending Todos</td>
                                <td>${Number(earlierSnapshot.pending_todos || 0)}</td>
                                <td>${Number(laterSnapshot.pending_todos || 0)}</td>
                                <td><span class="badge ${getSnapshotDeltaClass(pendingDelta)}">${formatSnapshotDelta(pendingDelta)}</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <h6 class="mb-3">Todo Changes</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-striped align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Todo</th>
                                <th>Change Type</th>
                                <th>Earlier Status</th>
                                <th>Later Status</th>
                                <th>Earlier Progress</th>
                                <th>Later Progress</th>
                                <th>Delta</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${buildTodoComparisonRows(earlierSnapshot, laterSnapshot)}
                        </tbody>
                    </table>
                </div>
            </div>
        `;
    }

    function compareSelectedSnapshots() {
        if (selectedSnapshotIds.length !== 2) {
            alert('Select exactly two snapshots to compare.');
            return;
        }

        const comparisonContent = document.getElementById('snapshotComparisonContent');
        const comparisonModalElement = document.getElementById('snapshotComparisonModal');
        if (!comparisonContent || !comparisonModalElement) return;

        comparisonContent.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-2">Comparing snapshots...</p></div>';

        const comparisonModal = new bootstrap.Modal(comparisonModalElement);
        comparisonModal.show();

        Promise.all(selectedSnapshotIds.map(id =>
            fetch(`/project-snapshots/${id}`)
                .then(response => response.json())
                .then(data => {
                    if (!data.success || !data.snapshot) {
                        throw new Error(data.message || 'Failed to load snapshot.');
                    }
                    return data.snapshot;
                })
        ))
            .then(([snapshotA, snapshotB]) => {
                renderSnapshotComparison(snapshotA, snapshotB);
            })
            .catch(error => {
                console.error('Error comparing snapshots:', error);
                comparisonContent.innerHTML = `<p class="text-center text-danger py-4">${escapeHtml(error.message || 'Error comparing snapshots.')}</p>`;
            });
    }

    function loadSnapshots() {
        const snapshotsList = document.getElementById('snapshotsList');
        if (!snapshotsList) return;

        selectedSnapshotIds = [];
        updateCompareSnapshotsButton();
        
        snapshotsList.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-2">Loading snapshots...</p></div>';
        
        if (!projectId) {
            snapshotsList.innerHTML = '<p class="text-center text-danger py-4">Project ID is missing</p>';
            return;
        }

        fetch(`/projects/${projectId}/snapshots`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displaySnapshots(data.snapshots);
                } else {
                    snapshotsList.innerHTML = '<p class="text-center text-muted py-4">Failed to load snapshots</p>';
                }
            })
            .catch(error => {
                console.error('Error loading snapshots:', error);
                snapshotsList.innerHTML = '<p class="text-center text-danger py-4">Error loading snapshots</p>';
            });
    }

    function formatSnapshotTimestamp(timestamp) {
        if (!timestamp) {
            return '-';
        }

        const date = new Date(timestamp);
        if (Number.isNaN(date.getTime())) {
            return '-';
        }

        return date.toLocaleString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric',
            hour: 'numeric',
            minute: '2-digit'
        });
    }

    function deleteSnapshot(snapshotId, source = 'list') {
        if (!snapshotId) {
            return;
        }

        const confirmed = window.confirm('Delete this snapshot? This action cannot be undone.');
        if (!confirmed) {
            return;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (!csrfToken) {
            alert('CSRF token is missing. Please refresh the page and try again.');
            return;
        }

        fetch(`/project-snapshots/${snapshotId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
            .then(async response => {
                let payload = null;
                try {
                    payload = await response.json();
                } catch (error) {
                    payload = null;
                }

                if (!response.ok || !payload?.success) {
                    const message = payload?.message || 'Failed to delete snapshot.';
                    throw new Error(message);
                }

                if (source === 'details') {
                    const detailsModalElement = document.getElementById('snapshotDetailsModal');
                    const detailsModal = detailsModalElement ? bootstrap.Modal.getInstance(detailsModalElement) : null;
                    if (detailsModal) {
                        detailsModal.hide();
                    }
                }

                showSuccessMessage(payload?.message || 'Snapshot deleted successfully.');
                loadSnapshots();
            })
            .catch(error => {
                console.error('Error deleting snapshot:', error);
                alert(error.message || 'Error deleting snapshot.');
            });
    }
    
    function displaySnapshots(snapshots) {
        const snapshotsList = document.getElementById('snapshotsList');
        if (!snapshotsList) return;
        
        if (!snapshots || snapshots.length === 0) {
            snapshotsList.innerHTML = '<p class="text-center text-muted py-4">No snapshots taken yet. Click "Take Week Snapshot" to create your first snapshot.</p>';
            return;
        }
        
        const snapshotsHtml = `
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 56px;">Select</th>
                            <th>Week Ending</th>
                            <th>Overall Completion</th>
                            <th>Total Todos</th>
                            <th>Completed</th>
                            <th>In Progress</th>
                            <th>Notes</th>
                            <th>Taken By</th>
                            <th>Taken At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${snapshots.map(snapshot => `
                            <tr>
                                <td class="text-center align-middle">
                                    <input class="form-check-input" type="checkbox" onchange="toggleSnapshotSelection(${snapshot.id}, this.checked, this)">
                                </td>
                                <td>${new Date(snapshot.week_ending).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}</td>
                                <td><span class="badge bg-primary">${snapshot.overall_completion}%</span></td>
                                <td>${snapshot.total_todos}</td>
                                <td><span class="badge bg-success">${snapshot.completed_todos}</span></td>
                                <td><span class="badge bg-warning text-dark">${snapshot.in_progress_todos}</span></td>
                                <td>${escapeHtml(snapshot.notes || '-')}</td>
                                <td>${escapeHtml(snapshot.created_by_user?.name || 'Unknown')}</td>
                                <td>${formatSnapshotTimestamp(snapshot.created_at)}</td>
                                <td class="d-flex gap-1">
                                    <button onclick="viewSnapshotDetails(${snapshot.id})" class="btn btn-sm btn-outline-info" title="View Snapshot"><i class="bx bx-show"></i></button>
                                    <button onclick="deleteSnapshot(${snapshot.id}, 'list')" class="btn btn-sm btn-outline-danger" title="Delete Snapshot"><i class="bx bx-trash"></i></button>
                                </td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
        `;
        
        snapshotsList.innerHTML = snapshotsHtml;
    }
    
    function viewSnapshotDetails(snapshotId) {
        const detailsContent = document.getElementById('snapshotDetailsContent');
        if (!detailsContent) return;
        
        // Show loading
        detailsContent.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-2">Loading snapshot details...</p></div>';
        
        // Open modal
        const detailsModal = new bootstrap.Modal(document.getElementById('snapshotDetailsModal'));
        detailsModal.show();
        
        fetch(`/project-snapshots/${snapshotId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displaySnapshotDetails(data.snapshot);
                } else {
                    detailsContent.innerHTML = '<p class="text-center text-danger py-4">Failed to load snapshot details</p>';
                }
            })
            .catch(error => {
                console.error('Error loading snapshot details:', error);
                detailsContent.innerHTML = '<p class="text-center text-danger py-4">Error loading snapshot details</p>';
            });
    }
    
    function displaySnapshotDetails(snapshot) {
        const detailsContent = document.getElementById('snapshotDetailsContent');
        if (!detailsContent) return;

        const snapshotTodos = Array.isArray(snapshot.snapshot_data?.todos) ? snapshot.snapshot_data.todos : [];
        
        const detailsHtml = `
            <div class="mb-4">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card bg-light mb-3">
                            <div class="card-body">
                                <h6 class="card-title">Snapshot Information</h6>
                                <p><strong>Week Ending:</strong> ${new Date(snapshot.week_ending).toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' })}</p>
                                <p><strong>Taken By:</strong> ${snapshot.created_by_user?.name || 'Unknown'}</p>
                                <p><strong>Taken At:</strong> ${formatSnapshotTimestamp(snapshot.created_at)}</p>
                                ${snapshot.notes ? `<p><strong>Notes:</strong> ${escapeHtml(snapshot.notes)}</p>` : ''}
                                <button type="button" onclick="deleteSnapshot(${snapshot.id}, 'details')" class="btn btn-outline-danger btn-sm mt-2">
                                    <i class="bx bx-trash me-1"></i>Delete Snapshot
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-light mb-3">
                            <div class="card-body">
                                <h6 class="card-title">Summary Statistics</h6>
                                <p><strong>Overall Completion:</strong> <span class="badge bg-primary">${snapshot.overall_completion}%</span></p>
                                <p><strong>Total Todos:</strong> ${snapshot.total_todos}</p>
                                <p><strong>Completed:</strong> <span class="badge bg-success">${snapshot.completed_todos}</span></p>
                                <p><strong>In Progress:</strong> <span class="badge bg-warning text-dark">${snapshot.in_progress_todos}</span></p>
                                <p><strong>Pending:</strong> <span class="badge bg-secondary">${snapshot.pending_todos}</span></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <h6 class="mt-4 mb-3">Todo Details at Snapshot Time</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>Todo</th>
                                <th>Status</th>
                                <th>Completion Rate</th>
                                <th>Task Weight</th>
                                <th>Weighted Completion</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${snapshotTodos.length > 0 ? snapshotTodos.map(todo => `
                                <tr>
                                    <td>${escapeHtml(todo.title)}</td>
                                    <td><span class="badge ${getTodoStatusBadgeClass(todo.status).replace('bg-label-', 'bg-')}">${escapeHtml(todoStatusLabels[todo.status] || todo.status.replace('_', ' '))}</span></td>
                                    <td>${todo.completion_rate}%</td>
                                    <td>${todo.task_weight}%</td>
                                    <td>${(todo.completion_rate * todo.task_weight / 100).toFixed(2)}%</td>
                                </tr>
                            `).join('') : '<tr><td colspan="5" class="text-center text-muted py-3">No todo data saved for this snapshot.</td></tr>'}
                        </tbody>
                    </table>
                </div>
            </div>
        `;
        
        detailsContent.innerHTML = detailsHtml;
    }
    
    // Modal functions
    function openModal(modalId) {
        const modalElement = document.getElementById(modalId);
        if (modalElement) {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        }
    }
    
    function closeModal(modalId) {
        const modalElement = document.getElementById(modalId);
        if (modalElement) {
            const modal = bootstrap.Modal.getInstance(modalElement);
            if (modal) {
                modal.hide();
            }
        }
    }
    

    function isDateInCurrentWeek(date) {
        const now = new Date();
        const startOfWeek = new Date(now);
        startOfWeek.setDate(now.getDate() - now.getDay());
        startOfWeek.setHours(0,0,0,0);

        const endOfWeek = new Date(startOfWeek);
        endOfWeek.setDate(startOfWeek.getDate() + 7);
        endOfWeek.setHours(23,59,59,999);

        return date >= startOfWeek && date <= endOfWeek;
    }

    // Open Create Subtask Modal
    function getTodoById(todoId) {
        return currentTodosList.find(todo => Number(todo.id) === Number(todoId)) || null;
    }

    function getTodoAssignedUsers(todoId) {
        const todo = getTodoById(todoId);
        if (!todo || !Array.isArray(todo.assigned_users)) {
            return [];
        }
        return todo.assigned_users.map(user => Number(user.id));
    }

    function populateSubtaskAssignedToOptions(selectElement, todoId, selectedIds = []) {
        if (!selectElement) {
            return;
        }

        const allowedUserIds = getTodoAssignedUsers(todoId);
        const usersForTodo = assignableUsers.filter(user => allowedUserIds.includes(Number(user.id)));

        selectElement.innerHTML = '';

        usersForTodo.forEach(user => {
            const option = document.createElement('option');
            option.value = user.id;
            option.textContent = `${user.name}${user.designation ? ' (' + user.designation + ')' : ''}`;
            option.selected = selectedIds.includes(Number(user.id));
            selectElement.appendChild(option);
        });
    }

    function openCreateSubtaskModal() {
        // Reset the form
        const form = document.getElementById('createSubtaskForm');
        if (form) {
            form.reset();

            // Fill todo id from current editing todo (fallback on edit form action)
            let todoId = currentEditingTodoId;
            const editForm = document.getElementById('editTodoForm');
            if (!todoId && editForm) {
                const actionUrl = editForm.action;
                todoId = actionUrl.split('/').pop();
            }

            const todoIdInput = document.getElementById('subtask_todo_id');
            if (todoIdInput && todoId) {
                todoIdInput.value = todoId;
            }

            currentEditingTodoSchedule = {
                startDate: document.getElementById('edit_start_date')?.value || currentEditingTodoSchedule.startDate || null,
                dueDate: document.getElementById('edit_due_date')?.value || currentEditingTodoSchedule.dueDate || null
            };

            const assignedInput = document.getElementById('subtask_assigned_to');
            if (todoId && assignedInput) {
                populateSubtaskAssignedToOptions(assignedInput, todoId);
            }

            const weightInput = document.getElementById('subtask_task_weight');
            if (weightInput) {
                weightInput.value = 5;
            }

            const statusInput = document.getElementById('subtask_status');
            const completionRateInput = document.getElementById('subtask_completion_rate');
            if (statusInput) {
                statusInput.value = 'pending';
            }
            if (completionRateInput) {
                completionRateInput.value = '0';
            }

            applySubtaskParentDateRestrictions();
            handleCreateSubtaskStatusChange();
            updateSubtasksWeightSummary(currentSubtasks);
            validateSubtaskWeightInput();
        }

        // Open the modal
        openModal('createSubtaskModal');
    }
    
    // Handle Create Subtask Form Submission
    function handleCreateSubtaskSubmit(event) {
        event.preventDefault();
        
        const form = document.getElementById('createSubtaskForm');
        if (!form) {
            console.error('Create subtask form not found');
            return;
        }
        
        const formData = new FormData(form);
        if (!validateSubtaskWeightInput()) {
            alert('Total subtask weight cannot exceed 100%.');
            return;
        }
        
        // Get the submit button
        const submitBtn = document.querySelector('#createSubtaskModal .btn-primary');
        const originalText = submitBtn ? submitBtn.innerHTML : '';
        
        // Show loading state
        if (submitBtn) {
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Creating...';
            submitBtn.disabled = true;
        }
        
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(async response => {
            const data = await response.json();
            return { ok: response.ok, data };
        })
        .then(({ ok, data }) => {
            if (ok && data.success) {
                // Close only the create subtask modal.
                closeModal('createSubtaskModal');

                // Refresh the current todo subtasks and stats while keeping the edit modal open.
                if (currentEditingTodoId) {
                    loadSubtasksForTodo(currentEditingTodoId);
                    refreshTodoRow(currentEditingTodoId);
                    refreshProjectStats();
                }

                // Show success message
                showSuccessMessage('Subtask created successfully!');
            } else {
                // Show error
                const validationMessage = data.errors?.task_weight?.[0] || data.errors?.start_date?.[0] || data.errors?.due_date?.[0] || data.errors?.completion_rate?.[0];
                showErrorMessage('Error creating subtask: ' + (validationMessage || data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error creating subtask:', error);
            showErrorMessage('Error creating subtask. Please check your network connection and try again.');
        })
        .finally(() => {
            // Restore button state
            if (submitBtn) {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const subtaskWeightInput = document.getElementById('subtask_task_weight');
        if (subtaskWeightInput) {
            subtaskWeightInput.addEventListener('input', validateSubtaskWeightInput);
        }

        const editSubtaskWeightInput = document.getElementById('edit_subtask_task_weight');
        if (editSubtaskWeightInput) {
            editSubtaskWeightInput.addEventListener('input', validateEditSubtaskWeightInput);
        }

        const createSubtaskStatus = document.getElementById('subtask_status');
        if (createSubtaskStatus) {
            createSubtaskStatus.addEventListener('change', handleCreateSubtaskStatusChange);
        }

        const editSubtaskStatus = document.getElementById('edit_subtask_status');
        if (editSubtaskStatus) {
            editSubtaskStatus.addEventListener('change', handleEditSubtaskStatusChange);
        }

        const editTodoStatus = document.getElementById('edit_status');
        if (editTodoStatus) {
            editTodoStatus.addEventListener('change', handleEditTodoStatusChange);
        }

        const editCompletedAtInput = document.getElementById('edit_completed_at');
        if (editCompletedAtInput) {
            editCompletedAtInput.addEventListener('change', syncEditingTodoCompletionDateToCurrentList);
        }

        const editTodoStartDate = document.getElementById('edit_start_date');
        const editTodoDueDate = document.getElementById('edit_due_date');
        const updateEditingTodoSchedule = () => {
            currentEditingTodoSchedule = {
                startDate: editTodoStartDate?.value || currentEditingTodoSchedule.startDate || null,
                dueDate: editTodoDueDate?.value || currentEditingTodoSchedule.dueDate || null
            };
            applySubtaskParentDateRestrictions();
        };
        if (editTodoStartDate) {
            editTodoStartDate.addEventListener('change', updateEditingTodoSchedule);
        }
        if (editTodoDueDate) {
            editTodoDueDate.addEventListener('change', updateEditingTodoSchedule);
        }

        handleCreateSubtaskStatusChange();
        handleEditSubtaskStatusChange();
        handleEditTodoStatusChange();
    });
    
    // Update completion date
    function updateCompletionDate(id, value, event) {
        if (!value) return;

        const formData = new FormData();
        formData.append('_method', 'PATCH');
        formData.append('completed_at', value);

        fetch(`/todos/${id}/completion-date`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccessMessage(data.message || 'Completion date updated successfully');
                // Update the in-memory todos list so the snapshot modal reflects the new date
                const d = new Date(value + 'T00:00:00');
                const formatted = d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
                const todo = currentTodosList.find(t => t.id == id);
                if (todo) {
                    todo.completion_date = formatted;
                    todo.completion_date_raw = value;
                    todo.completed_at = formatted;
                    todo.completed_at_raw = value;
                }
            } else {
                alert('Failed to update completion date. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error updating completion date:', error);
            alert('Error updating completion date. Please try again.');
        });
    }

    // Show success message
    function showSuccessMessage(message) {
        // Create a temporary success message
        const successDiv = document.createElement('div');
        successDiv.className = 'alert alert-success alert-dismissible fade show position-fixed top-0 end-0 m-3';
        successDiv.style.zIndex = '9999';
        successDiv.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="bx bx-check-circle me-2"></i>
                <div class="flex-grow-1">
                    ${message}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
        
        document.body.appendChild(successDiv);
        
        // Remove after 3 seconds
        setTimeout(() => {
            if (successDiv.parentNode) {
                successDiv.parentNode.removeChild(successDiv);
            }
        }, 3000);
    }

    // Show error message
    function showErrorMessage(message) {
        // Create a temporary error message
        const errorDiv = document.createElement('div');
        errorDiv.className = 'alert alert-danger alert-dismissible fade show position-fixed top-0 end-0 m-3';
        errorDiv.style.zIndex = '9999';
        errorDiv.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="bx bx-error-circle me-2"></i>
                <div class="flex-grow-1">
                    ${message}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
        
        document.body.appendChild(errorDiv);
        
        // Remove after 5 seconds (longer for errors so users can read)
        setTimeout(() => {
            if (errorDiv.parentNode) {
                errorDiv.parentNode.removeChild(errorDiv);
            }
        }, 5000);
    }
    
    // View Modal Function
    function openViewModal(id, title, description, priority, dueDate, status, created, assignedToIds) {
        try {
            console.log('Opening view modal with data:', { id, title, description, priority, dueDate, status, created, assignedToIds });

            const viewTitle = document.getElementById('viewTitle');
            const viewDescription = document.getElementById('viewDescription');
            const viewPriority = document.getElementById('viewPriority');
            const viewStatus = document.getElementById('viewStatus');
            const viewDueDate = document.getElementById('viewDueDate');
            const viewAssignedTo = document.getElementById('viewAssignedTo');
            const viewCreated = document.getElementById('viewCreated');

            if (viewTitle) viewTitle.textContent = title;
            if (viewDescription) viewDescription.textContent = description || 'No description';
            if (viewPriority) viewPriority.textContent = priority.charAt(0).toUpperCase() + priority.slice(1);
            if (viewStatus) viewStatus.textContent = status.charAt(0).toUpperCase() + status.slice(1).replace('_', ' ');
            if (viewDueDate) viewDueDate.textContent = dueDate ? new Date(dueDate).toLocaleDateString() : 'No due date';

            let parsedAssignedIds = [];
            if (typeof assignedToIds === 'string') {
                try {
                    parsedAssignedIds = JSON.parse(assignedToIds);
                } catch (e) {
                    parsedAssignedIds = [assignedToIds];
                }
            } else if (Array.isArray(assignedToIds)) {
                parsedAssignedIds = assignedToIds;
            } else if (assignedToIds) {
                parsedAssignedIds = [assignedToIds];
            }

            let assignedUserName = 'Not assigned';
            if (assignableUsers && Array.isArray(assignableUsers) && parsedAssignedIds.length > 0) {
                const assignedUsers = assignableUsers.filter(user =>
                    user && user.id && parsedAssignedIds.includes(parseInt(user.id))
                );

                if (assignedUsers.length > 0) {
                    assignedUserName = assignedUsers.map(user => user.name).join(', ');
                }
            }

            if (viewAssignedTo) viewAssignedTo.textContent = assignedUserName;
            if (viewCreated) viewCreated.textContent = created;

            currentViewTodoId = id;
            loadViewSubtasksForTodo(id);
            openModal('viewTodoModal');
        } catch (error) {
            console.error('Error in openViewModal:', error);
            alert('Error opening view modal. Please check console for details.');
        }
    }
    
    // Edit Modal Function
    function openEditModal(id, title, description, priority, dueDate, assignedToIds, completionRate, taskWeight, projectActivityId, startDate, status = 'pending', completedAt = '') {
        const editTitle = document.getElementById('edit_title');
        const editDescription = document.getElementById('edit_description');
        const editDueDate = document.getElementById('edit_due_date');
        const editStartDate = document.getElementById('edit_start_date');
        const editCompletedAt = document.getElementById('edit_completed_at');
        const editPriority = document.getElementById('edit_priority');
        const editStatus = document.getElementById('edit_status');
        const editProjectActivityId = document.getElementById('edit_project_activity_id');
        const editCompletionRate = document.getElementById('edit_completion_rate');
        const editTaskWeight = document.getElementById('edit_task_weight');
        const editAssignedTo = document.getElementById('edit_assigned_to');
        const editForm = document.getElementById('editTodoForm');
        const currentCompletionDisplay = document.getElementById('edit_current_completion_date_display');
        const currentCompletionText = document.getElementById('edit_current_completion_date_text');
        
        if (editTitle) editTitle.value = title;
        if (editDescription) editDescription.value = description || '';
        if (editDueDate) editDueDate.value = dueDate || '';
        if (editStartDate) editStartDate.value = startDate || '';
        if (editCompletedAt) editCompletedAt.value = completedAt || '';
        if (editPriority) editPriority.value = priority;
        if (editStatus) editStatus.value = status || 'pending';
        if (editProjectActivityId) editProjectActivityId.value = projectActivityId || '';
        
        // Show current completion date if it exists
        if (completedAt) {
            const dateObj = new Date(completedAt);
            const formattedDate = dateObj.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
            if (currentCompletionText) currentCompletionText.textContent = formattedDate;
            if (currentCompletionDisplay) currentCompletionDisplay.style.display = 'block';
        } else {
            if (currentCompletionDisplay) currentCompletionDisplay.style.display = 'none';
        }
        
        // Handle multiple assigned users
        if (editAssignedTo && assignedToIds) {
            if (Array.isArray(assignedToIds)) {
                // Clear previous selections
                Array.from(editAssignedTo.options).forEach(option => {
                    option.selected = assignedToIds.includes(parseInt(option.value));
                });
            } else if (assignedToIds) {
                // Single user assignment
                editAssignedTo.value = assignedToIds;
            }
        }
        
        if (editCompletionRate) editCompletionRate.value = Number(completionRate || 0).toFixed(2);
        if (editTaskWeight) editTaskWeight.value = taskWeight || 10;
        
        // Update form action
        if (editForm) editForm.action = `/todos/${id}`;

        // Set current editing todo ID so subtasks load correctly
        currentEditingTodoId = id;
        syncEditingTodoCompletionDateToCurrentList();
        currentEditingTodoSchedule = {
            startDate: startDate || null,
            dueDate: dueDate || null
        };
        applySubtaskParentDateRestrictions();
        handleEditTodoStatusChange();
        syncEditingTodoCompletionDateToCurrentList();

        // Load subtasks for this todo in the edit modal table
        loadSubtasksForTodo(id);

        openModal('editTodoModal');
    }

    function syncEditingTodoCompletionDateToCurrentList() {
        if (!currentEditingTodoId) return;

        const completedAtInput = document.getElementById('edit_completed_at');
        const statusInput = document.getElementById('edit_status');
        if (!completedAtInput) return;

        const value = completedAtInput.value;
        const todo = currentTodosList.find(t => Number(t.id) === Number(currentEditingTodoId));
        if (!todo) return;

        if (value) {
            todo.completed_at_raw = value;
            todo.completed_at = formatSnapshotDisplayDate(value);
            todo.completion_date_raw = value;
            todo.completion_date = formatSnapshotDisplayDate(value);

            if (statusInput && statusInput.value === 'completed') {
                todo.status = 'completed';
                todo.status_text = todo.status_text || 'Complete';
                todo.completion_rate = 100;
            }
        } else {
            todo.completed_at_raw = null;
            todo.completed_at = '';
            todo.completion_date_raw = null;
            todo.completion_date = 'Not completed';
        }
    }

    function handleEditSubmit(event) {
        event.preventDefault();

        const form = document.getElementById('editTodoForm');
        if (!form) {
            alert('Edit form not found.');
            return;
        }

        const submitBtn = document.querySelector('#editTodoModal .btn-primary');
        const originalText = submitBtn ? submitBtn.innerHTML : 'Update Todo';
        const formData = new FormData(form);

        // Debug: Check what we're sending for completed_at
        const statusValue = document.getElementById('edit_status')?.value;
        const completedAtValue = document.getElementById('edit_completed_at')?.value;
        console.log('Form submission - Status:', statusValue, 'Completed At:', completedAtValue);

        // If status is completed and completed_at is not set, set it to today
        if (statusValue === 'completed' && !completedAtValue) {
            const today = new Date().toISOString().split('T')[0];
            console.log('Auto-setting completed_at to:', today);
            formData.set('completed_at', today);
        }

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Updating...';
        }

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
            .then(async response => {
                const data = await response.json();
                return { ok: response.ok, data };
            })
            .then(({ ok, data }) => {
                if (!ok) {
                    const validationMessage = data.errors?.title?.[0]
                        || data.errors?.start_date?.[0]
                        || data.errors?.due_date?.[0]
                        || data.errors?.completion_rate?.[0]
                        || data.errors?.task_weight?.[0];
                    throw new Error(validationMessage || data.message || 'Failed to update todo.');
                }

                showSuccessMessage(data.message || 'Todo updated successfully!');
                closeModal('editTodoModal');

                const updatedTodoId = data.id || currentEditingTodoId || form.action.split('/').pop();
                return refreshTodoRow(updatedTodoId)
                    .finally(() => {
                        refreshProjectStats();
                    });
            })
            .catch(error => {
                console.error('Error updating todo:', error);
                alert(error.message || 'Error updating todo.');
            })
            .finally(() => {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            });
    }
    
    // Initialize stats on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Apply project date restrictions to all date inputs
        applyProjectDateRestrictions();
        
        refreshProjectStats();
        
        // Add event listener for todo updates
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'childList' || mutation.type === 'subtree') {
                    refreshProjectStats();
                }
            });
        });
        
        const todosTable = document.getElementById('todosTable');
        if (todosTable) {
            observer.observe(todosTable, { childList: true, subtree: true });
        }
        
        // Re-apply date restrictions when modals are shown (in case of dynamic content)
        document.addEventListener('shown.bs.modal', function() {
            applyProjectDateRestrictions();
        });
    });

    // Handle Create Todo Button Click
    function handleCreateTodoClick() {
        const form = document.querySelector('#createTodoModal form');
        if (!form) {
            console.error('Create Todo form not found');
            alert('Error: Form not found. Please refresh the page.');
            return;
        }

        // Validate required fields
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        // Call the submit handler directly
        const submitEvent = new Event('submit', { bubbles: true, cancelable: true });
        handleCreateSubmit(submitEvent);
    }

    // Handle Create Todo Form Submission
    function handleCreateSubmit(event) {
        event.preventDefault();
        
        // Get the form - either from event target or by selector
        let form = event.target;
        if (!form || form.tagName !== 'FORM') {
            form = document.querySelector('#createTodoModal form');
        }
        
        if (!form) {
            console.error('Form not found');
            alert('Error: Form not found. Please refresh the page.');
            return;
        }
        
        const createTodoBtn = document.getElementById('createTodoBtn');
        const originalText = createTodoBtn ? createTodoBtn.innerHTML : 'Create Todo';
        
        // Show loading state
        if (createTodoBtn) {
            createTodoBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Creating...';
            createTodoBtn.disabled = true;
        }
        
        const formData = new FormData(form);
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        
        if (!csrfToken) {
            console.error('CSRF token not found');
            if (createTodoBtn) {
                createTodoBtn.innerHTML = originalText;
                createTodoBtn.disabled = false;
            }
            alert('Security error: CSRF token missing. Please refresh the page.');
            return;
        }
        
        console.log('Creating todo with form action:', form.action);
        
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken.getAttribute('content')
            }
        })
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok && response.status !== 422) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            
            if (data.success) {
                // Close the modal
                const bsModal = bootstrap.Modal.getInstance(document.getElementById('createTodoModal'));
                if (bsModal) bsModal.hide();
                
                // Reset the form
                form.reset();
                
                // Add new todo to the table
                if (data.todo) {
                    addNewTodoToTable(data.todo);
                    console.log('Todo added to table');
                }
                
                // Show success message
                showSuccessMessage(data.message || 'Todo created successfully!');
                
                // Refresh stats
                refreshProjectStats();
            } else {
                // Handle errors
                let errorMsg = data.message || 'Failed to create todo';
                if (data.errors) {
                    const errorDetails = Object.values(data.errors).flat();
                    errorMsg = errorDetails.length > 0 ? errorDetails[0] : errorMsg;
                }
                console.error('Error creating todo:', errorMsg);
                alert(errorMsg);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error creating todo: ' + error.message);
        })
        .finally(() => {
            // Restore button state
            if (createTodoBtn) {
                createTodoBtn.innerHTML = originalText;
                createTodoBtn.disabled = false;
            }
        });
    }

    // Add new todo to the table dynamically
    function addNewTodoToTable(todo) {
        const tbody = document.querySelector('#todosTable tbody');
        if (!tbody) return;

        // Format assigned users
        let assignedUsersHtml = 'Not assigned';
        if (todo.assigned_users && todo.assigned_users.length > 0) {
            assignedUsersHtml = todo.assigned_users.map(user => 
                `<span class="badge bg-label-primary me-1 mb-1"><i class="bx bx-user me-1"></i>${escapeHtml(user.name)}</span>`
            ).join('');
        }

        // Format due date
        let dueDateHtml = 'No due date';
        if (todo.due_date) {
            const dueDate = new Date(todo.due_date);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            dueDateHtml = `<span class="small">${dueDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}</span>`;
            if (dueDate < today && todo.status !== 'completed') {
                dueDateHtml += ' <span class="badge bg-label-danger ms-1">Overdue</span>';
            }
        }

        // Format priority badge color
        const priorityColor = todo.priority === 'high' ? 'bg-label-danger' : 
                             (todo.priority === 'medium' ? 'bg-label-warning' : 'bg-label-success');

        // Create new row HTML
        const newRow = document.createElement('tr');
        newRow.setAttribute('data-todo-id', todo.id);
        newRow.setAttribute('data-start-date', todo.start_date || '');
        newRow.setAttribute('data-due-date', todo.due_date ? String(todo.due_date).split('T')[0] : '');
        newRow.innerHTML = `
            <td class="text-center">
                ${buildTodoStatusDisplay(todo.status || 'pending')}
            </td>
            <td>
                <div class="fw-medium ${todo.status === 'completed' ? 'text-decoration-line-through text-muted' : ''}">
                    ${escapeHtml(todo.title)}
                </div>
                ${todo.description ? `<div class="text-muted small text-truncate" style="max-width: 200px;">${escapeHtml(todo.description)}</div>` : ''}
            </td>
            <td class="text-center">
                <span class="badge ${priorityColor}">
                    ${todo.priority.charAt(0).toUpperCase() + todo.priority.slice(1)}
                </span>
            </td>
            <td class="text-center">
                <span class="text-muted small">Not set</span>
            </td>
            <td>
                ${assignedUsersHtml}
            </td>
            <td>
                ${dueDateHtml}
            </td>
            <td class="text-center">
                <span class="fw-medium ${todo.status === 'completed' ? 'text-success' : 'text-muted'}">
                    ${Number(todo.completion_rate || 0).toFixed(2)}%
                </span>
            </td>
            <td class="text-center">
                <span class="fw-medium text-muted">${Number(todo.task_weight || 10).toFixed(2)}</span>
            </td>
            <td class="text-center">
                <span class="badge bg-secondary">0</span>
            </td>
            <td class="text-center">
                <div class="d-flex justify-content-center gap-1">
                    <button onclick="openViewModal(${todo.id}, '${escapeHtmlForJS(todo.title)}', '${escapeHtmlForJS(todo.description || '')}', '${todo.priority}', '${todo.due_date ? todo.due_date.split('T')[0] : ''}', '${todo.status}', '${new Date(todo.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}', '${JSON.stringify(todo.assigned_users.map(u => u.id))}')"
                        class="btn btn-outline-primary btn-sm" title="View">
                        <i class="bx bx-show"></i>
                    </button>
                    <button onclick="openEditModal(${todo.id}, '${escapeHtmlForJS(todo.title)}', '${escapeHtmlForJS(todo.description || '')}', '${todo.priority}', '${todo.due_date ? todo.due_date.split('T')[0] : ''}', ${JSON.stringify(todo.assigned_users.map(u => u.id))}, '${todo.completion_rate || 0}', '${todo.task_weight || 10}', '${todo.project_activity_id || ''}', '${todo.start_date || ''}', '${todo.status || 'pending'}', '${todo.completed_at || todo.completion_date_raw || todo.completed_at_raw || ''}')"
                        class="btn btn-outline-warning btn-sm" title="Edit">
                        <i class="bx bx-edit"></i>
                    </button>
                </div>
            </td>
        `;

        // Insert at the beginning of the table
        tbody.insertBefore(newRow, tbody.firstChild);
    }

    // Toggle todo status function
    function toggleTodoStatus(todoId) {
        console.log('Toggling todo status for:', todoId);
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        fetch(`/todos/${todoId}?_method=PUT`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(r => r.json())
        .then(d => {
            if (d.success) {
                console.log('Todo status toggled successfully');
                location.reload();
            } else {
                alert('Failed to update todo status');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating todo');
        });
    }

    // Helper function to escape HTML in JS strings
    function escapeHtmlForJS(text) {
        if (!text) return '';
        return text
            .replace(/\\/g, '\\\\')
            .replace(/'/g, "\\'")
            .replace(/"/g, '\\"')
            .replace(/\n/g, '\\n')
            .replace(/\r/g, '\\r');
    }

/**
 * Load monthly snapshots with weekly breakdown based on month calendar.
 * Weeks are calculated as: Week 1 (1st-7th), Week 2 (8th-14th), etc.
 */
function loadMonthlySnapshots(month) {
    if (!projectId) {
        alert('Project ID is missing');
        return;
    }

    const snapshotsList = document.getElementById('snapshotsList');
    if (!snapshotsList) return;

    snapshotsList.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-2">Loading monthly snapshots...</p></div>';

    const monthParam = month || new Date().toISOString().slice(0, 7); // YYYY-MM format

    fetch(`/projects/${projectId}/snapshots/monthly?month=${monthParam}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayMonthlySnapshots(data.data);
            } else {
                snapshotsList.innerHTML = '<p class="text-center text-danger py-4">Failed to load monthly snapshots</p>';
            }
        })
        .catch(error => {
            console.error('Error loading monthly snapshots:', error);
            snapshotsList.innerHTML = '<p class="text-center text-danger py-4">Error loading monthly snapshots</p>';
        });
}

/**
 * Display monthly snapshots with weekly breakdown.
 */
function displayMonthlySnapshots(monthlyData) {
    const snapshotsList = document.getElementById('snapshotsList');
    if (!snapshotsList) return;

    if (!monthlyData || !monthlyData.weeks || monthlyData.weeks.length === 0) {
        snapshotsList.innerHTML = '<p class="text-center text-muted py-4">No snapshot data available for this month.</p>';
        return;
    }

    let html = `
        <div class="mb-4">
            <h5 class="card-title">${monthlyData.month_name} - Weekly Breakdown</h5>
            <p class="text-muted">Weeks are calculated based on month calendar (1st-7th = Week 1, 8th-14th = Week 2, etc.)</p>
        </div>
    `;

    monthlyData.weeks.forEach(week => {
        const statusBadgeClass = week.overall_completion >= 80 ? 'bg-success' : 
                                 week.overall_completion >= 50 ? 'bg-warning text-dark' : 'bg-danger';

        html += `
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <strong>${week.week_label}</strong>
                        <span class="text-muted ms-2">${week.start_date} to ${week.end_date}</span>
                    </div>
                    <span class="badge ${statusBadgeClass}">${week.overall_completion}% Complete</span>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-2 col-6">
                            <div class="text-center">
                                <h6 class="mb-0">${week.total_todos}</h6>
                                <small class="text-muted">Total</small>
                            </div>
                        </div>
                        <div class="col-md-2 col-6">
                            <div class="text-center">
                                <span class="badge bg-success">${week.completed_todos}</span>
                                <small class="text-muted d-block">Completed</small>
                            </div>
                        </div>
                        <div class="col-md-2 col-6">
                            <div class="text-center">
                                <span class="badge bg-primary">${week.in_progress_todos}</span>
                                <small class="text-muted d-block">In Progress</small>
                            </div>
                        </div>
                        <div class="col-md-2 col-6">
                            <div class="text-center">
                                <span class="badge bg-warning text-dark">${week.pending_todos}</span>
                                <small class="text-muted d-block">Pending</small>
                            </div>
                        </div>
                        <div class="col-md-2 col-6">
                            <div class="text-center">
                                <span class="badge bg-danger">${week.delayed_todos}</span>
                                <small class="text-muted d-block">Delayed</small>
                            </div>
                        </div>
                        <div class="col-md-2 col-6">
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: ${week.overall_completion}%">
                                    ${week.overall_completion}%
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    ${week.todos.length > 0 ? `
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Title</th>
                                        <th>Status</th>
                                        <th>Progress</th>
                                        <th>Assigned To</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${week.todos.map(todo => `
                                        <tr>
                                            <td>${escapeHtml(todo.title)}</td>
                                            <td>
                                                <span class="badge ${getTodoStatusBadgeClass(todo.status)}">
                                                    ${todo.status_text}
                                                </span>
                                            </td>
                                            <td>${todo.completion_rate.toFixed(2)}%</td>
                                            <td>${escapeHtml(todo.assigned_to) || 'Unassigned'}</td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                    ` : '<p class="text-muted text-center mb-0">No todos for this week.</p>'}
                </div>
            </div>
        `;
    });

    snapshotsList.innerHTML = html;
}

window.loadMonthlySnapshots = loadMonthlySnapshots;
window.displayMonthlySnapshots = displayMonthlySnapshots;

window.handleTodoStatusChange = handleTodoStatusChange;
window.handleSubtaskCheckChange = handleSubtaskCheckChange;
window.toggleAllSubtasks = toggleAllSubtasks;
window.openSnapshotModal = openSnapshotModal;
window.takeWeekSnapshot = takeWeekSnapshot;
window.loadSnapshots = loadSnapshots;
window.toggleSnapshotSelection = toggleSnapshotSelection;
window.compareSelectedSnapshots = compareSelectedSnapshots;
window.viewSnapshotDetails = viewSnapshotDetails;
window.deleteSnapshot = deleteSnapshot;
window.openModal = openModal;
window.closeModal = closeModal;
window.openCreateSubtaskModal = openCreateSubtaskModal;
window.handleCreateSubtaskSubmit = handleCreateSubtaskSubmit;
window.openEditSubtaskModal = openEditSubtaskModal;
window.handleEditSubtaskSubmit = handleEditSubtaskSubmit;
window.deleteSubtask = deleteSubtask;
window.updateCompletionDate = updateCompletionDate;
window.openViewModal = openViewModal;
window.openEditModal = openEditModal;
window.handleEditSubmit = handleEditSubmit;
window.handleCreateSubtaskStatusChange = handleCreateSubtaskStatusChange;
window.handleEditSubtaskStatusChange = handleEditSubtaskStatusChange;
window.handleEditTodoStatusChange = handleEditTodoStatusChange;
window.handleCreateTodoClick = handleCreateTodoClick;
window.handleCreateSubmit = handleCreateSubmit;
window.toggleTodoStatus = toggleTodoStatus;