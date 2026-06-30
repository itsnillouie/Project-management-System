
@extends('layouts/contentNavbarLayoutPMS')
@php
    $activePercent = $totalDesignations > 0 ? round(($activeDesignations / $totalDesignations) * 100) : 0;
    $inactivePercent = $totalDesignations > 0 ? round(($inactiveDesignations / $totalDesignations) * 100) : 0;
@endphp
@section('title', 'Project Designations')

@section('vendor-style')
    @vite('resources/css/dashboard-enhanced.css')
    @vite('resources/assets/vendor/libs/apex-charts/apex-charts.scss')
@endsection

@section('vendor-script')
    @vite('resources/assets/vendor/libs/apex-charts/apexcharts.js')
@endsection

@section('page-script')
    <script>
        // Simple alert function using Bootstrap alerts
        function showAlert(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    const content = document.querySelector('.container-p-y');
    if (content) {
        content.insertBefore(alertDiv, content.firstChild);

        setTimeout(() => alertDiv.remove(), 5000);
    }
}

//  MUST BE OUTSIDE showAlert
function toggleDesignation(id) {
    fetch(`/project-designations/${id}/toggle`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, 'success');

            setTimeout(() => location.reload(), 600);
        } else {
            showAlert('Failed to update status', 'error');
        }
    })
    .catch(() => showAlert('Server error', 'error'));
}
        

        // Handle create designation form submission
        document.getElementById('createDesignationForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const form = this;
            const formData = new FormData(form);
            const submitBtn = document.getElementById('createDesignationBtn');
            const btnText = document.getElementById('createBtnText');
            const btnSpinner = document.getElementById('createBtnSpinner');

            // Show loading state
            submitBtn.disabled = true;
            btnText.textContent = 'Creating...';
            btnSpinner.style.display = 'inline-block';

            // Clear previous errors
            document.getElementById('name_error').style.display = 'none';
            document.getElementById('description_error').style.display = 'none';

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Show success alert
                        showAlert(data.message, 'success');

                        // Close modal using Bootstrap
                        const modal = bootstrap.Modal.getInstance(document.getElementById('createModal'));
                        if (modal) {
                            modal.hide();
                        }

                        // Reset form
                        form.reset();

                        // Reload page to show new designation
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    } else {
                        // Show error alert
                        showAlert('Failed to create designation. Please try again.', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('An error occurred. Please try again.', 'error');
                })
                .finally(() => {
                    // Reset button state
                    submitBtn.disabled = false;
                    btnText.textContent = 'Create Designation';
                    btnSpinner.style.display = 'none';
                });
        });

        // Handle edit designation form submission
        document.getElementById('editDesignationForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const form = this;
            const formData = new FormData(form);
            const submitBtn = document.getElementById('editDesignationBtn');
            const btnText = document.getElementById('editBtnText');
            const btnSpinner = document.getElementById('editBtnSpinner');

            // Show loading state
            submitBtn.disabled = true;
            btnText.textContent = 'Updating...';
            btnSpinner.style.display = 'inline-block';

            // Clear previous errors
            document.getElementById('edit_name_error').style.display = 'none';
            document.getElementById('edit_description_error').style.display = 'none';
            document.getElementById('edit_is_active_error').style.display = 'none';

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Show success alert
                        showAlert(data.message, 'success');

                        // Close modal using Bootstrap
                        const modal = bootstrap.Modal.getInstance(document.getElementById('editModal'));
                        if (modal) {
                            modal.hide();
                        }

                        // Reload page to show updated designation
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    } else {
                        // Show error alert
                        showAlert('Failed to update designation. Please try again.', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('An error occurred. Please try again.', 'error');
                })
                .finally(() => {
                    // Reset button state
                    submitBtn.disabled = false;
                    btnText.textContent = 'Update Designation';
                    btnSpinner.style.display = 'none';
                });
        });

        // Handle edit button clicks
        document.addEventListener('click', function (e) {
            if (e.target.closest('.editBtn')) {
                const btn = e.target.closest('.editBtn');
                const id = btn.dataset.id;
                const name = btn.dataset.name;
                const description = btn.dataset.description;
                const active = btn.dataset.active === '1';

                // Set form action
                const form = document.getElementById('editDesignationForm');
                form.action = `/project-designations/${id}`;

                // Populate form fields
                document.getElementById('edit_modal_name').value = name;
                document.getElementById('edit_modal_description').value = description;
                document.getElementById('edit_is_active').checked = active;
            }
        });

        // Handle delete designation
        function deleteDesignation(designationId, designationName) {
            if (confirm(`Are you sure you want to delete "${designationName}"? This action cannot be undone.`)) {
                fetch(`/project-designations/${designationId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Show success alert
                            showAlert(data.message, 'success');

                            // Reload page to show updated list
                            setTimeout(() => {
                                window.location.reload();
                            }, 1000);
                        } else {
                            // Show error alert
                            showAlert(data.message, 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showAlert('An error occurred. Please try again.', 'error');
                    });
            }
        }
    </script>
@endsection

@section('content')
    @if(session('success'))
        <x-alert type="success">
            {{ session('success') }}
        </x-alert>
    @endif

    @if(session('error'))
        <x-alert type="error">
            {{ session('error') }}
        </x-alert>
    @endif
@section('content')

<div class="dashboard-page">
    <div class="mx-auto" style="width: min(100%, calc(100% - 2rem));">

        <div class="row mb-4"></div>
    
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between">
                <h4 class="mb-0 fw-bold">Project Designations</h4>
                <button id="createBtn" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                    <i class='bx bx-plus me-1'></i>Add Designation
                </button>
            </div>
        </div>
    </div>

    <div class="row mb-4">

    <!-- TOTAL -->
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="stat-card primary">
            <div class="stat-card-icon">
                <i class="bx bx-briefcase"></i>
            </div>

            <div class="stat-card-label">Total Designations</div>
            <div class="stat-card-value">{{ $totalDesignations }}</div>

            <div class="stat-card-description">
                All designations
            </div>

            <div class="stat-progress">
                <div class="stat-progress-bar" style="width: 100%"></div>
            </div>
        </div>
    </div>

    <!-- ACTIVE -->
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="stat-card success">
            <div class="stat-card-icon">
                <i class="bx bx-check-circle"></i>
            </div>

            <div class="stat-card-label">Active Designations</div>
            <div class="stat-card-value">{{ $activeDesignations }}</div>

            <div class="stat-card-description">
                {{ $activePercent }}% active
            </div>

            <div class="stat-progress">
                <div class="stat-progress-bar" style="width: {{ $activePercent }}%"></div>
            </div>
        </div>
    </div>

    <!-- INACTIVE -->
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="stat-card info">
            <div class="stat-card-icon">
                <i class="bx bx-x-circle"></i>
            </div>

            <div class="stat-card-label">Inactive Designations</div>
            <div class="stat-card-value">{{ $inactiveDesignations }}</div>

            <div class="stat-card-description">
                {{ $inactivePercent }}% inactive
            </div>

            <div class="stat-progress">
                <div class="stat-progress-bar" style="width: {{ $inactivePercent }}%"></div>
            </div>
        </div>
    </div>

</div>
            <x-card title="Manage Project Designations">
                @if($designations->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Usage</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($designations as $designation)
                                    <tr>
                                        <td class="fw-medium">{{ $designation->name }}</td>
                                        <td class="text-muted">{{ $designation->description ?: 'No description' }}</td>
                                        <td>
                                            @if($designation->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-muted">{{ $designation->projectMembers()->count() }} members</td>
                                      <td class="text-end">
                                        <div class="d-flex gap-2 justify-content-end">
                                        <!-- Edit Button -->
                                            <button class="btn btn-sm btn-outline-primary editBtn"
                                                data-id="{{ $designation->id }}"
                                                data-name="{{ $designation->name }}"
                                                data-description="{{ $designation->description }}"
                                                data-active="{{ $designation->is_active ? '1' : '0' }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editModal"
                                                title="Edit Designation">
                                                <i class='bx bx-edit'></i>
                                            </button>

                                            <!-- Toggle Active/Inactive -->
                                            <button 
                                                class="btn btn-sm {{ $designation->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                                onclick="toggleDesignation({{ $designation->id }})"
                                                title="{{ $designation->is_active ? 'Deactivate' : 'Activate' }}"
                                            >
                                                @if($designation->is_active)
                                                    <i class='bx bx-toggle-left'></i>
                                                @else
                                                    <i class='bx bx-toggle-right'></i>
                                                @endif
                                            </button>

                                          
                                        </div>
                                    </td>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <p class="mb-0">No project designations found. Create your first designation to get started!</p>
                    </div>
                @endif
            </x-card>
        </div>
    </div>

    <!-- Create Designation Modal -->
    <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">Create New Designation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="createDesignationForm" action="{{ route('project-designations.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <x-form.label for="modal_name" required>Designation Name</x-form.label>
                            <x-form.input type="text" name="name" id="modal_name"
                                placeholder="e.g., Senior Developer, Project Manager, QA Engineer" value="{{ old('name') }}"
                                required />
                            <div id="name_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div>

                        <div class="mb-3">
                            <x-form.label for="modal_description">Description (Optional)</x-form.label>
                            <x-form.textarea name="description" id="modal_description" rows="3"
                                placeholder="Brief description of this designation..." value="{{ old('description') }}" />
                            <div id="description_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="createDesignationForm" id="createDesignationBtn" class="btn btn-primary">
                        <span id="createBtnText">Create Designation</span>
                        <span id="createBtnSpinner" class="spinner-border spinner-border-sm ms-2" style="display: none;"
                            role="status" aria-hidden="true"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Designation Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Designation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editDesignationForm" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <x-form.label for="edit_modal_name" required>Designation Name</x-form.label>
                            <x-form.input type="text" name="name" id="edit_modal_name"
                                placeholder="e.g., Senior Developer, Project Manager, QA Engineer" required />
                            <div id="edit_name_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div>

                        <div class="mb-3">
                            <x-form.label for="edit_modal_description">Description (Optional)</x-form.label>
                            <x-form.textarea name="description" id="edit_modal_description" rows="3"
                                placeholder="Brief description of this designation..." />
                            <div id="edit_description_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div>

                        <div class="mb-3">
                            <x-form.label>Status</x-form.label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                    id="edit_is_active">
                                <label class="form-check-label" for="edit_is_active">
                                    Active
                                </label>
                            </div>
                            <div id="edit_is_active_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="editDesignationForm" id="editDesignationBtn" class="btn btn-primary">
                        <span id="editBtnText">Update Designation</span>
                        <span id="editBtnSpinner" class="spinner-border spinner-border-sm ms-2" style="display: none;"
                            role="status" aria-hidden="true"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection