@extends('layouts.contentNavbarLayoutPMS')

@section('title', 'Project Members')

@section('vendor-style')
  @vite('resources/assets/vendor/libs/apex-charts/apex-charts.scss')
  <!-- DataTables CSS -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
  <link rel="stylesheet" type="text/css"
    href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.dataTables.min.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">
@endsection

@section('vendor-script')
  @vite('resources/assets/vendor/libs/apex-charts/apexcharts.js')
  <script>

  </script>
@endsection

@section('page-script')
  <style>
    .designation-picker {
      position: relative;
    }

    .designation-picker-toggle {
      width: 100%;
      min-height: 42px;
      cursor: pointer;
      user-select: none;
    }

    .designation-picker-menu {
      position: absolute;
      top: calc(100% + 6px);
      left: 0;
      right: 0;
      z-index: 1055;
      background: var(--bs-body-bg);
      border: 1px solid var(--bs-border-color);
      border-radius: 0.5rem;
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.2);
    }

    .designation-options {
      max-height: 180px;
      overflow-y: auto;
    }

    .designation-option {
      cursor: pointer;
    }

    .designation-option:hover {
      background: rgba(var(--bs-primary-rgb), 0.08);
    }

    .designation-selected-chips {
      display: flex;
      flex-wrap: wrap;
      gap: 0.35rem;
    }

    .designation-chip-truncate {
      max-width: 220px;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .member-update-status {
      min-height: 20px;
    }

    .more-designations-trigger {
      cursor: pointer;
      border: 0;
    }

    .designation-popover-list {
      margin: 0;
      padding-left: 1rem;
    }

    .designation-popover-list li {
      margin-bottom: 0.2rem;
      font-size: 0.82rem;
    }

    .designation-popover {
      position: absolute;
      z-index: 2000;
      min-width: 240px;
      max-width: 340px;
      background: var(--bs-body-bg);
      border: 1px solid var(--bs-border-color);
      border-radius: 0.5rem;
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.2);
      padding: 0.6rem 0.7rem;
    }

    .designation-popover-title {
      font-size: 0.82rem;
      font-weight: 600;
      margin-bottom: 0.35rem;
      color: var(--bs-body-color);
    }
  </style>

  <script>

  </script>
@endsection

