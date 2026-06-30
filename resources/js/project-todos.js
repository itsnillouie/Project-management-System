// Project Todos JavaScript

document.addEventListener('DOMContentLoaded', function () {
    // Update completion rate inputs based on current status
    updateCompletionRateInputs();
});

// Modal functions
function openModal(modalId) {
    const modal = new bootstrap.Modal(document.getElementById(modalId));
    modal.show();
}

function closeModal(modalId) {
    const modal = bootstrap.Modal.getInstance(document.getElementById(modalId));
    if (modal) {
        modal.hide();
    }
}

// View Modal Functions
function openViewModal(id, title, description, priority, dueDate, status, created, assignedToIds) {
    try {
        console.log('Opening view modal with data:', { id, title, description, priority, dueDate, status, created, assignedToIds });

        document.getElementById('viewTitle').textContent = title;
        document.getElementById('viewDescription').textContent = description || 'No description';
        document.getElementById('viewPriority').textContent = priority.charAt(0).toUpperCase() + priority.slice(1);
        document.getElementById('viewStatus').textContent = status.charAt(0).toUpperCase() + status.slice(1).replace('_', ' ');
        document.getElementById('viewDueDate').textContent = dueDate ? new Date(dueDate).toLocaleDateString() : 'No due date';

        // Find the assigned user names from the users array
        const assignableUsers = window.assignableUsers || [];
        console.log('Assignable users:', assignableUsers);
        console.log('Assigned to IDs:', assignedToIds);

        let assignedUserName = 'Not assigned';

        if (assignableUsers && Array.isArray(assignableUsers) && assignedToIds && assignedToIds.length > 0) {
            // Handle both array and single ID formats for backward compatibility
            const assignedIds = Array.isArray(assignedToIds) ? assignedToIds : [assignedToIds];
            const assignedUsers = assignableUsers.filter(user =>
                user && user.id && assignedIds.includes(parseInt(user.id))
            );

            if (assignedUsers.length > 0) {
                assignedUserName = assignedUsers.map(user => user.name).join(', ');
            }
        }

        document.getElementById('viewAssignedTo').textContent = assignedUserName;
        document.getElementById('viewCreated').textContent = created;

        // Set the todo ID for subtask creation
        document.getElementById('subtask_todo_id').value = id;

        // Load subtasks for this todo
        loadSubtasks(id);

        openModal('viewTodoModal');
    } catch (error) {
        console.error('Error in openViewModal:', error);
        alert('Error opening view modal. Please check console for details.');
    }
}

// Edit Modal Functions
function openEditModal(id, title, description, priority, dueDate, assignedToIds, completionRate, taskWeight, projectActivityId, startDate) {
    document.getElementById('edit_title').value = title;
    document.getElementById('edit_description').value = description || '';
    document.getElementById('edit_start_date').value = startDate || '';
    document.getElementById('edit_due_date').value = dueDate || '';
    document.getElementById('edit_priority').value = priority;
    document.getElementById('edit_project_activity_id').value = projectActivityId || '';

    // Handle multiple assigned users
    const assignedSelect = document.getElementById('edit_assigned_to');
    if (assignedToIds && Array.isArray(assignedToIds)) {
        // Clear previous selections
        Array.from(assignedSelect.options).forEach(option => {
            option.selected = assignedToIds.includes(parseInt(option.value));
        });
    } else if (assignedToIds) {
        // Single user assignment (backward compatibility)
        assignedSelect.value = assignedToIds;
    }

    document.getElementById('edit_completion_rate').value = completionRate || 0;
    document.getElementById('edit_task_weight').value = taskWeight || 10;

    // Update form action
    document.getElementById('editTodoForm').action = `/todos/${id}`;

    openModal('editTodoModal');
}

// Create/Edit Submit Handlers
function handleCreateSubmit(event) {
    event.preventDefault();

    const form = event.target;
    const formData = new FormData(form);

    // Add AJAX header to identify this as an AJAX request
    formData.append('_ajax', '1');

    fetch(form.action, {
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
                // Close the modal
                closeModal('createTodoModal');

                // Reset the form
                form.reset();

                // Add the new todo to the current view
                addNewTodoToList(data.todo);

                // Show success message
                showSuccessMessage(data.message);

                // Update overall project statistics
                updateOverallProjectStats();
            } else {
                console.error('Failed to create todo:', data);
                alert('Failed to create todo. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error creating todo:', error);
            alert('Error creating todo. Please try again.');
        });
}

function handleEditSubmit(event) {
    event.preventDefault();

    const form = event.target;
    const formData = new FormData(form);

    // Add AJAX header to identify this as an AJAX request
    formData.append('_ajax', '1');

    fetch(form.action, {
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
                // Close the modal
                closeModal('editTodoModal');

                // Update the todo in the current view
                updateTodoInCurrentView(data.todo);

                // Show success message
                showSuccessMessage(data.message);

                // Update overall project statistics
                updateOverallProjectStats();
            } else {
                console.error('Failed to update todo:', data);
                alert('Failed to update todo. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error updating todo:', error);
            alert('Error updating todo. Please try again.');
        });
}

// Snapshot Functions
function openSnapshotModal() {
    // Reset form
    document.getElementById('snapshotForm').reset();
    
    // Set default week ending date to next Sunday
    const today = new Date();
    const nextSunday = new Date(today);
    nextSunday.setDate(today.getDate() + (7 - today.getDay()));
    document.getElementById('snapshot_week_ending').value = nextSunday.toISOString().split('T')[0];
    
    // Update snapshot statistics
    updateSnapshotStats();
    
    openModal('snapshotModal');
}

function updateSnapshotStats() {
    // Get current statistics
    const overallCompletion = document.getElementById('overallCompletionRate')?.textContent || '0%';
    const totalTodos = document.querySelectorAll('#todosTable tbody tr').length || 0;
    const completedTodos = document.querySelectorAll('#todosTable tbody tr .badge.bg-success').length || 0;
    const inProgressTodos = document.querySelectorAll('#todosTable tbody tr .badge.bg-primary').length || 0;

    document.getElementById('snapshotOverallCompletion').textContent = overallCompletion;
    
    // Update warning if no changes since last snapshot
    checkSnapshotChanges();
}

function checkSnapshotChanges() {
    // Temporarily disabled due to route error
    console.log('Snapshot check disabled');
    return;
}

