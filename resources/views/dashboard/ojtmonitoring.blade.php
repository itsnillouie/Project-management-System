@extends('layouts/contentNavbarLayoutPMS')

@section('title', 'OJT Monitoring')

@section('page-script')
    @if(auth()->user()->hasRole('module.ojt-monitoring.view'))
    <script>
        function showAlert(message, type = 'success') {
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
            alertDiv.innerHTML = `${message}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>`;
            const content = document.querySelector('.container-p-y');
            if (content) {
                content.insertBefore(alertDiv, content.firstChild);
                setTimeout(() => { if (alertDiv.parentNode) alertDiv.remove(); }, 5000);
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            // Create form
            document.getElementById('createOJTForm').addEventListener('submit', function (e) {
                e.preventDefault();
                const form = this;
                const submitBtn = document.getElementById('createOJTBtn');
                const btnText = document.getElementById('createBtnText');
                const btnSpinner = document.getElementById('createBtnSpinner');
                submitBtn.disabled = true;
                btnText.textContent = 'Creating...';
                btnSpinner.style.display = 'inline-block';

                fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        showAlert(data.message, 'success');
                        bootstrap.Modal.getInstance(document.getElementById('createModal')).hide();
                        form.reset();
                        setTimeout(() => window.location.reload(), 1000);
                    } else {
                        showAlert('Failed to create OJT trainee. Please try again.', 'error');
                    }
                })
                .catch(() => showAlert('An error occurred. Please try again.', 'error'))
                .finally(() => {
                    submitBtn.disabled = false;
                    btnText.textContent = 'Create OJT Trainee';
                    btnSpinner.style.display = 'none';
                });
            });

            // Edit form
            document.getElementById('editOJTForm').addEventListener('submit', function (e) {
                e.preventDefault();
                const form = this;
                const submitBtn = document.getElementById('editOJTBtn');
                const btnText = document.getElementById('editBtnText');
                const btnSpinner = document.getElementById('editBtnSpinner');
                submitBtn.disabled = true;
                btnText.textContent = 'Updating...';
                btnSpinner.style.display = 'inline-block';

                fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        showAlert(data.message, 'success');
                        bootstrap.Modal.getInstance(document.getElementById('editModal')).hide();
                        setTimeout(() => window.location.reload(), 1000);
                    } else {
                        showAlert('Failed to update OJT information. Please try again.', 'error');
                    }
                })
                .catch(() => showAlert('An error occurred. Please try again.', 'error'))
                .finally(() => {
                    submitBtn.disabled = false;
                    btnText.textContent = 'Update OJT information';
                    btnSpinner.style.display = 'none';
                });
            });

            // Edit button click — populate modal
            document.addEventListener('click', function (e) {
                if (e.target.closest('.editBtn')) {
                    const btn = e.target.closest('.editBtn');
                    const form = document.getElementById('editOJTForm');
                    form.action = `/ojt-management/${btn.dataset.id}`;
                    document.getElementById('edit_modal_name').value = btn.dataset.name;
                    document.getElementById('edit_modal_school').value = btn.dataset.school;
                    document.getElementById('edit_modal_email_address').value = btn.dataset.email_address;
                    document.getElementById('edit_modal_contact_no').value = btn.dataset.contact_no;
                    document.getElementById('edit_is_active').checked = btn.dataset.is_active === '1';
                    document.getElementById('edit_modal_start_date').value = btn.dataset.start_date;
                    document.getElementById('edit_modal_end_date').value = btn.dataset.end_date;
                }
            });
        });

        function deleteOJT(id, name) {
            if (confirm(`Are you sure you want to delete "${name}"? This action cannot be undone.`)) {
                fetch(`/ojt-management/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        showAlert(data.message, 'success');
                        setTimeout(() => window.location.reload(), 1000);
                    } else {
                        showAlert(data.message, 'error');
                    }
                })
                .catch(() => showAlert('An error occurred. Please try again.', 'error'));
            }
        }
    </script>
    @endif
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
                <h4 class="mb-0 fw-bold">OJT Monitoring</h4>
                @if(auth()->user()->hasRole('module.ojt-monitoring.view'))
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                        <i class='bx bx-plus me-1'></i>Add Trainee
                    </button>
                @endif
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <x-card title="">
                @if(isset($ojts) && $ojts && $ojts->count() > 0)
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
                                    @if(auth()->user()->hasRole('module.ojt-monitoring.view'))
                                        <th class="text-end">Actions</th>
                                    @endif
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
                                        @if(auth()->user()->hasRole('module.ojt-monitoring.view'))
                                            <td class="text-end">
                                                <div class="d-flex gap-2 justify-content-end">
                                                    <button class="btn btn-sm btn-outline-primary editBtn"
                                                        data-id="{{ $ojt->id }}"
                                                        data-name="{{ $ojt->name }}"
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
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-center mt-4">
                        {{ $ojts->links('pagination::bootstrap-5') }}
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <p class="mb-0">No OJT trainees found.</p>
                    </div>
                @endif
            </x-card>
        </div>
    </div>

    @if(auth()->user()->hasRole('module.ojt-monitoring.view'))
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
                        <div class="mb-3">
                            <x-form.label for="modal_name" required>OJT Trainee Name</x-form.label>
                            <x-form.input type="text" name="name" id="modal_name" placeholder="Full Name (e.g., Juan C. Dela Cruz)" autocomplete="name" required />
                        </div>
                        <div class="mb-3">
                            <x-form.label for="modal_school">School</x-form.label>
                            <x-form.input type="text" name="school" id="modal_school" placeholder="e.g., University of the Philippines" autocomplete="organization" required />
                        </div>
                        <div class="mb-3">
                            <x-form.label for="modal_email_address">Email Address</x-form.label>
                            <x-form.input type="email" name="email_address" id="modal_email_address" placeholder="e.g., john.doe@example.com" autocomplete="email" required />
                        </div>
                        <div class="mb-3">
                            <x-form.label for="modal_contact_no">Contact No</x-form.label>
                            <x-form.input type="tel" name="contact_no" id="modal_contact_no" placeholder="e.g., 09123456789" autocomplete="tel" required />
                        </div>
                        <div class="mb-3">
                            <x-form.label for="modal_start_date">Start Date</x-form.label>
                            <x-form.input type="date" name="start_date" id="modal_start_date" autocomplete="off" required />
                        </div>
                        <div class="mb-3">
                            <x-form.label for="modal_end_date">End Date</x-form.label>
                            <x-form.input type="date" name="end_date" id="modal_end_date" autocomplete="off" required />
                        </div>
                        <div class="mb-3">
                            <x-form.label for="modal_is_active">Status</x-form.label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="modal_is_active" checked>
                                <label class="form-check-label" for="modal_is_active">Active</label>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="createOJTForm" id="createOJTBtn" class="btn btn-primary">
                        <span id="createBtnText">Create OJT Trainee</span>
                        <span id="createBtnSpinner" class="spinner-border spinner-border-sm ms-2" style="display: none;" role="status" aria-hidden="true"></span>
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
                        <div class="mb-3">
                            <x-form.label for="edit_modal_name" required>OJT Trainee Name</x-form.label>
                            <x-form.input type="text" name="name" id="edit_modal_name" placeholder="Full Name (e.g., Juan C. Dela Cruz)" autocomplete="name" required />
                        </div>
                        <div class="mb-3">
                            <x-form.label for="edit_modal_school">School</x-form.label>
                            <x-form.input type="text" name="school" id="edit_modal_school" placeholder="e.g., University of the Philippines" autocomplete="organization" required />
                        </div>
                        <div class="mb-3">
                            <x-form.label for="edit_modal_email_address">Email Address</x-form.label>
                            <x-form.input type="email" name="email_address" id="edit_modal_email_address" placeholder="e.g., john.doe@example.com" autocomplete="email" required />
                        </div>
                        <div class="mb-3">
                            <x-form.label for="edit_modal_contact_no">Contact No</x-form.label>
                            <x-form.input type="tel" name="contact_no" id="edit_modal_contact_no" placeholder="e.g., 09123456789" autocomplete="tel" required />
                        </div>
                        <div class="mb-3">
                            <x-form.label for="edit_modal_start_date">Start Date</x-form.label>
                            <x-form.input type="date" name="start_date" id="edit_modal_start_date" autocomplete="off" required />
                        </div>
                        <div class="mb-3">
                            <x-form.label for="edit_modal_end_date">End Date</x-form.label>
                            <x-form.input type="date" name="end_date" id="edit_modal_end_date" autocomplete="off" required />
                        </div>
                        <div class="mb-3">
                            <x-form.label for="edit_is_active">Status</x-form.label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="edit_is_active">
                                <label class="form-check-label" for="edit_is_active">Active</label>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="editOJTForm" id="editOJTBtn" class="btn btn-primary">
                        <span id="editBtnText">Update OJT information</span>
                        <span id="editBtnSpinner" class="spinner-border spinner-border-sm ms-2" style="display: none;" role="status" aria-hidden="true"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
    
@endsection