@section('content')
  @if(session('success'))
    <x-alert type="success">
      {{ session('success') }}
    </x-alert>
  @endif

  <!-- Project Header -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
          <div class="me-3 flex-shrink-0"
            style="width: 24px; height: 24px; background-color: {{ $project->color }}; border-radius: 50%;"></div>
          <h4 class="mb-0 fw-bold">{{ $project->name }} - Members</h4>
        </div>
        <div class="d-flex align-items-center gap-3">
          <a href="{{ route('todos.index', ['project' => $project->id]) }}" class="btn btn-outline-secondary btn-sm">
            <i class='bx bx-arrow-back me-1'></i>Back to Project
          </a>
          <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class='bx bx-arrow-back me-1'></i>All Projects
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <!-- Current Members -->
    <div class="col-lg-8 mb-4">
      <x-card title="Current Members">
        @if(auth()->user()->canPerformCRUD() && $project->canManage(Auth::id()))
          <div class="d-flex flex-column flex-lg-row align-items-lg-end justify-content-between gap-2 mb-3">
            <div class="d-flex flex-column flex-md-row gap-2">
              <div>
                <label for="member_role_filter" class="form-label small mb-1">Filter by Role</label>
                <select id="member_role_filter" class="form-select form-select-sm">
                  <option value="">All Roles</option>
                  <option value="manager">Manager</option>
                  <option value="lead">Admin</option>
                  <option value="member">Member</option>
                  <option value="owner">Owner</option>
                </select>
              </div>
              <div>
                <label for="member_designation_filter" class="form-label small mb-1">Filter by Designation</label>
                <select id="member_designation_filter" class="form-select form-select-sm">
                  <option value="">All Designations</option>
                  <option value="__none__">No Designation</option>
                  @foreach($designations as $designation)
                    <option value="{{ $designation->id }}">{{ $designation->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <button type="button" id="update_all_top" class="btn btn-sm btn-primary align-self-lg-start">
              <i class='bx bx-save me-1'></i>Update All
            </button>
          </div>
          <div id="member_update_status" class="member-update-status text-muted small mb-2"></div>
        @endif

        <div class="d-flex flex-column gap-3">
          @foreach($members as $member)
            <div class="member-card p-3 rounded border border-secondary-subtle"
              data-role="{{ $member->role }}"
              data-designations="{{ $member->designations->pluck('id')->join(',') }}">
              <div class="d-flex align-items-start justify-content-between gap-2">
                <div class="d-flex align-items-center">
                  <div class="me-3 d-flex align-items-center justify-content-center bg-primary bg-opacity-10 rounded-circle flex-shrink-0"
                    style="width: 32px; height: 32px; min-width: 32px; min-height: 32px;">
                    <span class="text-primary fw-medium small">
                      {{ strtoupper(substr($member->user->name, 0, 1)) }}
                    </span>
                  </div>
                  <div>
                    <p class="mb-1 fw-medium">{{ $member->user->name }}</p>
                    <p class="text-muted small mb-0">{{ $member->user->email }}</p>
                    @if($member->designations->isNotEmpty())
                      <div class="d-flex flex-wrap gap-1 mt-1">
                        @foreach($member->designations->take(3) as $designation)
                          <span class="badge bg-label-primary small fw-normal px-2 py-1 designation-chip-truncate" title="{{ $designation->name }}">{{ $designation->name }}</span>
                        @endforeach
                        @if($member->designations->count() > 3)
                          <button
                            type="button"
                            class="badge bg-label-secondary small fw-normal px-2 py-1 more-designations-trigger"
                            data-designations='@json($member->designations->slice(3)->pluck("name")->values())'
                            aria-expanded="false">
                            +{{ $member->designations->count() - 3 }} more
                          </button>
                        @endif
                      </div>
                    @endif
                  </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                  @if($member->isOwner())
                    <span class="badge bg-danger">Owner</span>
                  @else
                    <span class="badge {{ $member->role === 'lead' ? 'bg-primary' : 'bg-warning' }}">
                      {{ $member->role === 'lead' ? 'Admin' : ucfirst($member->role) }}
                    </span>
                  @endif

                  @if(auth()->user()->canPerformCRUD() && $project->canManage(Auth::id()) && !$member->isOwner())
                    <form action="{{ route('project-members.destroy', [$project, $member]) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Are you sure you want to remove this member?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove Member">
                        <i class='bx bx-trash'></i>
                      </button>
                    </form>
                  @endif
                </div>
              </div>

              @if(auth()->user()->canPerformCRUD() && $project->canManage(Auth::id()))
                <form action="{{ route('project-members.update', [$project, $member]) }}" method="POST" class="member-update-form mt-3 d-flex flex-wrap align-items-start gap-2" data-member-id="{{ $member->id }}">
                  @csrf
                  @method('PUT')

                  @if(!$member->isOwner())
                    <select name="role" class="form-select form-select-sm" style="width: 130px;">
                      <option value="manager" {{ $member->role === 'manager' ? 'selected' : '' }}>Manager</option>
                      <option value="lead" {{ $member->role === 'lead' ? 'selected' : '' }}>Admin</option>
                      <option value="member" {{ $member->role === 'member' ? 'selected' : '' }}>Member</option>
                    </select>
                  @endif

                  <div class="designation-picker flex-grow-1 member-designation-picker" id="member_designation_picker_{{ $member->id }}" data-member-id="{{ $member->id }}" style="min-width: 260px;">
                    <button type="button" class="form-select form-select-sm text-start d-flex align-items-center justify-content-between designation-picker-toggle" id="member_designation_toggle_{{ $member->id }}" aria-expanded="false">
                      <span id="member_designation_label_{{ $member->id }}">No designation selected</span>
                      <i class='bx bx-chevron-down'></i>
                    </button>

                    <div class="designation-picker-menu p-2 d-none" id="member_designation_menu_{{ $member->id }}">
                      <input type="text" id="member_designation_search_{{ $member->id }}" class="form-control form-control-sm mb-2" placeholder="Search designation...">
                      <div class="d-flex gap-2 mb-2">
                        <button type="button" class="btn btn-sm btn-label-primary" id="member_designation_select_all_{{ $member->id }}">Select all</button>
                        <button type="button" class="btn btn-sm btn-label-secondary" id="member_designation_clear_{{ $member->id }}">Clear</button>
                      </div>
                      <div class="designation-options" id="member_designation_options_{{ $member->id }}">
                        @foreach($designations as $designation)
                          <label class="designation-option d-flex align-items-center gap-2 px-2 py-1 rounded" data-label="{{ strtolower($designation->name) }}">
                            <input class="form-check-input mt-0 designation-checkbox" type="checkbox" name="designation_ids[]" value="{{ $designation->id }}" {{ $member->designations->contains('id', $designation->id) ? 'checked' : '' }}>
                            <span class="small designation-chip-truncate" title="{{ $designation->name }}">{{ $designation->name }}</span>
                          </label>
                        @endforeach
                      </div>
                    </div>
                  </div>

                  <button type="submit" class="btn btn-sm btn-primary member-update-btn">Update</button>
                </form>
              @endif
            </div>
          @endforeach

          @if($members->count() === 0)
            <div class="text-center py-4 text-muted">
              <p class="mb-0">No members yet.</p>
            </div>
          @endif
        </div>
      </x-card>
    </div>

    <!-- Add New Member -->
    @if(auth()->user()->canPerformCRUD() && $project->canManage(Auth::id()))
      <div class="col-lg-4 mb-4">
        <x-card title="Add New Member">
          <form action="{{ route('project-members.store', $project) }}" method="POST">
            @csrf

            <div class="d-flex justify-content-end mb-3">
              <button type="submit" class="btn btn-primary">
                <i class='bx bx-plus me-1'></i>Add Member
              </button>
            </div>

            <div class="mb-3">
              <x-form.label for="user_id" required>Select User</x-form.label>
              <select name="user_id" id="user_id" class="form-select" required>
                <option value="">Choose a user to add</option>
                @foreach($availableUsers as $user)
                  <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}{{ $user->title?->name ? ' (' . $user->title->name . ')' : '' }}{{ $user->division?->name ? ' - ' . $user->division->name : '' }}
                  </option>
                @endforeach
              </select>
              @error('user_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <x-form.label for="role" required>Role</x-form.label>
              <select name="role" id="role" class="form-select" required>
                <option value="member" {{ old('role') == 'member' ? 'selected' : '' }}>Member</option>
                <option value="lead" {{ old('role') == 'lead' ? 'selected' : '' }}>Admin</option>
                <option value="admin" style="display:none;">Legacy Admin</option>
              </select>
              @error('role')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <x-form.label for="designation_ids">Project Designation </x-form.label>
              <div class="designation-picker" id="add_designation_picker">
                <button type="button" class="form-select text-start d-flex align-items-center justify-content-between designation-picker-toggle" id="add_designation_toggle" aria-expanded="false">
                  <span id="add_designation_label">No designation selected</span>
                  <i class='bx bx-chevron-down'></i>
                </button>

                <div class="designation-picker-menu p-2 d-none" id="add_designation_menu">
                  <input type="text" id="add_designation_search" class="form-control form-control-sm mb-2" placeholder="Search designation...">
                  <div class="d-flex gap-2 mb-2">
                    <button type="button" class="btn btn-sm btn-label-primary" id="add_designation_select_all">Select all</button>
                    <button type="button" class="btn btn-sm btn-label-secondary" id="add_designation_clear">Clear</button>
                  </div>
                  <div class="designation-options" id="add_designation_options">
                    @foreach($designations as $designation)
                      <label class="designation-option d-flex align-items-center gap-2 px-2 py-1 rounded" data-label="{{ strtolower($designation->name) }}">
                        <input class="form-check-input mt-0 designation-checkbox" type="checkbox" name="designation_ids[]" value="{{ $designation->id }}" {{ in_array($designation->id, (array) old('designation_ids')) ? 'checked' : '' }}>
                        <span class="small">{{ $designation->name }}</span>
                      </label>
                    @endforeach
                  </div>
                </div>
              </div>
              <div id="add_designation_chips" class="designation-selected-chips mt-2"></div>
              <div class="form-text">Select multiple designations with checkboxes.</div>
              @error('designation_ids')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>

          </form>

          @if($availableUsers->count() === 0)
            <div class="text-center py-4 text-muted">
              <p class="small mb-0">No available users to add.</p>
            </div>
          @endif
        </x-card>
      </div>
    @endif
  </div>

  <!-- Leave Project Section (for non-owners) -->
  @if(!$project->isOwner(Auth::id()))
    <div class="row mt-4">
      <div class="col-12">
        <x-card title="Leave Project">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <p class="text-muted mb-1">If you want to leave this project, you can do so here.</p>
              <p class="text-muted small mb-0">Note: You will lose access to all project todos.</p>
            </div>
            <form action="{{ route('project-members.leave', $project) }}" method="POST" class="d-inline"
              onsubmit="return confirm('Are you sure you want to leave this project?')">
              @csrf
              <button type="submit" class="btn btn-danger">
                <i class='bx bx-exit me-1'></i>Leave Project
              </button>
            </form>
          </div>
        </x-card>
      </div>
    </div>
  @endif

  <script>
    function setupDesignationPicker(config) {
      const picker = document.getElementById(config.pickerId);
      const toggle = document.getElementById(config.toggleId);
      const menu = document.getElementById(config.menuId);
      const label = document.getElementById(config.labelId);
      const search = document.getElementById(config.searchId);
      const optionsWrap = document.getElementById(config.optionsId);
      const selectAllBtn = document.getElementById(config.selectAllId);
      const clearBtn = document.getElementById(config.clearId);
      const chips = document.getElementById(config.chipsId);

      if (!picker || !toggle || !menu || !label || !optionsWrap) return;

      const getCheckboxes = () => Array.from(optionsWrap.querySelectorAll('.designation-checkbox'));

      const updateUI = () => {
        const selected = getCheckboxes().filter(cb => cb.checked);
        label.textContent = selected.length === 0
          ? 'No designation selected'
          : `${selected.length} designation${selected.length > 1 ? 's' : ''} selected`;

        if (!chips) return;
        chips.innerHTML = '';

        selected.slice(0, 4).forEach(cb => {
          const chip = document.createElement('button');
          chip.type = 'button';
          chip.className = 'badge bg-label-primary border-0';
          chip.textContent = cb.closest('label').querySelector('span').textContent;
          chip.addEventListener('click', () => {
            cb.checked = false;
            updateUI();
          });
          chips.appendChild(chip);
        });

        if (selected.length > 4) {
          const more = document.createElement('span');
          more.className = 'badge bg-label-secondary';
          more.textContent = `+${selected.length - 4} more`;
          chips.appendChild(more);
        }
      };

      toggle.addEventListener('click', () => {
        menu.classList.toggle('d-none');
        toggle.setAttribute('aria-expanded', String(!menu.classList.contains('d-none')));
      });

      document.addEventListener('click', (e) => {
        if (!picker.contains(e.target)) {
          menu.classList.add('d-none');
          toggle.setAttribute('aria-expanded', 'false');
        }
      });

      optionsWrap.addEventListener('change', (e) => {
        if (e.target.classList.contains('designation-checkbox')) {
          updateUI();
        }
      });

      if (search) {
        search.addEventListener('input', () => {
          const term = search.value.trim().toLowerCase();
          Array.from(optionsWrap.querySelectorAll('.designation-option')).forEach(item => {
            const labelText = item.getAttribute('data-label') || '';
            item.classList.toggle('d-none', !labelText.includes(term));
          });
        });
      }

      if (selectAllBtn) {
        selectAllBtn.addEventListener('click', () => {
          getCheckboxes().forEach(cb => {
            const isVisible = !cb.closest('.designation-option').classList.contains('d-none');
            if (isVisible) cb.checked = true;
          });
          updateUI();
        });
      }

      if (clearBtn) {
        clearBtn.addEventListener('click', () => {
          getCheckboxes().forEach(cb => cb.checked = false);
          updateUI();
        });
      }

      updateUI();

      return {
        setSelected: (ids) => {
          const idSet = new Set((ids || []).map(String));
          getCheckboxes().forEach(cb => {
            cb.checked = idSet.has(cb.value);
          });
          updateUI();
        },
      };
    }

    setupDesignationPicker({
      pickerId: 'add_designation_picker',
      toggleId: 'add_designation_toggle',
      menuId: 'add_designation_menu',
      labelId: 'add_designation_label',
      searchId: 'add_designation_search',
      optionsId: 'add_designation_options',
      selectAllId: 'add_designation_select_all',
      clearId: 'add_designation_clear',
      chipsId: 'add_designation_chips',
    });

    document.querySelectorAll('.member-designation-picker').forEach((pickerEl) => {
      const memberId = pickerEl.getAttribute('data-member-id');
      setupDesignationPicker({
        pickerId: `member_designation_picker_${memberId}`,
        toggleId: `member_designation_toggle_${memberId}`,
        menuId: `member_designation_menu_${memberId}`,
        labelId: `member_designation_label_${memberId}`,
        searchId: `member_designation_search_${memberId}`,
        optionsId: `member_designation_options_${memberId}`,
        selectAllId: `member_designation_select_all_${memberId}`,
        clearId: `member_designation_clear_${memberId}`,
      });
    });

    async function submitMemberUpdateForm(form, statusEl, showPerFormState = true) {
      const submitBtn = form.querySelector('.member-update-btn');
      const originalText = submitBtn ? submitBtn.textContent : '';

      if (showPerFormState && submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Saving...';
      }

      const formData = new FormData(form);

      try {
        const response = await fetch(form.action, {
          method: 'POST',
          body: formData,
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
          },
        });

        const data = await response.json();
        if (!response.ok || !data.success) {
          throw new Error(data.message || 'Update failed');
        }

        return { ok: true, message: data.message || 'Updated' };
      } catch (error) {
        return { ok: false, message: error.message || 'Update failed' };
      } finally {
        if (showPerFormState && submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = originalText;
        }
      }
    }

    const statusEl = document.getElementById('member_update_status');
    const memberForms = Array.from(document.querySelectorAll('.member-update-form'));
    const memberCards = Array.from(document.querySelectorAll('.member-card'));

    function applyMemberFilters() {
      const roleFilter = document.getElementById('member_role_filter');
      const designationFilter = document.getElementById('member_designation_filter');
      const roleValue = roleFilter ? roleFilter.value : '';
      const designationValue = designationFilter ? designationFilter.value : '';

      memberCards.forEach((card) => {
        const cardRole = card.getAttribute('data-role') || '';
        const designationIds = (card.getAttribute('data-designations') || '')
          .split(',')
          .map((id) => id.trim())
          .filter(Boolean);

        const roleMatch = !roleValue || cardRole === roleValue;
        let designationMatch = true;

        if (designationValue === '__none__') {
          designationMatch = designationIds.length === 0;
        } else if (designationValue) {
          designationMatch = designationIds.includes(designationValue);
        }

        card.classList.toggle('d-none', !(roleMatch && designationMatch));
      });
    }

    const roleFilterEl = document.getElementById('member_role_filter');
    const designationFilterEl = document.getElementById('member_designation_filter');
    if (roleFilterEl) {
      roleFilterEl.addEventListener('change', applyMemberFilters);
    }
    if (designationFilterEl) {
      designationFilterEl.addEventListener('change', applyMemberFilters);
    }

    memberForms.forEach((form) => {
      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const result = await submitMemberUpdateForm(form, statusEl, true);

        if (statusEl) {
          statusEl.className = `member-update-status small mb-2 ${result.ok ? 'text-success' : 'text-danger'}`;
          statusEl.textContent = result.ok ? 'Member updated successfully.' : `Failed to update: ${result.message}`;
        }

        if (result.ok) {
          setTimeout(() => window.location.reload(), 500);
        }
      });
    });

    async function handleUpdateAllClick(button) {
      if (!memberForms.length) return;

      const allButtons = [document.getElementById('update_all_top')].filter(Boolean);

      allButtons.forEach((btn) => {
        btn.disabled = true;
        btn.textContent = 'Updating...';
      });

      if (statusEl) {
        statusEl.className = 'member-update-status text-muted small mb-2';
        statusEl.textContent = `Updating ${memberForms.length} member records...`;
      }

      let successCount = 0;
      let failCount = 0;

      for (const form of memberForms) {
        const result = await submitMemberUpdateForm(form, statusEl, false);
        if (result.ok) {
          successCount++;
        } else {
          failCount++;
        }
      }

      allButtons.forEach((btn) => {
        btn.disabled = false;
        btn.textContent = 'Update All';
      });

      if (statusEl) {
        statusEl.className = `member-update-status small mb-2 ${failCount === 0 ? 'text-success' : 'text-warning'}`;
        statusEl.textContent = failCount === 0
          ? `All ${successCount} members updated successfully.`
          : `Updated ${successCount} members, ${failCount} failed.`;
      }

      if (failCount === 0) {
        setTimeout(() => window.location.reload(), 500);
      }
    }

    const updateAllTop = document.getElementById('update_all_top');
    if (updateAllTop) {
      updateAllTop.addEventListener('click', () => handleUpdateAllClick(updateAllTop));
    }

    function escapeHtml(text) {
      return String(text)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    }

    let activeDesignationPopover = null;
    let activeDesignationTrigger = null;

    function closeDesignationPopover() {
      if (activeDesignationPopover) {
        activeDesignationPopover.remove();
        activeDesignationPopover = null;
      }

      if (activeDesignationTrigger) {
        activeDesignationTrigger.setAttribute('aria-expanded', 'false');
        activeDesignationTrigger = null;
      }
    }

    function openDesignationPopover(trigger) {
      closeDesignationPopover();

      let names = [];
      try {
        names = JSON.parse(trigger.getAttribute('data-designations') || '[]');
      } catch (e) {
        names = [];
      }

      const popover = document.createElement('div');
      popover.className = 'designation-popover';
      popover.innerHTML = `
        <div class="designation-popover-title">More Designations</div>
        ${names.length
          ? `<ul class="designation-popover-list">${names.map((name) => `<li>${escapeHtml(name)}</li>`).join('')}</ul>`
          : '<span class="small text-muted">No additional designations</span>'}
      `;

      document.body.appendChild(popover);

      const rect = trigger.getBoundingClientRect();
      const popoverRect = popover.getBoundingClientRect();
      const viewportPadding = 8;

      let top = rect.bottom + window.scrollY + 8;
      let left = rect.left + window.scrollX;

      if (left + popoverRect.width > window.scrollX + window.innerWidth - viewportPadding) {
        left = window.scrollX + window.innerWidth - popoverRect.width - viewportPadding;
      }

      if (left < window.scrollX + viewportPadding) {
        left = window.scrollX + viewportPadding;
      }

      if (top + popoverRect.height > window.scrollY + window.innerHeight - viewportPadding) {
        top = rect.top + window.scrollY - popoverRect.height - 8;
      }

      popover.style.top = `${top}px`;
      popover.style.left = `${left}px`;

      activeDesignationPopover = popover;
      activeDesignationTrigger = trigger;
      trigger.setAttribute('aria-expanded', 'true');
    }

    document.querySelectorAll('.more-designations-trigger').forEach((trigger) => {
      trigger.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();

        if (activeDesignationTrigger === trigger) {
          closeDesignationPopover();
        } else {
          openDesignationPopover(trigger);
        }
      });
    });

    document.addEventListener('click', (e) => {
      if (!activeDesignationPopover) return;
      const clickedInsidePopover = activeDesignationPopover.contains(e.target);
      const clickedTrigger = activeDesignationTrigger && activeDesignationTrigger.contains(e.target);
      if (!clickedInsidePopover && !clickedTrigger) {
        closeDesignationPopover();
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        closeDesignationPopover();
      }
    });

    window.addEventListener('resize', closeDesignationPopover);
    window.addEventListener('scroll', closeDesignationPopover, true);
  </script>
@endsection