function handleSnapshotSubmit(event) {
    event.preventDefault();

    const form = event.target;
    const formData = new FormData(form);

    // Show loading state
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Taking Snapshot...';
    submitBtn.disabled = true;

    fetch('/project-snapshots', {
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
                // Close the modal
                closeModal('snapshotModal');

                // Show success message
                showSuccessMessage(data.message);

                // Reset form
                form.reset();
            } else {
                console.error('Failed to take snapshot:', data);
                alert(data.message || 'Failed to take snapshot. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error taking snapshot:', error);
            alert('Error taking snapshot. Please try again.');
        })
        .finally(() => {
            // Restore button state
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
}

function loadSnapshots() {
    const snapshotsList = document.getElementById('snapshotsList');
    const projectId = document.querySelector('input[name="project_id"]')?.value || window.projectId;
    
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

function displaySnapshots(snapshots) {
    const snapshotsList = document.getElementById('snapshotsList');

    if (snapshots.length === 0) {
        snapshotsList.innerHTML = '<p class="text-center text-muted py-4">No snapshots taken yet. Click "Take Week Snapshot" to create your first snapshot.</p>';
        return;
    }

    const snapshotsHtml = `
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Week Ending</th>
                        <th>Overall Completion</th>
                        <th>Total Todos</th>
                        <th>Completed</th>
                        <th>In Progress</th>
                        <th>Notes</th>
                        <th>Taken By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    ${snapshots.map(snapshot => `
                        <tr>
                            <td>${new Date(snapshot.week_ending).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}</td>
                            <td><span class="badge bg-primary">${snapshot.overall_completion}%</span></td>
                            <td>${snapshot.total_todos}</td>
                            <td><span class="badge bg-success">${snapshot.completed_todos}</span></td>
                            <td><span class="badge bg-warning text-dark">${snapshot.in_progress_todos}</span></td>
                            <td>${snapshot.notes || '-'}</td>
                            <td>${snapshot.created_by_user?.name || 'Unknown'}</td>
                            <td>
                                <button onclick="viewSnapshotDetails(${snapshot.id})" class="btn btn-sm btn-outline-info">
                                    <i class="bx bx-show"></i>
                                </button>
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

    const detailsHtml = `
        <div class="mb-4">
            <div class="row">
                <div class="col-md-6">
                    <div class="card bg-light mb-3">
                        <div class="card-body">
                            <h6 class="card-title">Snapshot Information</h6>
                            <p><strong>Week Ending:</strong> ${new Date(snapshot.week_ending).toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' })}</p>
                            <p><strong>Taken By:</strong> ${snapshot.created_by_user?.name || 'Unknown'}</p>
                            <p><strong>Taken At:</strong> ${new Date(snapshot.created_at).toLocaleString()}</p>
                            ${snapshot.notes ? `<p><strong>Notes:</strong> ${snapshot.notes}</p>` : ''}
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
                        ${snapshot.snapshot_data.todos.map(todo => `
                            <tr>
                                <td>${todo.title}</td>
                                <td><span class="badge ${todo.status === 'completed' ? 'bg-success' : todo.status === 'in_progress' ? 'bg-primary' : 'bg-warning text-dark'}">${todo.status.replace('_', ' ')}</span></td>
                                <td>${todo.completion_rate}%</td>
                                <td>${todo.task_weight}%</td>
                                <td>${(todo.completion_rate * todo.task_weight / 100).toFixed(2)}%</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>

            ${snapshot.snapshot_data.subtasks && snapshot.snapshot_data.subtasks.length > 0 ? `
                <h6 class="mt-4 mb-3">Subtasks at Snapshot Time</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>Subtask</th>
                                <th>Parent Todo</th>
                                <th>Status</th>
                                <th>Completion Rate</th>
                                <th>Task Weight</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${snapshot.snapshot_data.subtasks.map(subtask => `
                                <tr>
                                    <td>${subtask.title}</td>
                                    <td>${subtask.parent_todo}</td>
                                    <td><span class="badge ${subtask.status === 'completed' ? 'bg-success' : subtask.status === 'in_progress' ? 'bg-primary' : 'bg-warning text-dark'}">${subtask.status.replace('_', ' ')}</span></td>
                                    <td>${subtask.completion_rate}%</td>
                                    <td>${subtask.task_weight}%</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            ` : ''}
        </div>
    `;

    detailsContent.innerHTML = detailsHtml;
}

// Completion Modal Functions
let completionTimeout;

function openCompletionModal(todoId, statusColor, taskTitle) {
    document.getElementById('completion_todo_id').value = todoId;
    document.getElementById('completionTaskTitle').textContent = taskTitle;

    // Find the status button and add visual feedback
    const statusButton = document.querySelector(`button[onclick*="openCompletionModal(${todoId}"]`);
    if (statusButton) {
        statusButton.classList.add('animate-pulse', 'ring-2', 'ring-blue-400');
        statusButton.textContent = 'Completing...';
    }

    // Reset form
    document.getElementById('completionForm').reset();

    // Set a timeout to automatically revert status if user doesn't complete
    completionTimeout = setTimeout(() => {
        if (document.getElementById('completionModal').classList.contains('show')) {
            closeCompletionModal();
            alert('Completion modal timed out. Status reverted to "In Progress".');
        }
    }, 300000); // 5 minutes

    openModal('completionModal');
}

function closeCompletionModal() {
    // Clear the timeout when closing the modal
    if (completionTimeout) {
        clearTimeout(completionTimeout);
        completionTimeout = null;
    }

    // Restore the original status button state
    const statusButton = document.querySelector('button.animate-pulse');
    if (statusButton) {
        statusButton.classList.remove('animate-pulse', 'ring-2', 'ring-blue-400');
        statusButton.textContent = 'In Progress';
    }

    closeModal('completionModal');
}

function handleCompletionSubmit(event) {
    event.preventDefault();

    const form = event.target;

    // Validate image file if present
    if (!validateFormWithImage(form)) {
        return false;
    }

    const formData = new FormData(form);
    const todoId = document.getElementById('completion_todo_id').value;

    // Add the status and form action
    formData.append('status', 'completed');
    formData.append('_method', 'PUT');

    // Check if remarks are provided (required)
    const remarks = formData.get('remarks');
    if (!remarks || remarks.trim() === '') {
        alert('Please provide completion remarks before marking as complete.');
        return;
    }

    // Submit the form data
    fetch(`/todos/${todoId}/toggle`, {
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
                // Clear timeout and close modal
                if (completionTimeout) {
                    clearTimeout(completionTimeout);
                    completionTimeout = null;
                }

                // Restore button state before closing
                const statusButton = document.querySelector('button.animate-pulse');
                if (statusButton) {
                    statusButton.classList.remove('animate-pulse', 'ring-2', 'ring-blue-400');
                }

                // Close modal
                closeCompletionModal();

                // Show success message
                if (data.message) {
                    showSuccessMessage(data.message);
                }

                // Update the UI dynamically
                updateTodoStatusInList(todoId, 'completed', remarks, data.todo?.completion_image);

                // Clear any image errors after successful submission
                clearImageErrors();
            } else {
                console.error('Completion failed:', data);

                // Handle validation errors specifically
                if (data.errors && data.errors.completion_image) {
                    showImageError(data.errors.completion_image[0]);
                } else {
                    alert('Failed to complete task. Please try again.');
                }
            }
        })
        .catch(error => {
            console.error('Error completing task:', error);
            alert('Error completing task. Please try again.');
        });
}

// Subtask Management Functions
function loadSubtasks(todoId) {
    console.log('Loading subtasks for todo:', todoId);
    fetch(`/todos/${todoId}/subtasks`)
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Subtasks data:', data);
            if (data.success) {
                displaySubtasks(data.subtasks);
            } else {
                console.error('Subtask loading failed:', data);
                document.getElementById('subtasksList').innerHTML = '<p class="text-gray-500">Failed to load subtasks</p>';
            }
        })
        .catch(error => {
            console.error('Error loading subtasks:', error);
            document.getElementById('subtasksList').innerHTML = '<p class="text-gray-500">Error loading subtasks</p>';
        });
}

function displaySubtasks(subtasks) {
    const subtasksList = document.getElementById('subtasksList');

    if (subtasks.length === 0) {
        subtasksList.innerHTML = '<p class="text-gray-500 text-center py-4">No subtasks yet. Create one to get started!</p>';
        return;
    }

    const subtasksHtml = subtasks.map(subtask => `
        <div class="border border-gray-200 rounded-lg p-4 bg-white shadow-sm">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center space-x-2 mb-2">
                        <h4 class="font-medium text-gray-900">${subtask.title}</h4>
                        <span class="${getPriorityColor(subtask.priority)}">${subtask.priority}</span>
                        <span class="${getStatusColor(subtask.status)}">${subtask.status.replace('_', ' ')}</span>
                    </div>
                    ${subtask.description ? `<p class="text-sm text-gray-600 mb-2">${subtask.description}</p>` : ''}
                    <div class="flex items-center space-x-4 text-xs text-gray-500">
                        ${subtask.due_date ? `<span>Due: ${new Date(subtask.due_date).toLocaleDateString()}</span>` : ''}
                        <span>Assigned: ${subtask.assigned_user ? subtask.assigned_user.name : 'Unassigned'}</span>
                        <span>Created by: ${subtask.created_by_user ? subtask.created_by_user.name : 'Unknown'}</span>
                    </div>
                </div>
                <div class="flex space-x-2 ml-4">
                    <button onclick="openEditSubtaskModal(${subtask.id}, '${subtask.title}', '${subtask.description || ''}', '${subtask.priority}', '${subtask.due_date || ''}', '${subtask.status}', '${subtask.assigned_to || ''}', '${subtask.completion_rate || 0}', '${subtask.task_weight || 5}')" class="text-yellow-600 hover:text-yellow-900 text-sm">Edit</button>
                    <button onclick="deleteSubtask(${subtask.id})" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                </div>
            </div>
        </div>
    `).join('');

    subtasksList.innerHTML = subtasksHtml;
}

function getPriorityColor(priority) {
    switch (priority) {
        case 'high': return 'badge bg-danger text-white';
        case 'medium': return 'badge bg-warning text-dark';
        case 'low': return 'badge bg-success text-white';
        default: return 'badge bg-secondary text-white';
    }
}

function getStatusColor(status) {
    switch (status) {
        case 'completed': return 'badge bg-success text-white';
        case 'in_progress': return 'badge bg-primary text-white';
        case 'pending': return 'badge bg-warning text-dark';
        default: return 'badge bg-secondary text-white';
    }
}

function openCreateSubtaskModal() {
    // Reset form
    document.getElementById('createSubtaskForm').reset();
    document.getElementById('subtask_todo_id').value = document.getElementById('subtask_todo_id').value;
    openModal('createSubtaskModal');
}

function openViewSubtaskModal(id, title, description, priority, dueDate, status, assignedToIds, createdBy) {
    try {
        console.log('Opening view subtask modal with data:', { id, title, description, priority, dueDate, status, assignedToIds, createdBy });

        document.getElementById('viewSubtaskTitle').textContent = title;
        document.getElementById('viewSubtaskDescription').textContent = description || 'No description';
        document.getElementById('viewSubtaskPriority').textContent = priority.charAt(0).toUpperCase() + priority.slice(1);
        document.getElementById('viewSubtaskStatus').textContent = status.charAt(0).toUpperCase() + status.slice(1).replace('_', ' ');
        document.getElementById('viewSubtaskDueDate').textContent = dueDate ? new Date(dueDate).toLocaleDateString() : 'No due date';

        // Find the assigned user names from the users array
        const assignableUsers = window.assignableUsers || [];
        let assignedUserName = 'Not assigned';

        if (assignableUsers && Array.isArray(assignableUsers) && assignedToIds && assignedToIds.length > 0) {
            // Handle both array and single ID formats for backward compatibility
            const assignedIds = Array.isArray(assignedToIds) ? assignedToIds : [assignedToIds];
            const assignedUsers = assignableUsers.filter(user =>
                user && user.id && assignedIds.includes(parseInt(user.id))
            );

            if (assignedUsers.length > 0) {
                assignedUserName = assignedUsers.map(user => user.name).join(', ');
            }
        }

        document.getElementById('viewSubtaskAssignedTo').textContent = assignedUserName;

        // Find the created by user name
        let createdByUserName = 'Unknown';
        if (assignableUsers && Array.isArray(assignableUsers) && createdBy && createdBy !== '') {
            const createdByUser = assignableUsers.find(user => user && user.id && user.id.toString() === createdBy.toString());
            if (createdByUser && createdByUser.name) {
                createdByUserName = createdByUser.name;
            }
        }

        document.getElementById('viewSubtaskCreatedBy').textContent = createdByUserName;

        // Get parent todo information
        fetch(`/subtasks/${id}/todo`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.todo) {
                    document.getElementById('viewSubtaskParentTodo').textContent = data.todo.title;
                } else {
                    document.getElementById('viewSubtaskParentTodo').textContent = 'Unknown';
                }
            })
            .catch(error => {
                console.error('Error loading parent todo:', error);
                document.getElementById('viewSubtaskParentTodo').textContent = 'Error loading';
            });

        openModal('viewSubtaskModal');
    } catch (error) {
        console.error('Error in openViewSubtaskModal:', error);
        alert('Error opening view subtask modal. Please check console for details.');
    }
}

