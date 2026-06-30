@extends('layouts/contentNavbarLayoutPMS')

@section('title', 'Manage Divisions')

@section('vendor-style')
  @vite('resources/assets/vendor/libs/apex-charts/apex-charts.scss')
@endsection

@section('vendor-script')
  @vite('resources/assets/vendor/libs/apex-charts/apexcharts.js')
@endsection

@section('page-script')
<script>

  // Bootstrap Alert Functions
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


  // CREATE DIVISION

  function submitCreateForm() {
    const form = document.getElementById('createDivisionForm');
    const formData = new FormData(form);
    const submitBtn = document.getElementById('createDivisionBtn');
    const btnText = document.getElementById('createBtnText');
    const btnSpinner = document.getElementById('createBtnSpinner');

    submitBtn.disabled = true;
    btnText.textContent = 'Creating...';
    btnSpinner.classList.remove('d-none');

    document.getElementById('name_error').classList.add('d-none');
    document.getElementById('description_error').classList.add('d-none');

    fetch(form.action, {
      method: 'POST',
      body: formData,
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showAlert(data.message, 'success');
          bootstrap.Modal.getInstance(document.getElementById('createModal')).hide();
          form.reset();
          setTimeout(() => location.reload(), 1000);
        } else {
          showAlert('Failed to create division. Please try again.', 'error');
        }
      })
      .catch(() => showAlert('An error occurred. Please try again.', 'error'))
      .finally(() => {
        submitBtn.disabled = false;
        btnText.textContent = 'Create Division';
        btnSpinner.classList.add('d-none');
      });
  }


  // TOGGLE DIVISION 

 function toggleDivision(id) {
  fetch(`/divisions/${id}/toggle`, {
    method: 'PATCH',
    credentials: 'same-origin', // 👈 IMPORTANT FIX
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
      'X-Requested-With': 'XMLHttpRequest',
      'Accept': 'application/json'
    }
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      showAlert(data.message, 'success');
      setTimeout(() => location.reload(), 600);
    } else {
      showAlert('Failed to update division status', 'error');
    }
  })
  .catch(() => showAlert('Server error', 'error'));
}


  // TOGGLE SECTION

  function toggleSection(id) {
    fetch(`/sections/${id}/toggle`, {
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
          showAlert('Failed to update section status', 'error');
        }
      })
      .catch(() => showAlert('Server error', 'error'));
  }


  // CREATE SECTION

  function submitCreateSectionForm() {
    const form = document.getElementById('createSectionForm');
    const formData = new FormData(form);
    const submitBtn = document.getElementById('createSectionBtn');
    const btnText = document.getElementById('createSectionBtnText');
    const btnSpinner = document.getElementById('createSectionBtnSpinner');

    submitBtn.disabled = true;
    btnText.textContent = 'Creating...';
    btnSpinner.classList.remove('d-none');

    fetch(form.action, {
      method: 'POST',
      body: formData,
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showAlert(data.message, 'success');
          bootstrap.Modal.getInstance(document.getElementById('createSectionModal')).hide();
          form.reset();
          setTimeout(() => location.reload(), 1000);
        } else {
          showAlert('Failed to create section. Please try again.', 'error');
        }
      })
      .catch(() => showAlert('An error occurred. Please try again.', 'error'))
      .finally(() => {
        submitBtn.disabled = false;
        btnText.textContent = 'Create Section';
        btnSpinner.classList.add('d-none');
      });
  }


  // EDIT DIVISION

  function submitEditForm() {
    const form = document.getElementById('editDivisionForm');
    const formData = new FormData(form);
    const submitBtn = document.getElementById('editDivisionBtn');
    const btnText = document.getElementById('editBtnText');
    const btnSpinner = document.getElementById('editBtnSpinner');

    submitBtn.disabled = true;
    btnText.textContent = 'Updating...';
    btnSpinner.classList.remove('d-none');

    fetch(form.action, {
      method: 'POST',
      body: formData,
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showAlert(data.message, 'success');
          bootstrap.Modal.getInstance(document.getElementById('editModal')).hide();
          setTimeout(() => location.reload(), 1000);
        } else {
          showAlert('Failed to update division. Please try again.', 'error');
        }
      })
      .catch(() => showAlert('An error occurred. Please try again.', 'error'))
      .finally(() => {
        submitBtn.disabled = false;
        btnText.textContent = 'Update Division';
        btnSpinner.classList.add('d-none');
      });
  }

  // EDIT SECTION

  function submitEditSectionForm() {
    const form = document.getElementById('editSectionForm');
    const formData = new FormData(form);
    const submitBtn = document.getElementById('editSectionBtn');
    const btnText = document.getElementById('editSectionBtnText');
    const btnSpinner = document.getElementById('editSectionBtnSpinner');

    submitBtn.disabled = true;
    btnText.textContent = 'Updating...';
    btnSpinner.classList.remove('d-none');

    fetch(form.action, {
      method: 'POST',
      body: formData,
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showAlert(data.message, 'success');
          bootstrap.Modal.getInstance(document.getElementById('editSectionModal')).hide();
          setTimeout(() => location.reload(), 1000);
        } else {
          showAlert('Failed to update section. Please try again.', 'error');
        }
      })
      .catch(() => showAlert('An error occurred. Please try again.', 'error'))
      .finally(() => {
        submitBtn.disabled = false;
        btnText.textContent = 'Update Section';
        btnSpinner.classList.add('d-none');
      });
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
        <div>
          <h4 class="mb-0 fw-bold">Manage Divisions</h4>
          <p class="text-muted mb-0">Create, edit and manage divisions and sections</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Division Management Card -->
  <div class="row">
    <div class="col-12 mb-4">
      <!-- Division Management -->
      <x-card title="Division Management">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h5 class="mb-0 fw-medium">Create, Edit & Delete Divisions</h5>
          <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createModal">
            <i class='bx bx-plus me-1'></i>Add Division
          </button>
        </div>

        @if($divisions->count() > 0)
          <div class="table-responsive">
            <table class="table table-hover">
              <thead class="table-light">
                <tr>
                  <th>Name</th>
                  <th>Status</th>
                  <th>Users</th>
                  <th class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody>
                @foreach($divisions as $division)
                  <tr>
                    <td class="fw-medium">{{ $division->name }}</td>
                    <td>
                      @if($division->is_active)
                        <span class="badge bg-success">Active</span>
                      @else
                        <span class="badge bg-danger">Inactive</span>
                      @endif
                    </td>
                    <td class="text-muted">{{ $division->users_count }} users</td>
                    <td class="text-end">
                    <div class="d-flex gap-2 justify-content-end">

                      <!--  Edit Button -->
                      <button class="btn btn-sm btn-outline-primary editDivisionBtn"
                        data-id="{{ $division->id }}"
                        data-name="{{ $division->name }}"
                        data-description="{{ $division->description }}"
                        data-active="{{ $division->is_active ? '1' : '0' }}"
                        data-bs-toggle="modal"
                        data-bs-target="#editModal"
                        title="Edit Division">
                        <i class='bx bx-edit'></i>
                      </button>

                      <!--  Toggle Button -->
                      <button 
                        class="btn btn-sm {{ $division->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}"
                        onclick="toggleDivision({{ $division->id }})"
                        title="{{ $division->is_active ? 'Inactive' : 'Activate' }}"
                      >
                        @if($division->is_active)
                          <i class='bx bx-toggle-left'></i>
                        @else
                          <i class='bx bx-toggle-right'></i>
                        @endif
                      </button>

                    </div>
                  </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @else
          <div class="text-center py-4 text-muted">
            <p class="mb-0">No divisions found. Create your first division to get started!</p>
          </div>
        @endif
      </x-card>
    </div>
  </div>

  <!-- Section Management Card -->
    <div class="row">
      <div class="col-12 mb-4">
        <!-- Section Management -->
        <x-card title="Section Management">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0 fw-medium">Create, Edit & Delete Sections</h5>
            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#createSectionModal">
              <i class='bx bx-plus me-1'></i>Add Section
            </button>
          </div>

          @if($divisions->count() > 0)
            <div class="row g-3">
              @foreach($divisions as $division)
                <div class="col-12">
                  <div class="card border">
                    <div class="card-header d-flex justify-content-between align-items-center">
                      <h6 class="mb-0 fw-medium">{{ $division->name }}</h6>
                      <span class="badge bg-primary">{{ $division->sections_count }} sections</span>
                    </div>
                    <div class="card-body">

                     @if($division->sections->count() > 0)

                  <div class="table-responsive">
                  <table class="table table-hover table-sm align-middle w-100">
                      
                    <thead class="table-light">
                  <tr>
                    <th style="width: 50%">Section Name</th>
                    <th class="text-end" style="width: 15%">Status</th>
                    <th class="text-end" style="width: 15%">Users</th>
                    <th class="text-end" style="width: 20%">Actions</th>
                  </tr>
                </thead>

      <tbody>
        @foreach($division->sections as $section)
          <tr>

            {{-- Name --}}
            <td class="fw-medium">
              {{ $section->name }}
            </td>

            {{-- Status --}}
            <td class="text-end">
              @if($section->is_active)
                <span class="badge bg-success">Active</span>
              @else
                <span class="badge bg-danger">Inactive</span>
              @endif
            </td>

            {{-- Users --}}
            <td class="text-end text-muted">
              {{ $section->users->count() }} users
            </td>

            {{-- Actions --}}
            <td class="text-end">
              <div class="d-flex gap-2 justify-content-end">

                <button class="btn btn-sm btn-outline-warning editSectionBtn"
                  data-id="{{ $section->id }}"
                  data-name="{{ $section->name }}"
                  data-description="{{ $section->description }}"
                  data-division-id="{{ $section->division_id }}"
                  data-active="{{ $section->is_active ? '1' : '0' }}"
                  data-bs-toggle="modal"
                  data-bs-target="#editSectionModal"
                  title="Edit Section">
                  <i class='bx bx-edit'></i>
                </button>

                <button 
                  class="btn btn-sm {{ $section->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}"
                  onclick="toggleSection({{ $section->id }})"
                  title="{{ $section->is_active ? 'Deactivate' : 'Activate' }}"
                >
                  @if($section->is_active)
                    <i class='bx bx-toggle-left'></i>
                  @else
                    <i class='bx bx-toggle-right'></i>
                  @endif
                </button>

              </div>
            </td>

          </tr>
        @endforeach
      </tbody>

    </table>
  </div>

                @else
                  <div class="text-center py-3 text-muted">
                    <p class="mb-0 small">No sections found for this division.</p>
                  </div>
                @endif
                                    </div>
                                  </div>
                                </div>
                              @endforeach
                            </div>
                          @else
                            <div class="text-center py-4 text-muted">
                              <p class="mb-0">No divisions found. Create divisions first to manage sections.</p>
                            </div>
                          @endif
                        </x-card>
                      </div>
                    </div>

  <!-- Create Division Modal -->
  <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="createModalLabel">Create New Division</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <form id="createDivisionForm" action="{{ route('divisions.store') }}" method="POST">
            @csrf

            <div class="mb-3">
              <x-form.label for="modal_name">Division Name</x-form.label>
              <x-form.input type="text" name="name" id="modal_name" required
                placeholder="e.g., IT Division, HR Division, Finance Division" value="{{ old('name') }}" />
              <div id="name_error" class="invalid-feedback d-none"></div>
            </div>

            <div class="mb-3">
              <x-form.label for="modal_description">Description (Optional)</x-form.label>
              <x-form.textarea name="description" id="modal_description" rows="3"
                placeholder="Brief description of this division...">{{ old('description') }}</x-form.textarea>
              <div id="description_error" class="invalid-feedback d-none"></div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" onclick="submitCreateForm()" id="createDivisionBtn" class="btn btn-primary">
            <span id="createBtnText">Create Division</span>
            <span id="createBtnSpinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status"
              aria-hidden="true"></span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Division Modal -->
  <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Division</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editDivisionForm" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
              <x-form.label for="edit_modal_name">Division Name</x-form.label>
              <x-form.input type="text" name="name" id="edit_modal_name" required
                placeholder="e.g., IT Division, HR Division, Finance Division" />
              <div id="edit_name_error" class="invalid-feedback d-none"></div>
            </div>

            <div class="mb-3">
              <x-form.label for="edit_modal_description">Description (Optional)</x-form.label>
              <x-form.textarea name="description" id="edit_modal_description" rows="3"
                placeholder="Brief description of this division..."></x-form.textarea>
              <div id="edit_description_error" class="invalid-feedback d-none"></div>
            </div>

            <div class="mb-3">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="edit_is_active">
                <label class="form-check-label" for="edit_is_active">
                  Active
                </label>
              </div>
              <div id="edit_is_active_error" class="invalid-feedback d-none"></div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" onclick="submitEditForm()" id="editDivisionBtn" class="btn btn-primary">
            <span id="editBtnText">Update Division</span>
            <span id="editBtnSpinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status"
              aria-hidden="true"></span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Create Section Modal -->
  <div class="modal fade" id="createSectionModal" tabindex="-1" aria-labelledby="createSectionModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="createSectionModalLabel">Create New Section</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="createSectionForm" action="{{ route('sections.store') }}" method="POST">
            @csrf

            <div class="mb-3">
              <x-form.label for="section_modal_name">Section Name</x-form.label>
              <x-form.input type="text" name="name" id="section_modal_name" required
                placeholder="e.g., Software Development, Recruitment, Accounting" value="{{ old('name') }}" />
              <div id="section_name_error" class="invalid-feedback d-none"></div>
            </div>

            <div class="mb-3">
              <x-form.label for="section_modal_division_id">Division</x-form.label>
              <select name="division_id" id="section_modal_division_id" class="form-select" required>
                <option value="">Choose a division...</option>
                @foreach($divisions as $division)
                  <option value="{{ $division->id }}">{{ $division->name }}</option>
                @endforeach
              </select>
              <div id="section_division_error" class="invalid-feedback d-none"></div>
            </div>

            <div class="mb-3">
              <x-form.label for="section_modal_description">Description (Optional)</x-form.label>
              <x-form.textarea name="description" id="section_modal_description" rows="3"
                placeholder="Brief description of this section...">{{ old('description') }}</x-form.textarea>
              <div id="section_description_error" class="invalid-feedback d-none"></div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" onclick="submitCreateSectionForm()" id="createSectionBtn" class="btn btn-warning">
            <span id="createSectionBtnText">Create Section</span>
            <span id="createSectionBtnSpinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status"
              aria-hidden="true"></span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit Section Modal -->
  <div class="modal fade" id="editSectionModal" tabindex="-1" aria-labelledby="editSectionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editSectionModalLabel">Edit Section</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editSectionForm" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
              <x-form.label for="edit_section_modal_name">Section Name</x-form.label>
              <x-form.input type="text" name="name" id="edit_section_modal_name" required
                placeholder="e.g., Software Development, Recruitment, Accounting" />
              <div id="edit_section_name_error" class="invalid-feedback d-none"></div>
            </div>

            <div class="mb-3">
              <x-form.label for="edit_section_modal_division_id">Division</x-form.label>
              <select name="division_id" id="edit_section_modal_division_id" class="form-select" required>
                <option value="">Choose a division...</option>
                @foreach($divisions as $division)
                  <option value="{{ $division->id }}">{{ $division->name }}</option>
                @endforeach
              </select>
              <div id="edit_section_division_error" class="invalid-feedback d-none"></div>
            </div>

            <div class="mb-3">
              <x-form.label for="edit_section_modal_description">Description (Optional)</x-form.label>
              <x-form.textarea name="description" id="edit_section_modal_description" rows="3"
                placeholder="Brief description of this section..."></x-form.textarea>
              <div id="edit_section_description_error" class="invalid-feedback d-none"></div>
            </div>

            <div class="mb-3">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="edit_section_is_active">
                <label class="form-check-label" for="edit_section_is_active">
                  Active
                </label>
              </div>
              <div id="edit_section_is_active_error" class="invalid-feedback d-none"></div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" onclick="submitEditSectionForm()" id="editSectionBtn" class="btn btn-warning">
            <span id="editSectionBtnText">Update Section</span>
            <span id="editSectionBtnSpinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status"
              aria-hidden="true"></span>
          </button>
        </div>
      </div>
    </div>
  </div>



@endsection