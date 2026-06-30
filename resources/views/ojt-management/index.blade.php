@extends('layouts/contentNavbarLayoutPMS')

@section('title', 'OJT Management')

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

        // Handle create OJT form submission
        document.getElementById('createOJTForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const form = this;
            const formData = new FormData(form);
            const submitBtn = document.getElementById('createOJTBtn');
            const btnText = document.getElementById('createBtnText');
            const btnSpinner = document.getElementById('createBtnSpinner');

            // Show loading state
            submitBtn.disabled = true;
            btnText.textContent = 'Creating...';
            btnSpinner.style.display = 'inline-block';

            // Clear previous errors
            document.getElementById('name_error').style.display = 'none';
            document.getElementById('school_error').style.display = 'none';
            document.getElementById('email_address_error').style.display = 'none';
            document.getElementById('contact_no_error').style.display = 'none';
            document.getElementById('start_date_error').style.display = 'none';
            document.getElementById('end_date_error').style.display = 'none';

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

                        // Reload page to show new OJT
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    } else {
                        // Show error alert
                        showAlert('Failed to create OJT trainee. Please try again.', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('An error occurred. Please try again.', 'error');
                })
                .finally(() => {
                    // Reset button state
                    submitBtn.disabled = false;
                    btnText.textContent = 'Create OJT Trainee';
                    btnSpinner.style.display = 'none';
                });
        });

        // Handle edit OJT form submission
        document.getElementById('editOJTForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const form = this;
            const formData = new FormData(form);
            const submitBtn = document.getElementById('editOJTBtn');
            const btnText = document.getElementById('editBtnText');
            const btnSpinner = document.getElementById('editBtnSpinner');

            // Show loading state
            submitBtn.disabled = true;
            btnText.textContent = 'Updating...';
            btnSpinner.style.display = 'inline-block';

            // Clear previous errors
            document.getElementById('edit_name_error').style.display = 'none';
            document.getElementById('edit_school_error').style.display = 'none';
            document.getElementById('edit_email_address_error').style.display = 'none';
            document.getElementById('edit_contact_no_error').style.display = 'none';
            document.getElementById('edit_is_active_error').style.display = 'none';
            document.getElementById('edit_start_date_error').style.display = 'none';
            document.getElementById('edit_end_date_error').style.display = 'none';
            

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

                        // Reload page to show updated OJT
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    } else {
                        // Show error alert
                        showAlert('Failed to update OJT information. Please try again.', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('An error occurred. Please try again.', 'error');
                })
                .finally(() => {
                    // Reset button state
                    submitBtn.disabled = false;
                    btnText.textContent = 'Update OJT information';
                    btnSpinner.style.display = 'none';
                });
        });

        // Handle edit button clicks
        document.addEventListener('click', function (e) {
            if (e.target.closest('.editBtn')) {
                const btn = e.target.closest('.editBtn');
                const id = btn.dataset.id;
                const name = btn.dataset.name;
                const school = btn.dataset.school;
                const email_address = btn.dataset.email_address;
                const contact_no = btn.dataset.contact_no;
                const is_active = btn.dataset.is_active === '1';
                const start_date = btn.dataset.start_date;
                const end_date = btn.dataset.end_date;
                

                // Set form action
                const form = document.getElementById('editOJTForm');
                form.action = `/ojt-management/${id}`;

                // Populate form fields
                document.getElementById('edit_modal_name').value = name;
                document.getElementById('edit_modal_school').value = school;
                document.getElementById('edit_modal_email_address').value = email_address;
                document.getElementById('edit_modal_contact_no').value = contact_no;
                document.getElementById('edit_is_active').checked = is_active;
                document.getElementById('edit_modal_start_date').value = start_date;
                document.getElementById('edit_modal_end_date').value = end_date;
            }
        });

        // Handle delete OJT
        function deleteOJT(OJTId, OJTName) {
            if (confirm(`Are you sure you want to delete "${OJTName}"? This action cannot be undone.`)) {
                fetch(`/ojt-management/${OJTId}`, {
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

                            // Reload page to show updated OJT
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
                <h4 class="mb-0 fw-bold">OJT Management</h4>
                <button id="createBtn" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                    <i class='bx bx-plus me-1'></i>Add Trainee
                </button>
            </div>
        </div>
    </div>

    <!-- OJT Monitoring Statistics -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class='bx bx-user-check' style="font-size: 2rem; color: #6366f1;"></i>
                    </div>
                    <h6 class="card-title text-muted mb-2">Total OJTs</h6>
                    <h3 class="mb-1 fw-bold">{{ $totalOjts }}</h3>
                    <small class="text-muted">All OJT Trainees</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class='bx bx-play-circle' style="font-size: 2rem; color: #10b981;"></i>
                    </div>
                    <h6 class="card-title text-muted mb-2">On-going OJTs</h6>
                    <h3 class="mb-1 fw-bold text-success">{{ $ongoingOjts }}</h3>
                    <small class="text-muted">Currently Active</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class='bx bx-check-circle' style="font-size: 2rem; color: #f59e0b;"></i>
                    </div>
                    <h6 class="card-title text-muted mb-2">Completed OJTs</h6>
                    <h3 class="mb-1 fw-bold text-warning">{{ $completedOjts }}</h3>
                    <small class="text-muted">Finished Programs</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <x-card title="Manage Trainees">
                @if($ojts->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>School</th>
                                    <th>Email Address</th>
                                    <th>Contact No</th>
                                    <th>Status</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ojts as $ojt) 
                                    <tr>
                                        <td class="fw-medium">{{ $ojt->name }}</td>
                                        <td class="text-muted">{{ $ojt->school }}</td>
                                        <td class="text-muted">{{ $ojt->email_address }}</td>
                                        <td class="text-muted">{{ $ojt->contact_no }}</td>
                                        <td>
                                            @if($ojt->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-muted">{{ $ojt->start_date ? \Carbon\Carbon::parse($ojt->start_date)->format('M d, Y') : 'Not set' }}</td>
                                        <td class="text-muted">{{ $ojt->end_date ? \Carbon\Carbon::parse($ojt->end_date)->format('M d, Y') : 'Not set' }}</td>
                                        {{-- <td class="text-muted">{{ $ojt->projectMembers()->count() }} members</td> --}}
                                        <td class="text-end">
                                            <div class="d-flex gap-2 justify-content-end">
                                                <button class="btn btn-sm btn-outline-primary editBtn"
                                                    data-id="{{ $ojt->id }}" data-name="{{ $ojt->name }}"
                                                    data-school="{{ $ojt->school }}"
                                                    data-email_address="{{ $ojt->email_address }}"
                                                    data-contact_no="{{ $ojt->contact_no }}"
                                                    data-is_active="{{ $ojt->is_active ? '1' : '0' }}"
                                                    data-start_date="{{ $ojt->start_date ? \Carbon\Carbon::parse($ojt->start_date)->format('Y-m-d') : '' }}"
                                                    data-end_date="{{ $ojt->end_date ? \Carbon\Carbon::parse($ojt->end_date)->format('Y-m-d') : '' }}"
                                                    data-bs-toggle="modal" data-bs-target="#editModal" title="Edit OJT Trainee">
                                                    <i class='bx bx-edit'></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger"
                                                    onclick="deleteOJT({{ $ojt->id }}, '{{ addslashes($ojt->name) }}')"
                                                    title="Delete OJT Trainee">
                                                    <i class='bx bx-trash'></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Add Bootstrap 5 pagination here -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $ojts->links('pagination::bootstrap-5') }}
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <p class="mb-0">No OJT trainees found. Create your first OJT trainee to get started!</p>
                    </div>
                @endif
            </x-card>
        </div>
    </div>

    <!-- Create OJT Trainee Modal -->
    <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">Create OJT Trainee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="createOJTForm" action="{{ route('ojt-management.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="_token" id="create_csrf_token" value="{{ csrf_token() }}">

                        <div class="mb-3">
                                <x-form.label for="modal_name" required>OJT Trainee Name</x-form.label>
                            <x-form.input type="text" name="name" id="modal_name"
                                placeholder="Full Name (e.g., Juan C. Dela Cruz)" value="{{ old('name') }}"
                                autocomplete="name" required />
                            <div id="name_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div>
                        {{-- school --}}
                        <div class="mb-3">
                            <x-form.label for="modal_school">School</x-form.label>
                            <x-form.input type="text" name="school" id="modal_school"
                                placeholder="e.g., University of the Philippines" value="{{ old('school') }}"
                                autocomplete="organization" required />
                            <div id="school_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div>
                        {{-- email address --}}
                        <div class="mb-3">
                            <x-form.label for="modal_email_address">Email Address</x-form.label>
                            <x-form.input type="email" name="email_address" id="modal_email_address"
                                placeholder="e.g., john.doe@example.com" value="{{ old('email_address') }}"
                                autocomplete="email" required />
                            <div id="email_address_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div>
                        {{-- contact no --}}
                        <div class="mb-3">
                            <x-form.label for="modal_contact_no">Contact No</x-form.label>
                            <x-form.input type="tel" name="contact_no" id="modal_contact_no"
                                placeholder="e.g., 09123456789" value="{{ old('contact_no') }}"
                                autocomplete="tel" required />
                            <div id="contact_no_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div>
                        {{-- start date --}}
                        <div class="mb-3">
                            <x-form.label for="modal_start_date">Start Date</x-form.label>
                            <x-form.input type="date" name="start_date" id="modal_start_date"
                                value="{{ old('start_date') }}"
                                autocomplete="off" required />
                            <div id="start_date_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div>
                        {{-- end date --}}
                        <div class="mb-3">
                            <x-form.label for="modal_end_date">End Date</x-form.label>
                            <x-form.input type="date" name="end_date" id="modal_end_date"
                                value="{{ old('end_date') }}"
                                autocomplete="off" required />
                            <div id="end_date_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div>
                        {{-- status --}}
                        <div class="mb-3">
                            <x-form.label for="modal_is_active">Status</x-form.label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                    id="modal_is_active" checked>
                                <label class="form-check-label" for="modal_is_active">
                                    Active
                                </label>
                            </div>
                            <div id="is_active_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div>
                        {{-- <div class="mb-3">
                            <x-form.label for="modal_description">School</x-form.label>
                            <x-form.textarea name="description" id="modal_description" rows="3"
                                placeholder="Brief description of this development tool..." value="{{ old('description') }}" />
                            <div id="description_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div> --}}
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="createOJTForm" id="createOJTBtn" class="btn btn-primary">
                        <span id="createBtnText">Create OJT Trainee</span>
                        <span id="createBtnSpinner" class="spinner-border spinner-border-sm ms-2" style="display: none;"
                            role="status" aria-hidden="true"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit OJT Trainee Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit OJT Trainee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editOJTForm" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="_token" id="edit_csrf_token" value="{{ csrf_token() }}">
                        <input type="hidden" name="_method" id="edit_method" value="PUT">

                        <div class="mb-3">
                            <x-form.label for="edit_modal_name" required>OJT Trainee Name</x-form.label>
                            <x-form.input type="text" name="name" id="edit_modal_name"
                                placeholder="Full Name (e.g., Juan C. Dela Cruz)" 
                                autocomplete="name" required />
                            <div id="edit_name_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div>
                        <div class="mb-3">
                            <x-form.label for="edit_modal_school">School</x-form.label>
                            <x-form.input type="text" name="school" id="edit_modal_school"
                                placeholder="e.g., University of the Philippines" 
                                autocomplete="organization" required />
                            <div id="edit_school_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div>
                        <div class="mb-3">
                            <x-form.label for="edit_modal_email_address">Email Address</x-form.label>
                            <x-form.input type="email" name="email_address" id="edit_modal_email_address"
                                placeholder="e.g., john.doe@example.com" 
                                autocomplete="email" required />
                            <div id="edit_email_address_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div>
                        <div class="mb-3">
                            <x-form.label for="edit_modal_contact_no">Contact No</x-form.label>
                            <x-form.input type="tel" name="contact_no" id="edit_modal_contact_no"
                                placeholder="e.g., 09123456789" 
                                autocomplete="tel" required />
                            <div id="edit_contact_no_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div>
                        <div class="mb-3">
                            <x-form.label for="edit_modal_start_date">Start Date</x-form.label>
                            <x-form.input type="date" name="start_date" id="edit_modal_start_date"
                                value="{{ old('start_date') }}"
                                autocomplete="off" required />
                            <div id="edit_start_date_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div>
                        <div class="mb-3">
                            <x-form.label for="edit_modal_end_date">End Date</x-form.label>
                            <x-form.input type="date" name="end_date" id="edit_modal_end_date"
                                value="{{ old('end_date') }}"
                                autocomplete="off" required />
                            <div id="edit_end_date_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div>

                        {{-- <div class="mb-3">
                            <x-form.label for="edit_modal_description">Description (Optional)</x-form.label>
                            <x-form.textarea name="description" id="edit_modal_description" rows="3"
                                placeholder="Brief description of this development tool..." />
                            <div id="edit_description_error" class="invalid-feedback d-block" style="display: none;"></div>
                        </div> --}}

                        <div class="mb-3">
                            <x-form.label for="edit_is_active">Status</x-form.label>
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
                    <button type="submit" form="editOJTForm" id="editOJTBtn" class="btn btn-primary">
                        <span id="editBtnText">Update OJT Trainee</span>
                        <span id="editBtnSpinner" class="spinner-border spinner-border-sm ms-2" style="display: none;"
                            role="status" aria-hidden="true"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection