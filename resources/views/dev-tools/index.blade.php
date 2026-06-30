@extends('layouts/contentNavbarLayoutPMS')

@section('title', 'Development Tools')

@section('vendor-style')
    @vite('resources/assets/vendor/libs/apex-charts/apex-charts.scss')
@endsection

@section('vendor-script')
    @vite('resources/assets/vendor/libs/apex-charts/apexcharts.js')
@endsection

@section('page-script')
    <script>
        // Simple alert function using Bootstrap alerts
        function showAlert(message, type = 'success') {
            // Create alert element
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
            alertDiv.innerHTML = `
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      `;

            // Insert at the top of the content
            const content = document.querySelector('.container-p-y');
            if (content) {
                content.insertBefore(alertDiv, content.firstChild);

                // Auto remove after 5 seconds
                setTimeout(() => {
                    if (alertDiv.parentNode) {
                        alertDiv.remove();
                    }
                }, 5000);
            }
        }

        // Handle create designation form submission
        document.getElementById('createDevToolForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const form = this;
            const formData = new FormData(form);
            const submitBtn = document.getElementById('createDevToolBtn');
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

                        // Reload page to show new development tool
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    } else {
                        // Show error alert
                        showAlert('Failed to create development tool. Please try again.', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('An error occurred. Please try again.', 'error');
                })
                .finally(() => {
                    // Reset button state
                    submitBtn.disabled = false;
                    btnText.textContent = 'Create Development Tool';
                    btnSpinner.style.display = 'none';
                });
        });

        // Handle edit development tool form submission
        document.getElementById('editDevToolForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const form = this;
            const formData = new FormData(form);
            const submitBtn = document.getElementById('editDevToolBtn');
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
                        showAlert('Failed to update development tool. Please try again.', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('An error occurred. Please try again.', 'error');
                })
                .finally(() => {
                    // Reset button state
                    submitBtn.disabled = false;
                    btnText.textContent = 'Update Development Tool';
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
                const form = document.getElementById('editDevToolForm');
                form.action = `/dev-tools/${id}`;

                // Populate form fields
                document.getElementById('edit_modal_name').value = name;
                document.getElementById('edit_modal_description').value = description;
                document.getElementById('edit_is_active').checked = active;
            }
        });

        // Handle delete designation
        function deleteDevTool(devToolId, devToolName) {
            if (confirm(`Are you sure you want to delete "${devToolName}"? This action cannot be undone.`)) {
                fetch(`/dev-tools/${devToolId}`, {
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

                            // Reload page to show updated designation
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

    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between">
                <h4 class="mb-0 fw-bold">Development Tools</h4>
                @if(auth()->user()->canPerformCRUD())
                <button id="createBtn" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                    <i class='bx bx-plus me-1'></i>Add Development Tool
                </button>
                @endif
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <x-card title="Manage Development Tools">
                @if($devTools->count() > 0)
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
                                @foreach($devTools as $devTool)
                                    <tr>
                                        <td class="fw-medium">{{ $devTool->name }}</td>
                                        <td class="text-muted">{{ $devTool->description ?: 'No description' }}</td>
                                        <td>
                                            @if($devTool->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-muted">{{ $devTool->projectMembers()->count() }} members</td>
                                        <td class="text-end">
                                            @if(auth()->user()->canPerformCRUD())
                                            <div class="d-flex gap-2 justify-content-end">
                                                <button class="btn btn-sm btn-outline-primary editBtn"
                                                    data-id="{{ $devTool->id }}" data-name="{{ $devTool->name }}"
                                                    data-description="{{ $devTool->description }}"
                                                    data-active="{{ $devTool->is_active ? '1' : '0' }}" data-bs-toggle="modal"
                                                    data-bs-target="#editModal" title="Edit Development Tool">
                                                    <i class='bx bx-edit'></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger"
                                                    onclick="deleteDevTool({{ $devTool->id }}, '{{ addslashes($devTool->name) }}')"
                                                    title="Delete Development Tool">
                                                    <i class='bx bx-trash'></i>
                                                </button>
                                            </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <p class="mb-0">No development tools found. Create your first development tool to get started!</p>
                    </div>
                @endif
            </x-card>
        </div>
    </div>

    <!-- Create Development Tool Modal -->
    <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">Create New Development Tool</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="createDevToolForm" action="{{ route('dev-tools.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                                <x-form.label for="modal_name" required>Development Tool Name</x-form.label>
                            <x-form.input type="text" name="name" id="modal_name"
                                placeholder="e.g., Laravel, React, Vue" value="{{ old('name') }}"
                                required />
                            <div id="name_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div>

                        <div class="mb-3">
                            <x-form.label for="modal_description">Description (Optional)</x-form.label>
                            <x-form.textarea name="description" id="modal_description" rows="3"
                                placeholder="Brief description of this development tool..." value="{{ old('description') }}" />
                            <div id="description_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="createDevToolForm" id="createDevToolBtn" class="btn btn-primary">
                        <span id="createBtnText">Create Development Tool</span>
                        <span id="createBtnSpinner" class="spinner-border spinner-border-sm ms-2" style="display: none;"
                            role="status" aria-hidden="true"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Development Tool Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Development Tool</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editDevToolForm" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <x-form.label for="edit_modal_name" required>Development Tool Name</x-form.label>
                            <x-form.input type="text" name="name" id="edit_modal_name"
                                placeholder="e.g., Laravel, React, Vue" required />
                            <div id="edit_name_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div>

                        <div class="mb-3">
                            <x-form.label for="edit_modal_description">Description (Optional)</x-form.label>
                            <x-form.textarea name="description" id="edit_modal_description" rows="3"
                                placeholder="Brief description of this development tool..." />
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
                    <button type="submit" form="editDevToolForm" id="editDevToolBtn" class="btn btn-primary">
                        <span id="editBtnText">Update Development Tool</span>
                        <span id="editBtnSpinner" class="spinner-border spinner-border-sm ms-2" style="display: none;"
                            role="status" aria-hidden="true"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection