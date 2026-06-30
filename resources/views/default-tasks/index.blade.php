@extends('layouts/contentNavbarLayoutPMS')

@section('title', 'Manage Default Tasks - Maintenance')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Maintenance /</span> Manage Default Tasks
    </h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h5>Default Project Tasks</h5>
                <p class="text-muted mb-0">Edit the default tasks that will be automatically created for new projects</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('default-tasks.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus me-2"></i>Create New Task
                </a>
                <button type="button" class="btn btn-warning" id="restoreBtn" onclick="restoreOriginalTasks()">
                    <i class="bx bx-reset me-2"></i>Restore Original Tasks
                </button>
                <button type="button" class="btn btn-danger" id="deleteToggleBtn" onclick="toggleDeleteMode()">
                    <i class="bx bx-trash me-2"></i>Delete
                </button>
                <div id="deleteActionsDiv" style="display: none;">
                    <button type="button" class="btn btn-warning" onclick="cancelDeleteMode()">
                        <i class="bx bx-x me-2"></i>Cancel
                    </button>
                    <button type="button" class="btn btn-danger" onclick="deleteSelected()">
                        <i class="bx bx-check me-2"></i>Delete Selected
                    </button>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 30px;">
                            <input type="checkbox" id="selectAllCheckbox" onclick="selectAllCheckboxes(this)" style="display: none;">
                        </th>
                        <th>Order</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Task Weight</th>
                        <th>Subtasks</th>
                        <th>Subtasks Weight</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tasks as $task)
                        <tr class="task-row">
                            <td>
                                <input type="checkbox" class="task-checkbox" value="{{ $task->id }}" style="display: none;">
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ $loop->iteration }}</span>
                            </td>
                            <td>
                                <strong>{{ $task->title }}</strong>
                            </td>
                            <td>
                                <small class="text-muted">{{ $task->description ?? 'N/A' }}</small>
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ number_format($task->task_weight, 2) }}%</span>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $task->subtasks->count() }}</span>
                            </td>
                            <td>
                                @php
                                    $subtasksWeight = $task->subtasks->sum('task_weight');
                                @endphp
                                <span class="badge bg-info">{{ number_format($subtasksWeight, 2) }}%</span>
                            </td>
                            <td>
                                @if ($task->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('default-tasks.edit', $task) }}" class="btn btn-sm btn-primary">
                                    <i class="bx bx-edit-alt"></i> Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <p class="text-muted mb-0">No default tasks found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="fw-bold" style="background-color: rgba(255,255,255,0.08);">
                    <tr>
                        <td></td>
                        <td colspan="3"></td>
                        <td>
                            <span class="badge bg-primary">
                                {{ number_format($tasks->sum('task_weight'), 2) }}%
                            </span>
                        </td>
                        <td></td>
                        <td></td>
                        <td colspan="2">TOTAL</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<script>
let isDeleteMode = false;

document.addEventListener('DOMContentLoaded', () => {
    const deleteToggleBtn = document.getElementById('deleteToggleBtn');
    const deleteActionsDiv = document.getElementById('deleteActionsDiv');

    if (deleteToggleBtn && deleteActionsDiv) {
        // Measure both button states and lock the width so the toolbar doesn't shift when toggled.
        deleteActionsDiv.style.display = 'inline-flex';
        deleteActionsDiv.style.visibility = 'hidden';
        deleteActionsDiv.style.position = 'absolute';

        const initialWidth = deleteToggleBtn.getBoundingClientRect().width;
        const actionWidth = deleteActionsDiv.getBoundingClientRect().width;
        const lockedWidth = Math.max(initialWidth, actionWidth);

        deleteToggleBtn.style.width = `${lockedWidth}px`;
        deleteActionsDiv.style.width = `${lockedWidth}px`;
        deleteActionsDiv.style.boxSizing = 'border-box';
        deleteActionsDiv.style.position = '';
        deleteActionsDiv.style.visibility = '';
        deleteActionsDiv.style.display = 'none';
    }
});

function toggleDeleteMode() {
    isDeleteMode = !isDeleteMode;
    
    const deleteToggleBtn = document.getElementById('deleteToggleBtn');
    const deleteActionsDiv = document.getElementById('deleteActionsDiv');
    const checkboxes = document.querySelectorAll('.task-checkbox');
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    
    if (isDeleteMode) {
        deleteToggleBtn.style.display = 'none';
        deleteActionsDiv.style.display = 'inline-flex';
        checkboxes.forEach(cb => cb.style.display = 'block');
        selectAllCheckbox.style.display = 'block';
    } else {
        cancelDeleteMode();
    }
}

function cancelDeleteMode() {
    isDeleteMode = false;
    
    const deleteToggleBtn = document.getElementById('deleteToggleBtn');
    const deleteActionsDiv = document.getElementById('deleteActionsDiv');
    const checkboxes = document.querySelectorAll('.task-checkbox');
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    
    deleteToggleBtn.style.display = 'block';
    deleteActionsDiv.style.display = 'none';
    checkboxes.forEach(cb => {
        cb.style.display = 'none';
        cb.checked = false;
    });
    selectAllCheckbox.checked = false;
    selectAllCheckbox.style.display = 'none';
}

function selectAllCheckboxes(checkbox) {
    const checkboxes = document.querySelectorAll('.task-checkbox');
    checkboxes.forEach(cb => cb.checked = checkbox.checked);
}

function deleteSelected() {
    const selectedCheckboxes = document.querySelectorAll('.task-checkbox:checked');
    
    if (selectedCheckboxes.length === 0) {
        alert('Please select at least one task to delete');
        return;
    }
    
    if (!confirm(`Are you sure you want to delete ${selectedCheckboxes.length} task(s)? All associated subtasks will also be deleted.`)) {
        return;
    }
    
    const taskIds = Array.from(selectedCheckboxes).map(cb => cb.value);
    
    // Create a form to submit the delete requests
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("default-tasks.bulk-delete") }}';
    
    // Add CSRF token
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = document.querySelector('meta[name="csrf-token"]').content;
    form.appendChild(csrfInput);
    
    // Add task IDs
    taskIds.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'task_ids[]';
        input.value = id;
        form.appendChild(input);
    });
    
    document.body.appendChild(form);
    form.submit();
}

function restoreOriginalTasks() {
    if (!confirm('This will replace all current default tasks with the original tasks. Are you sure?')) {
        return;
    }
    
    fetch('{{ route("default-tasks.restore-originals") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({})
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(data => {
                throw new Error(data.message || 'Server error');
            });
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success alert-dismissible fade show';
            alertDiv.setAttribute('role', 'alert');
            alertDiv.innerHTML = `
                <i class="bx bx-check-circle me-2"></i>${data.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            const container = document.querySelector('.container-xxl');
            container.insertBefore(alertDiv, container.firstChild);
            
            // Reload page after 1.5 seconds
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            alert(data.message || 'Error restoring tasks');
            // Still reload to show any changes
            setTimeout(() => {
                location.reload();
            }, 1500);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error restoring tasks: ' + error.message);
        // Still reload to show any changes
        setTimeout(() => {
            location.reload();
        }, 2000);
    });
}
</script>
@endsection