function openEditSubtaskModal(id, title, description, priority, dueDate, status, assignedToIds, completionRate, taskWeight) {
    document.getElementById('edit_subtask_id').value = id;
    document.getElementById('edit_subtask_title').value = title;
    document.getElementById('edit_subtask_description').value = description;
    document.getElementById('edit_subtask_priority').value = priority;
    document.getElementById('edit_subtask_due_date').value = dueDate;
    document.getElementById('edit_subtask_status').value = status;

    // Handle multiple assigned users
    const assignedSelect = document.getElementById('edit_subtask_assigned_to');
    if (assignedToIds && Array.isArray(assignedToIds)) {
        // Clear previous selections
        Array.from(assignedSelect.options).forEach(option => {
            option.selected = assignedToIds.includes(parseInt(option.value));
        });
    } else if (assignedToIds) {
        // Single user assignment
        assignedSelect.value = assignedToIds;
    }

    document.getElementById('edit_subtask_completion_rate').value = completionRate || 0;
    document.getElementById('edit_subtask_task_weight').value = taskWeight || 5;

    // Update form action
    document.getElementById('editSubtaskForm').action = `/subtasks/${id}`;

    openModal('editSubtaskModal');
}

function deleteSubtask(subtaskId) {
    if (confirm('Are you sure you want to delete this subtask?')) {
        fetch(`/subtasks/${subtaskId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    if (data.message) {
                        showSuccessMessage(data.message);
                    } else {
                        showSuccessMessage('Subtask deleted successfully');
                    }

                    // Reload subtasks
                    const todoId = document.getElementById('subtask_todo_id').value;
                    loadSubtasks(todoId);
                }
            })
            .catch(error => {
                console.error('Error deleting subtask:', error);
            });
    }
}

// Form submission handlers for subtasks
document.addEventListener('DOMContentLoaded', function() {
    const createSubtaskForm = document.getElementById('createSubtaskForm');
    if (createSubtaskForm) {
        createSubtaskForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch('/subtasks', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Show success message
                        if (data.message) {
                            showSuccessMessage(data.message);
                        } else {
                            showSuccessMessage('Subtask created successfully');
                        }

                        closeModal('createSubtaskModal');
                        // Reload subtasks
                        const todoId = document.getElementById('subtask_todo_id').value;
                        loadSubtasks(todoId);
                        // Reset form
                        this.reset();

                        // Update overall project statistics
                        updateOverallProjectStats();
                    } else {
                        console.error('Error creating subtask:', data);
                        alert('Failed to create subtask. Please try again.');
                    }
                })
                .catch(error => {
                    console.error('Error creating subtask:', error);
                    alert('Error creating subtask. Please try again.');
                });
        });
    }

    const editSubtaskForm = document.getElementById('editSubtaskForm');
    if (editSubtaskForm) {
        editSubtaskForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const form = this;

            // Validate image file if present
            if (!validateFormWithImage(form)) {
                return false;
            }

            const formData = new FormData(this);
            const subtaskId = document.getElementById('edit_subtask_id').value;

            fetch(`/subtasks/${subtaskId}`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Show success message
                        if (data.message) {
                            showSuccessMessage(data.message);
                        } else {
                            showSuccessMessage('Subtask updated successfully');
                        }

                        closeModal('editSubtaskModal');
                        // Reload subtasks
                        const todoId = document.getElementById('subtask_todo_id').value;
                        loadSubtasks(todoId);

                        // Clear any image errors after successful submission
                        clearImageErrors();

                        // Update overall project statistics
                        updateOverallProjectStats();
                    } else {
                        console.error('Subtask update failed:', data);

                        // Handle validation errors specifically
                        if (data.errors && data.errors.completion_image) {
                            showImageError(data.errors.completion_image[0]);
                        } else {
                            alert('Failed to update subtask. Please try again.');
                        }
                    }
                })
                .catch(error => {
                    console.error('Error updating subtask:', error);
                    alert('Error updating subtask. Please try again.');
                });
        });
    }
});

// Update completion rate for todos or subtasks
function updateCompletionRate(id, value, type, event) {
    // Check if the value is valid
    if (value < 0 || value > 100) {
        alert('Completion rate must be between 0 and 100');
        event.target.value = event.target.defaultValue; // Reset to original value
        return;
    }

    const url = type === 'subtask' ? `/subtasks/${id}` : `/todos/${id}`;
    const method = 'POST';

    // Get the current row data to send all required fields
    const row = event.target.closest('tr');
    const titleElement = row.querySelector('td:nth-child(2) .fw-medium');
    const priorityElement = row.querySelector('td:nth-child(3) .badge');

    if (!titleElement || !priorityElement) {
        console.error('Could not find title or priority elements');
        alert('Error: Could not find required data. Please refresh the page and try again.');
        return;
    }

    const title = titleElement.textContent.trim();
    const priority = priorityElement.textContent.trim().toLowerCase();

    const formData = new FormData();
    formData.append('_method', 'PUT');
    formData.append('title', title);
    formData.append('priority', priority);
    formData.append('completion_rate', value);

    fetch(url, {
        method: method,
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Show success message
                if (data.message) {
                    showSuccessMessage(data.message);
                } else {
                    showSuccessMessage('Completion rate updated successfully');
                }
                // Update the UI dynamically
                updateCompletionRateInUI(id, value, type, event);
            } else {
                console.error('Failed to update completion rate:', data);
                alert(`Failed to update completion rate: ${data.message || 'Unknown error'}`);
                // Reset input to original value
                event.target.value = event.target.defaultValue;
            }
        })
        .catch(error => {
            console.error('Error updating completion rate:', error);
            alert(`Error updating completion rate: ${error.message}`);
            // Reset input to original value
            event.target.value = event.target.defaultValue;
        });
}

// Update task weight for todos or subtasks
function updateTaskWeight(id, value, type, event) {
    const url = type === 'subtask' ? `/subtasks/${id}` : `/todos/${id}`;
    const method = 'POST';

    // Get the current row data to send all required fields
    const row = event.target.closest('tr');
    const title = row.querySelector('td:nth-child(2) .fw-medium').textContent.trim();
    const priority = row.querySelector('td:nth-child(3) .badge').textContent.trim().toLowerCase();

    const formData = new FormData();
    formData.append('_method', 'PUT');
    formData.append('title', title);
    formData.append('priority', priority);
    formData.append('task_weight', value);

    fetch(url, {
        method: method,
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message
                if (data.message) {
                    showSuccessMessage(data.message);
                } else {
                    showSuccessMessage('Task weight updated successfully');
                }
                // Update the UI dynamically
                updateTaskWeightInUI(id, value, type, event);
            } else {
                console.error('Failed to update task weight:', data);
                alert('Failed to update task weight. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error updating task weight:', error);
            alert('Error updating task weight. Please try again.');
        });
}

// Helper function to disable completion rate inputs based on status
function updateCompletionRateInputs() {
    // Find all completion rate inputs in the table
    const completionRateInputs = document.querySelectorAll('input[onchange*="updateCompletionRate"]');

    completionRateInputs.forEach(input => {
        const row = input.closest('tr');
        const statusCell = row.querySelector('td:first-child');

        if (statusCell) {
            const statusText = statusCell.textContent.trim().toLowerCase();

            if (statusText.includes('completed') || statusText.includes('pending')) {
                input.disabled = true;
                input.style.backgroundColor = '#f3f4f6';
                input.style.cursor = 'not-allowed';
                input.title = 'Completion rate cannot be edited in this status';
            } else {
                input.disabled = false;
                input.style.backgroundColor = 'white';
                input.style.cursor = 'text';
                input.title = 'Edit completion rate';
            }
        }
    });
}

// Helper function to update todo status in List View
function updateTodoStatusInList(todoId, newStatus, remarks, completionImage) {
    // Find the todo row in the list view
    const todoRow = document.querySelector(`tr[data-todo-id="${todoId}"]`);
    if (!todoRow) return;

    // Update the status cell
    const statusCell = todoRow.querySelector('td:first-child');
    if (statusCell) {
        let statusHtml = '';
        if (newStatus === 'completed') {
            statusHtml = `
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    Complete
                </span>
            `;
        } else if (newStatus === 'in_progress') {
            statusHtml = `
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                    In Progress
                </span>
            `;
        } else {
            statusHtml = `
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                    Pending
                </span>
            `;
        }
        statusCell.innerHTML = statusHtml;
    }

    // Update the completion data column
    const completionDataCell = todoRow.querySelector('td:nth-child(8)');
    if (completionDataCell && newStatus === 'completed') {
        let completionHtml = '';
        if (remarks) {
            completionHtml += `<div class="mb-1">
                <span class="text-xs font-medium text-green-700">📝</span>
                <p class="text-xs text-green-600 truncate" title="${remarks}">${remarks.length > 30 ? remarks.substring(0, 30) + '...' : remarks}</p>
            </div>`;
        }
        if (completionImage) {
            completionHtml += `<div>
                <span class="text-xs font-medium text-green-700">📷</span>
                <img src="/storage/completion_images/${completionImage}" 
                     alt="Evidence" 
                     class="w-24 h-24 object-cover rounded border border-green-300 cursor-pointer mt-1"
                     onclick="openImageModal('/storage/completion_images/${completionImage}')">
            </div>`;
        }
        completionDataCell.innerHTML = completionHtml;
    } else if (completionDataCell && newStatus !== 'completed') {
        // Clear completion data when status is not completed
        completionDataCell.innerHTML = '<span class="text-gray-400 text-xs">-</span>';
    }

    // Update the status button
    const statusButton = todoRow.querySelector('button[onclick*="openCompletionModal"]');
    if (statusButton) {
        if (newStatus === 'completed') {
            statusButton.style.display = 'none';
        } else {
            statusButton.style.display = 'inline-flex';
        }
    }

    // Update the actions column
    const actionsCell = todoRow.querySelector('td:last-child');
    if (actionsCell) {
        const title = todoRow.querySelector('td:nth-child(2) .text-sm.font-medium')?.textContent.trim() || 'Untitled';
        const description = todoRow.querySelector('td:nth-child(2) .text-sm.text-gray-500')?.textContent.trim() || '';
        const priority = todoRow.querySelector('td:nth-child(3) span')?.textContent.trim().toLowerCase() || 'medium';
        const dueDate = todoRow.querySelector('td:nth-child(5)')?.textContent.trim() || '';
        const createdAt = todoRow.querySelector('td:nth-child(9)')?.textContent.trim() || '';

        let actionsHtml = `
            <div class="d-flex justify-content-center gap-1">
                <button onclick="openViewModal(${todoId}, '${title.replace(/'/g, "\\'")}', '${description.replace(/'/g, "\\'")}', '${priority}', '${dueDate === 'No due date' ? '' : dueDate}', '${newStatus}', '${createdAt}', '[]')" class="btn btn-outline-primary btn-sm" title="View">
                    <i class="bx bx-show"></i>
                </button>
        `;

        if (newStatus !== 'completed') {
            actionsHtml += `
                <button onclick="openEditModal(${todoId})" class="btn btn-outline-warning btn-sm" title="Edit">
                    <i class="bx bx-edit"></i>
                </button>
                <button onclick="deleteTodo(${todoId})" class="btn btn-outline-danger btn-sm" title="Delete">
                    <i class="bx bx-trash"></i>
                </button>
            `;
        }

        actionsHtml += '</div>';
        actionsCell.innerHTML = actionsHtml;
    }
}

// Helper function to update completion rate in UI
function updateCompletionRateInUI(id, value, type, event) {
    const input = event.target;
    const row = input.closest('tr');

    if (row) {
        // Update the input value
        input.value = value;
        console.log(`${type} completion rate updated to ${value}%`);

        // Update overall project statistics
        updateOverallProjectStats();
    }
}

// Helper function to update task weight in UI
function updateTaskWeightInUI(id, value, type, event) {
    const input = event.target;
    const row = input.closest('tr');

    if (row) {
        // Update the input value
        input.value = value;
        console.log(`${type} task weight updated to ${value}%`);

        // Update overall project statistics
        updateOverallProjectStats();
    }
}

// Image modal functionality
function openImageModal(imageSrc) {
    // Create modal if it doesn't exist
    let imageModal = document.getElementById('imageModal');
    if (!imageModal) {
        imageModal = document.createElement('div');
        imageModal.id = 'imageModal';
        imageModal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
        imageModal.innerHTML = `
            <div class="bg-white p-4 rounded-lg max-w-lg max-h-lg overflow-auto">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Completion Image</h3>
                    <button onclick="closeImageModal()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
                </div>
                <img src="${imageSrc}" alt="Completion Image" class="w-full h-auto object-contain">
            </div>
        `;
        document.body.appendChild(imageModal);
    } else {
        const img = imageModal.querySelector('img');
        img.src = imageSrc;
        imageModal.style.display = 'flex';
    }
}

function closeImageModal() {
    const imageModal = document.getElementById('imageModal');
    if (imageModal) {
        imageModal.style.display = 'none';
    }
}

// Close image modal when clicking outside
document.addEventListener('click', function (event) {
    const imageModal = document.getElementById('imageModal');
    if (imageModal && event.target === imageModal) {
        closeImageModal();
    }
});

// Helper function to add new todo to the list view
function addNewTodoToList(todo) {
    try {
        addNewTodoToListView(todo);
    } catch (error) {
        // Fallback: refresh the page to show the new todo if JavaScript fails
        window.location.reload();
    }
}

// Helper function to add new todo to List View
function addNewTodoToListView(todo) {
    // Try multiple selectors to find the table body
    let tbody = document.querySelector('#projectTodosCard tbody');
    if (!tbody) {
        tbody = document.querySelector('#projectTodosCard table tbody');
    }
    if (!tbody) {
        tbody = document.querySelector('.overflow-x-auto table tbody');
    }
    if (!tbody) {
        // Fallback: refresh the page to show the new todo
        window.location.reload();
        return;
    }

    // Create the new row HTML
    const newRow = createTodoRowHTML(todo);

    // Insert at the beginning of the table
    tbody.insertAdjacentHTML('afterbegin', newRow);

    // Update completion rate inputs
    updateCompletionRateInputs();
}

// Helper function to create todo row HTML for List View
function createTodoRowHTML(todo) {
    // Ensure required properties exist with fallbacks
    const status = todo.status || 'pending';
    const priority = todo.priority || 'medium';
    const title = todo.title || 'Untitled';
    const description = todo.description || '';
    const dueDate = todo.due_date ? new Date(todo.due_date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : 'No due date';
    const createdAt = todo.created_at ? new Date(todo.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : '';
    const completionRate = todo.completion_rate || 0;
    const taskWeight = todo.task_weight || 10;

    const statusColor = getStatusColor(status);
    const statusText = getStatusText(status);
    const priorityColor = getPriorityColor(priority);

    // Handle assigned users
    let assignedUsers = 'Not assigned';
    if (todo.assigned_users && Array.isArray(todo.assigned_users) && todo.assigned_users.length > 0) {
        assignedUsers = todo.assigned_users.map(user =>
            `<div class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mb-1 mr-1">👤 ${user.name}</div>`
        ).join('');
    } else if (todo.assignedUsers && Array.isArray(todo.assignedUsers) && todo.assignedUsers.length > 0) {
        assignedUsers = todo.assignedUsers.map(user =>
            `<div class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mb-1 mr-1">👤 ${user.name}</div>`
        ).join('');
    }

    return `
        <tr class="hover:bg-gray-50" data-todo-id="${todo.id}">
            <td class="px-6 py-4 whitespace-nowrap">
                ${status === 'in_progress' ?
        `<button onclick="openCompletionModal(${todo.id}, '${statusColor}', '${title.replace(/'/g, "\\'")}')" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${statusColor}">${statusText}</button>` :
        `<form action="/todos/${todo.id}/toggle" method="POST" class="inline"><input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').getAttribute('content')}"><input type="hidden" name="_method" value="PUT"><button type="submit" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${statusColor}">${statusText}</button></form>`
    }
            </td>
            <td class="px-6 py-4">
                <div class="text-sm font-medium text-gray-900 ${status === 'completed' ? 'line-through text-gray-500' : ''}">${title}</div>
                ${description ? `<div class="text-sm text-gray-500 truncate max-w-xs">${description}</div>` : ''}
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${priorityColor}">${priority.charAt(0).toUpperCase() + priority.slice(1)}</span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${assignedUsers}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${dueDate}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                <span class="text-sm font-medium ${status === 'completed' ? 'text-green-600' : 'text-gray-500'}">${status === 'completed' ? '100' : completionRate}%</span>
                ${status === 'completed' ? '<span class="text-xs text-green-500 ml-1">(Auto)</span>' : ''}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${taskWeight}%</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                ${todo.status === 'completed' && (todo.remarks || todo.completion_image) ?
        `<div class="max-w-xs">
            ${todo.remarks ?
            `<div class="mb-1">
                <span class="text-xs font-medium text-green-700">📝</span>
                <p class="text-xs text-green-600 truncate" title="${todo.remarks}">${todo.remarks.length > 30 ? todo.remarks.substring(0, 30) + '...' : todo.remarks}</p>
            </div>` : ''
        }
            ${todo.completion_image ?
            `<div>
                <span class="text-xs font-medium text-green-700">📷</span>
                <img src="/storage/completion_images/${todo.completion_image}" alt="Evidence" class="w-24 h-24 object-cover rounded border border-green-300 cursor-pointer mt-1" onclick="openImageModal('/storage/completion_images/${todo.completion_image}')">
            </div>` : ''
        }
        </div>` :
        '<span class="text-gray-400 text-xs">-</span>'
    }
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${createdAt}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                <div class="flex space-x-2">
                    <div class="d-flex justify-content-center gap-1">
                        <button onclick="openViewModal(${todo.id}, '${title.replace(/'/g, "\\'")}', '${description.replace(/'/g, "\\'")}', '${priority}', '${dueDate === 'No due date' ? '' : dueDate}', '${status}', '${createdAt}', '${JSON.stringify(todo.assignedUsers ? todo.assignedUsers.map(u => u.id) : [])}')" class="btn btn-outline-primary btn-sm" title="View">
                            <i class="bx bx-show"></i>
                        </button>
                        <button onclick="openEditModal(${todo.id})" class="btn btn-outline-warning btn-sm" title="Edit">
                            <i class="bx bx-edit"></i>
                        </button>
                        <button onclick="deleteTodo(${todo.id})" class="btn btn-outline-danger btn-sm" title="Delete">
                            <i class="bx bx-trash"></i>
                        </button>
                    </div>
                </div>
            </td>
        </tr>
    `;
}

// Helper function to get status color
function getStatusColor(status) {
    switch (status) {
        case 'completed': return 'badge bg-success text-white';
        case 'in_progress': return 'badge bg-primary text-white';
        default: return 'badge bg-warning text-dark';
    }
}

// Helper function to get status text
function getStatusText(status) {
    switch (status) {
        case 'completed': return 'Complete';
        case 'in_progress': return 'In Progress';
        default: return 'Pending';
    }
}

// Helper function to get priority color
function getPriorityColor(priority) {
    switch (priority) {
        case 'high': return 'badge bg-danger text-white';
        case 'medium': return 'badge bg-warning text-dark';
        default: return 'badge bg-success text-white';
    }
}

// Helper function to show success message
function showSuccessMessage(message) {
    // Create a temporary success message
    const successDiv = document.createElement('div');
    successDiv.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50';
    successDiv.textContent = message;

    document.body.appendChild(successDiv);

    // Remove after 3 seconds
    setTimeout(() => {
        if (successDiv.parentNode) {
            successDiv.parentNode.removeChild(successDiv);
        }
    }, 3000);
}

// Helper function to update todo in the list view
function updateTodoInCurrentView(todo) {
    updateTodoInListView(todo);
}

// Helper function to update todo in List View
function updateTodoInListView(todo) {
    const todoRow = document.querySelector(`tr[data-todo-id="${todo.id}"]`);
    if (!todoRow) return;

    // Update title
    const titleCell = todoRow.querySelector('td:nth-child(2) .text-sm.font-medium');
    if (titleCell) {
        titleCell.textContent = todo.title;
        if (todo.status === 'completed') {
            titleCell.classList.add('line-through', 'text-gray-500');
        } else {
            titleCell.classList.remove('line-through', 'text-gray-500');
        }
    }

    // Update description
    const descriptionCell = todoRow.querySelector('td:nth-child(2) .text-sm.text-gray-500');
    if (descriptionCell) {
        if (todo.description) {
            descriptionCell.textContent = todo.description;
            descriptionCell.style.display = 'block';
        } else {
            descriptionCell.style.display = 'none';
        }
    }

    // Update priority
    const priorityCell = todoRow.querySelector('td:nth-child(3) span');
    if (priorityCell) {
        priorityCell.textContent = todo.priority.charAt(0).toUpperCase() + todo.priority.slice(1);
        priorityCell.className = `${getPriorityColor(todo.priority)}`;
    }

    // Update assigned users
    const assignedCell = todoRow.querySelector('td:nth-child(4)');
    if (assignedCell) {
        if (todo.assigned_users && todo.assigned_users.length > 0) {
            assignedCell.innerHTML = todo.assigned_users.map(user =>
                `<div class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mb-1 mr-1">👤 ${user.name}</div>`
            ).join('');
        } else if (todo.assignedUsers && todo.assignedUsers.length > 0) {
            assignedCell.innerHTML = todo.assignedUsers.map(user =>
                `<div class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mb-1 mr-1">👤 ${user.name}</div>`
            ).join('');
        } else {
            assignedCell.textContent = 'Not assigned';
        }
    }

    // Update due date
    const dueDateCell = todoRow.querySelector('td:nth-child(5)');
    if (dueDateCell) {
        if (todo.due_date) {
            const dueDate = new Date(todo.due_date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
            dueDateCell.innerHTML = dueDate;
            if (new Date(todo.due_date) < new Date() && todo.status !== 'completed') {
                dueDateCell.innerHTML += '<span class="ml-2 text-red-500 text-xs">Overdue</span>';
            }
        } else {
            dueDateCell.textContent = 'No due date';
        }
    }

    // Update completion rate
    const completionCell = todoRow.querySelector('td:nth-child(6)');
    if (completionCell) {
        completionCell.innerHTML = `<span class="text-sm font-medium ${todo.status === 'completed' ? 'text-green-600' : 'text-gray-500'}">${todo.completion_rate || 0}%</span>`;
        if (todo.status === 'completed') {
            completionCell.innerHTML += '<span class="text-xs text-green-500 ml-1">(Auto)</span>';
        }
    }

    // Update task weight
    const weightCell = todoRow.querySelector('td:nth-child(7)');
    if (weightCell) {
        weightCell.textContent = `${todo.task_weight || 10}%`;
    }
}

