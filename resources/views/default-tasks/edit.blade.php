@extends('layouts/contentNavbarLayoutPMS')

@section('title', 'Edit Default Task - Maintenance')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Maintenance /</span> <a href="{{ route('default-tasks.index') }}">Manage Default Tasks</a> / <span class="text-muted fw-light">Edit Task</span>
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

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Edit Task</h5>
                </div>
                <form method="POST" action="{{ route('default-tasks.update', $task) }}" id="mainForm">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label" for="title">Task Title</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title', $task->title) }}" required>
                            @error('title')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="description">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3">{{ old('description', $task->description) }}</textarea>
                            @error('description')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="task_weight">Task Weight (%)</label>
                            <input type="number" class="form-control @error('task_weight') is-invalid @enderror" 
                                   id="task_weight" name="task_weight" value="{{ old('task_weight', $task->task_weight ?? 10) }}" min="0" max="100" step="0.01" placeholder="10">
                            <small class="form-text text-muted">Enter the weight percentage for this task (0-100)</small>
                            @error('task_weight')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-check">
                                <input type="checkbox" class="form-check-input" name="is_active" value="1"
                                       {{ old('is_active', $task->is_active) ? 'checked' : '' }}>
                                <span class="form-check-label">Active</span>
                            </label>
                        </div>
                    </div>

                    <!-- Subtasks Section Inside Form -->
                    <div class="card-body border-top">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">Subtasks</h6>
                            <button type="button" class="btn btn-sm btn-primary" id="addSubtaskBtn">
                                <i class="bx bx-plus"></i> Add Subtask
                            </button>
                        </div>
                        <div id="subtasksContainer">
                            @forelse ($task->subtasks as $index => $subtask)
                                <div class="subtask-item mb-3 p-3 border rounded" data-index="{{ $index }}">
                                    <div class="row mb-2">
                                        <div class="col-md-8">
                                            <input type="hidden" name="subtasks[{{ $index }}][id]" value="{{ $subtask->id }}">
                                            <label class="form-label">Subtask Title</label>
                                            <input type="text" class="form-control" name="subtasks[{{ $index }}][title]" 
                                                   value="{{ $subtask->title }}" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Weight (%)</label>
                                            <input type="number" class="form-control subtask-weight-input" name="subtasks[{{ $index }}][task_weight]" 
                                                   value="{{ $subtask->task_weight ?? 5 }}" min="0" max="100" step="0.01">
                                        </div>
                                        <div class="col-md-1">
                                            <label class="form-label">&nbsp;</label>
                                            <button type="button" class="btn btn-sm btn-danger deleteSubtaskBtn w-100" 
                                                    data-subtask-id="{{ $subtask->id }}">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted">No subtasks yet. Click "Add Subtask" to create one.</p>
                            @endforelse
                        </div>
                        <div class="mt-3 pt-3 border-top">
                            <small class="text-muted">Total Subtask Weight:</small>
                            <h6 id="totalSubtaskWeight" class="text-primary">0%</h6>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Save Changes
                        </button>
                        <a href="{{ route('default-tasks.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('page-script')
<script>
function updateTotalSubtaskWeight() {
    const weightInputs = document.querySelectorAll('.subtask-weight-input');
    let total = 0;
    weightInputs.forEach(input => {
        total += parseFloat(input.value) || 0;
    });
    document.getElementById('totalSubtaskWeight').textContent = total.toFixed(2) + '%';
}

document.addEventListener('DOMContentLoaded', function() {
    let subtaskCount = {{ $task->subtasks->count() }};
    const container = document.getElementById('subtasksContainer');
    const addBtn = document.getElementById('addSubtaskBtn');
    const mainForm = document.getElementById('mainForm');
    
    // Initialize weight display
    updateTotalSubtaskWeight();

    function attachDeleteListener() {
        document.querySelectorAll('.deleteSubtaskBtn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const subtaskId = this.dataset.subtaskId;
                
                if (!subtaskId || subtaskId === '') {
                    // New subtask, just remove from DOM
                    this.closest('.subtask-item').remove();
                    updateTotalSubtaskWeight();
                    
                    // Show empty message if no subtasks
                    if (container.querySelectorAll('.subtask-item').length === 0) {
                        container.innerHTML = '<p class="text-muted">No subtasks yet. Click "Add Subtask" to create one.</p>';
                    }
                    return;
                }

                // Existing subtask, delete via API
                if (confirm('Are you sure you want to delete this subtask?')) {
                    fetch(`/default-tasks/subtask/${subtaskId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.closest('.subtask-item').remove();
                            updateTotalSubtaskWeight();
                            
                            // Show empty message if no subtasks
                            if (container.querySelectorAll('.subtask-item').length === 0) {
                                container.innerHTML = '<p class="text-muted">No subtasks yet. Click "Add Subtask" to create one.</p>';
                            }
                        }
                    });
                }
            });
        });
    }

    addBtn.addEventListener('click', function() {
        // Remove empty message if present
        if (container.querySelector('.text-muted')) {
            container.innerHTML = '';
        }
        
        const newIndex = subtaskCount++;
        const newSubtask = document.createElement('div');
        newSubtask.className = 'subtask-item mb-3 p-3 border rounded';
        newSubtask.innerHTML = `
            <div class="row mb-2">
                <div class="col-md-8">
                    <input type="hidden" name="subtasks[${newIndex}][id]" value="">
                    <label class="form-label">Subtask Title</label>
                    <input type="text" class="form-control" name="subtasks[${newIndex}][title]" 
                           placeholder="Enter subtask title" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Weight (%)</label>
                    <input type="number" class="form-control subtask-weight-input" name="subtasks[${newIndex}][task_weight]" 
                           value="5" min="0" max="100" step="0.01">
                </div>
                <div class="col-md-1">
                    <label class="form-label">&nbsp;</label>
                    <button type="button" class="btn btn-sm btn-danger deleteSubtaskBtn w-100" data-subtask-id="">
                        <i class="bx bx-trash"></i>
                    </button>
                </div>
            </div>
        `;
        container.appendChild(newSubtask);
        attachDeleteListener();
        
        // Add change listener to weight inputs
        const weightInputs = newSubtask.querySelectorAll('.subtask-weight-input');
        weightInputs.forEach(input => {
            input.addEventListener('change', updateTotalSubtaskWeight);
            input.addEventListener('input', updateTotalSubtaskWeight);
        });
        updateTotalSubtaskWeight();
    });

    // Attach listeners to existing weight inputs
    const existingWeightInputs = document.querySelectorAll('.subtask-weight-input');
    existingWeightInputs.forEach(input => {
        input.addEventListener('change', updateTotalSubtaskWeight);
        input.addEventListener('input', updateTotalSubtaskWeight);
    });
    
    attachDeleteListener();
});
</script>
@endsection