// Image validation functions
function validateImageFile(file) {
    const maxSize = 2 * 1024 * 1024; // 2MB in bytes
    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];

    // Check file size
    if (file.size > maxSize) {
        showImageError('File size must be less than 2MB. Current size: ' + formatFileSize(file.size));
        return false;
    }

    // Check file type
    if (!allowedTypes.includes(file.type)) {
        showImageError('Only JPEG, PNG, JPG, and GIF files are allowed. Current type: ' + file.type);
        return false;
    }

    // Check file extension
    const fileName = file.name.toLowerCase();
    const allowedExtensions = ['.jpg', '.jpeg', '.png', '.gif'];
    const hasValidExtension = allowedExtensions.some(ext => fileName.endsWith(ext));

    if (!hasValidExtension) {
        showImageError('File must have a valid extension (.jpg, .jpeg, .png, .gif)');
        return false;
    }

    return true;
}

function showImageError(message) {
    // Remove any existing error messages
    const existingError = document.querySelector('.image-error-message');
    if (existingError) {
        existingError.remove();
    }

    // Create error message element
    const errorDiv = document.createElement('div');
    errorDiv.className = 'image-error-message mt-2 p-2 bg-red-50 border border-red-200 rounded text-red-700 text-xs';
    errorDiv.innerHTML = `
        <div class="flex items-center">
            <svg class="w-4 h-4 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>${message}</span>
        </div>
    `;

    // Find the file input that triggered this error
    const fileInputs = document.querySelectorAll('input[type="file"][name="completion_image"]');
    fileInputs.forEach(input => {
        if (input.files.length > 0) {
            // Insert error message after the file input
            input.parentNode.insertBefore(errorDiv, input.nextSibling);
            // Clear the file input
            input.value = '';
            return;
        }
    });
}

function clearImageErrors() {
    const existingErrors = document.querySelectorAll('.image-error-message');
    existingErrors.forEach(error => error.remove());
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

// Enhanced form submission with image validation
function validateFormWithImage(formElement) {
    const fileInput = formElement.querySelector('input[type="file"][name="completion_image"]');
    if (fileInput && fileInput.files.length > 0) {
        const file = fileInput.files[0];
        console.log('Validating image file:', file.name, file.size);
        if (!validateImageFile(file)) {
            console.log('Image validation failed');
            return false;
        }
        console.log('Image validation passed');
    }
    console.log('No image file to validate');
    return true;
}

// Task weight validation function
function validateTaskWeight(value) {
    const taskWeightInput = document.getElementById('task_weight');
    const taskWeightInfo = document.getElementById('taskWeightInfo');
    const taskWeightError = document.getElementById('taskWeightError');

    // Get current total weight from the info text
    const infoText = taskWeightInfo.textContent;
    const currentTotalMatch = infoText.match(/Current total: ([\d.]+)%/);
    const currentTotal = currentTotalMatch ? parseFloat(currentTotalMatch[1]) : 0;

    const requestedWeight = parseFloat(value) || 0;
    const newTotal = currentTotal + requestedWeight;

    // Hide any previous error
    taskWeightError.classList.add('hidden');

    if (newTotal > 100) {
        const remainingWeight = 100 - currentTotal;
        taskWeightError.textContent = `Total task weight would exceed 100%. Current total: ${currentTotal}%, Remaining: ${remainingWeight}%, Requested: ${requestedWeight}%`;
        taskWeightError.classList.remove('hidden');
        taskWeightInput.classList.add('border-red-500');
        return false;
    } else {
        taskWeightInput.classList.remove('border-red-500');
        return true;
    }
}

// Subtask weight validation function
function validateSubtaskTaskWeight(value) {
    const subtaskTaskWeightInput = document.getElementById('subtask_task_weight');
    const subtaskTaskWeightInfo = document.getElementById('subtaskTaskWeightInfo');
    const subtaskTaskWeightError = document.getElementById('subtaskTaskWeightError');

    // Get current subtask total weight from the info text
    const infoText = subtaskTaskWeightInfo.textContent;
    const currentSubtaskTotalMatch = infoText.match(/Current subtask total: ([\d.]+)%/);
    const currentSubtaskTotal = currentSubtaskTotalMatch ? parseFloat(currentSubtaskTotalMatch[1]) : 0;

    const requestedWeight = parseFloat(value) || 0;
    const newTotal = currentSubtaskTotal + requestedWeight;

    // Hide any previous error
    subtaskTaskWeightError.classList.add('hidden');

    if (newTotal > 100) {
        const remainingWeight = 100 - currentSubtaskTotal;
        subtaskTaskWeightError.textContent = `Total subtask weight would exceed 100%. Current subtask total: ${currentSubtaskTotal}%, Remaining: ${remainingWeight}%, Requested: ${requestedWeight}%`;
        subtaskTaskWeightError.classList.remove('hidden');
        subtaskTaskWeightInput.classList.add('border-red-500');
        return false;
    } else {
        subtaskTaskWeightInput.classList.remove('border-red-500');
        return true;
    }
}

// Update task weight info when editing todos
function validateEditTaskWeight(value) {
    const editTaskWeightInput = document.getElementById('edit_task_weight');
    const editTaskWeightInfo = document.getElementById('editTaskWeightInfo');
    const editTaskWeightError = document.getElementById('editTaskWeightError');

    // Get current total weight from the info text
    const infoText = editTaskWeightInfo.textContent;
    const currentTotalMatch = infoText.match(/Current total: ([\d.]+)%/);
    const currentTotal = currentTotalMatch ? parseFloat(currentTotalMatch[1]) : 0;

    const requestedWeight = parseFloat(value) || 0;
    const newTotal = currentTotal + requestedWeight;

    // Hide any previous error
    editTaskWeightError.classList.add('hidden');

    if (newTotal > 100) {
        const remainingWeight = 100 - currentTotal;
        editTaskWeightError.textContent = `Total task weight would exceed 100%. Current total: ${currentTotal}%, Remaining: ${remainingWeight}%, Requested: ${requestedWeight}%`;
        editTaskWeightError.classList.remove('hidden');
        editTaskWeightInput.classList.add('border-red-500');
        return false;
    } else {
        editTaskWeightInput.classList.remove('border-red-500');
        return true;
    }
}

// Update overall project statistics (completion rate and total weight)
function updateOverallProjectStats() {
    console.log('updateOverallProjectStats called');

    // Add a small delay to ensure DOM is fully updated
    setTimeout(() => {
        const overallCompletionRate = document.getElementById('overallCompletionRate');
        const totalProjectWeight = document.getElementById('totalProjectWeight');

        console.log('Overall elements found:', { overallCompletionRate, totalProjectWeight });

        if (overallCompletionRate && totalProjectWeight) {
            // Get all todo rows from the table
            const todoRows = document.querySelectorAll('#todosTable tbody tr');
            let totalWeight = 0;
            let weightedCompletion = 0;

            console.log(`Found ${todoRows.length} todo rows`);

            todoRows.forEach((row, index) => {
                console.log(`Processing row ${index + 1}:`, row);

                // Get task weight from the 7th column (task weight column, index 6)
                const weightCell = row.querySelector('td:nth-child(7)');
                let weight = 0;
                if (weightCell) {
                    console.log(`Row ${index + 1} weight cell:`, weightCell.innerHTML);
                    // Check if it's an input field (editable) or text content
                    const weightInput = weightCell.querySelector('input[type="number"]');
                    if (weightInput) {
                        weight = parseFloat(weightInput.value) || 0;
                        console.log(`Row ${index + 1}: Weight from input: ${weight}`);
                    } else {
                        weight = parseFloat(weightCell.textContent.replace('%', '')) || 0;
                        console.log(`Row ${index + 1}: Weight from text: ${weight}`);
                    }
                } else {
                    console.log(`Row ${index + 1}: No weight cell found`);
                }
                totalWeight += weight;

                // Get completion rate from the 6th column (completion rate column, index 5)
                const completionCell = row.querySelector('td:nth-child(6)');
                if (completionCell) {
                    console.log(`Row ${index + 1} completion cell:`, completionCell.innerHTML);
                    let completion = 0;
                    // Check if it's an input field (editable) or text content
                    const completionInput = completionCell.querySelector('input[type="number"]');
                    if (completionInput) {
                        completion = parseFloat(completionInput.value) || 0;
                        console.log(`Row ${index + 1}: Completion from input: ${completion}`);
                    } else {
                        const completionText = completionCell.textContent;
                        completion = parseFloat(completionText.replace('%', '').replace('(Auto)', '').replace('(Default)', '')) || 0;
                        console.log(`Row ${index + 1}: Completion from text: ${completion}`);
                    }
                    weightedCompletion += (completion * weight / 100);
                } else {
                    console.log(`Row ${index + 1}: No completion cell found`);
                }
            });

            console.log(`Final calculations - Total Weight: ${totalWeight}, Weighted Completion: ${weightedCompletion}`);

            // Update the display
            totalProjectWeight.textContent = `${totalWeight.toFixed(2)}%`;
            overallCompletionRate.textContent = `${weightedCompletion.toFixed(2)}%`;

            // Also update the task weight info in create/edit modals
            updateTaskWeightInfoDisplay(totalWeight);
        } else {
            console.log('Could not find overall statistics elements');
        }
    }, 100); // 100ms delay
}

// Update task weight info display in modals
function updateTaskWeightInfoDisplay(newTotalWeight) {
    const taskWeightInfo = document.getElementById('taskWeightInfo');
    const editTaskWeightInfo = document.getElementById('editTaskWeightInfo');
    const subtaskTaskWeightInfo = document.getElementById('subtaskTaskWeightInfo');
    const headerCurrentTotal = document.getElementById('headerCurrentTotal');
    const headerRemainingWeight = document.getElementById('headerRemainingWeight');

    const remainingWeight = 100 - newTotalWeight;

    if (taskWeightInfo) {
        taskWeightInfo.textContent = `Current total: ${newTotalWeight.toFixed(2)}% | Remaining: ${remainingWeight.toFixed(2)}%`;
    }

    if (editTaskWeightInfo) {
        editTaskWeightInfo.textContent = `Current total: ${newTotalWeight.toFixed(2)}% | Remaining: ${remainingWeight.toFixed(2)}%`;
    }

    if (headerCurrentTotal) {
        headerCurrentTotal.textContent = `${newTotalWeight.toFixed(2)}%`;
    }

    if (headerRemainingWeight) {
        headerRemainingWeight.textContent = `${remainingWeight.toFixed(2)}%`;
    }
}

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
            } else {
                alert('Failed to update completion date. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error updating completion date:', error);
            alert('Error updating completion date. Please try again.');
        });
}

// Delete todo function
function deleteTodo(todoId) {
    if (confirm('Are you sure you want to delete this todo?')) {
        fetch(`/todos/${todoId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    if (data.message) {
                        showSuccessMessage(data.message);
                    } else {
                        showSuccessMessage('Todo deleted successfully');
                    }

                    // Remove the todo from the list view
                    const todoRow = document.querySelector(`tr[data-todo-id="${todoId}"]`);
                    if (todoRow) {
                        todoRow.remove();
                    }

                    // Update overall project statistics
                    updateOverallProjectStats();
                } else {
                    console.error('Failed to delete todo:', data);
                    alert('Failed to delete todo. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error deleting todo:', error);
                alert('Error deleting todo. Please try again.');
            });
    }
}