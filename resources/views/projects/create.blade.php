@extends('layouts/contentNavbarLayoutPMS')

@section('title', 'Create Project')

@section('vendor-style')
  @vite('resources/assets/vendor/libs/apex-charts/apex-charts.scss')
@endsection

@section('vendor-script')
  @vite('resources/assets/vendor/libs/apex-charts/apexcharts.js')
@endsection

@section('page-script')
  @vite('resources/assets/js/dashboards-analytics.js')
@endsection

@section('content')
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Create New Project</h5>
          <small class="text-muted">Fill in the details below to create a new project</small>
        </div>
        <div class="card-body">
          <form action="{{ route('projects.store') }}" method="POST">
            @csrf

            <div class="row">
              <div class="col-md-6 mb-4">
                <x-form.label for="name" required>Project Name</x-form.label>
                <x-form.input type="text" name="name" id="name" 
                  placeholder="Enter project name" value="{{ old('name') }}" required />
                @error('name')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6 mb-4">
                <x-form.label for="description">Description</x-form.label>
                <x-form.textarea name="description" id="description" rows="3"
                  placeholder="Enter project description" value="{{ old('description') }}" />
                @error('description')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-4">
                <x-form.label for="start_date" required>Start Date</x-form.label>
                <x-form.input type="date" name="start_date" id="start_date" 
                  value="{{ old('start_date') }}" required />
                @error('start_date')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6 mb-4">
                <x-form.label for="target_date" required>Target Date</x-form.label>
                <x-form.input type="date" name="target_date" id="target_date" 
                  value="{{ old('target_date') }}" required />
                @error('target_date')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="row">
              <div class="col-md-4 mb-4">
                <x-form.label for="project_type_id" required>Project Type</x-form.label>
                <x-form.select name="project_type_id" id="project_type_id" 
                  :options="\App\Models\ProjectType::active()->orderBy('name')->get()->map(function($type) {
                    return ['value' => $type->id, 'text' => $type->name];
                  })->toArray()"
                  value="{{ old('project_type_id') }}" 
                  placeholder="Select Project Type" required />
                @error('project_type_id')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-4 mb-4">
                <x-form.label for="project_category_id" required>Project Classification</x-form.label>
                <x-form.select name="project_category_id" id="project_category_id" 
                  :options="\App\Models\ProjectCategory::active()->orderBy('name')->get()->map(function($category) {
                    return ['value' => $category->id, 'text' => $category->name];
                  })->toArray()"
                  value="{{ old('project_category_id') }}" 
                  placeholder="Select Project Classification" required />
                @error('project_category_id')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-4 mb-4">
                <x-form.label for="project_status_id" required>Project Status</x-form.label>
                <x-form.select name="project_status_id" id="project_status_id" 
                  :options="\App\Models\ProjectStatus::active()->orderBy('name')->get()->map(function($status) {
                    return ['value' => $status->id, 'text' => $status->name, 'data-color' => $status->color];
                  })->toArray()"
                 value="{{ old('project_status_id', \App\Models\ProjectStatus::where('name', 'On Going')->first()->id ?? 0) }}" 
                   required />
                @error('project_status_id')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="row">
              <div class="col-12 mb-4">
                <x-form.label for="project_owner" required>Project Unit</x-form.label>
                @php
                  $projectUnits = [
                    'National Headquarters, PNP',
                    'Office of The Chief, PNP',
                    'Office of The Deputy Chief for Admin',
                    'Office of The Deputy Chief for Operation',
                    'Office of The Chief of Directorial Staff',
                    'Internal Affairs Service',
                    'Directorate For Personnel & Records Management',
                    'Directorate for Intelligence',
                    'Directorate for Operation',
                    'Directorate for Logistics',
                    'Directorate for Plans',
                    'Directorate for Comptrollership',
                    'Directorate for Police Community Relations',
                    'Directorate for Invest & Detective Management',
                    'Directorate for Human Resource & Doctrine Developr',
                    'Directorate for Research & Development',
                    'Personnel Holding & Accounting Unit DPRM',
                    'Directorate for Integrated Police Operations, Western',
                    'Directorate for Integrated Police Operations, Eastern',
                    'Directorate for Integrated Police Operations, Visayas',
                    'Directorate for Integrated Police Operations, Northerr',
                    'Directorate for Integrated Police Operations, Southerr',
                    'Directorate for Information & Communication Techno',
                    'Logistic Support Service',
                    'Information Technology Management Service',
                  ];
                  $selectedProjectUnit = old('project_owner');
                @endphp
                <div class="project-unit-picker" data-project-unit-picker>
                  <input type="hidden" name="project_owner" id="project_owner_value" value="{{ $selectedProjectUnit }}" required>
                  <button type="button" id="project_owner" class="form-select text-start d-flex align-items-center justify-content-between @error('project_owner') is-invalid @enderror" data-project-unit-toggle aria-expanded="false">
                    <span data-project-unit-label>{{ $selectedProjectUnit ?: 'Select Unit' }}</span>
                  </button>
                  <div class="project-unit-menu" data-project-unit-menu hidden>
                    @foreach($projectUnits as $projectUnit)
                      <button type="button" class="project-unit-option {{ $selectedProjectUnit === $projectUnit ? 'is-selected' : '' }}" data-project-unit-option data-value="{{ $projectUnit }}">
                        {{ $projectUnit }}
                      </button>
                    @endforeach
                  </div>
                </div>
                <div class="form-text">Select the office or division that will own this project.</div>
                @error('project_owner')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-4">
                <x-form.label for="priority" required>Project Priority</x-form.label>
                <x-form.select name="priority" id="priority" 
                  :options="[
                    ['value' => 'low', 'text' => 'Low'],
                    ['value' => 'medium', 'text' => 'Medium'],
                    ['value' => 'high', 'text' => 'High']
                  ]"
                  value="{{ old('priority', 'medium') }}" 
                  placeholder="Select Priority" required />
                <div class="form-text">Set the priority level for this project.</div>
                @error('priority')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6 mb-4">
                <x-form.label for="assigned_to">Project Team Composition</x-form.label>
                <div class="searchable-multi-select">
                  <input type="search" class="form-control searchable-multi-select-search" placeholder="Search team members..." aria-label="Search team members" />
                  <select class="form-select searchable-multi-select-select @error('assigned_to') is-invalid @enderror" name="assigned_to[]" id="assigned_to" multiple>
                    <option value="">Select Users (Optional)</option>
                    @foreach($users as $user)
                      <option value="{{ $user->id }}" {{ in_array($user->id, old('assigned_to', [])) ? 'selected' : '' }}>
                        {{ $user->name }}{{ $user->title ? ' (' . $user->title->name . ')' : '' }}
                      </option>
                    @endforeach
                  </select>
                </div>
                <div class="form-text">Assign this project to multiple users (optional). Hold Ctrl/Cmd to select multiple.</div>
                @error('assigned_to')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="row">
              <div class="col-12 mb-4">
                <x-form.label for="dev_tools">DevTools</x-form.label>
                <x-form.input type="text" name="dev_tools" id="dev_tools" 
                  placeholder="Enter DevTools link or details (optional)" value="{{ old('dev_tools') }}" />
                @error('dev_tools')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="row">
              <div class="col-12 mb-4">
                <x-form.label for="remarks">Remarks</x-form.label>
                <x-form.textarea name="remarks" id="remarks" rows="3"
                  placeholder="Enter additional remarks or notes (optional)" value="{{ old('remarks') }}" />
              </div>
            </div>

            <div class="row">
              <div class="col-12 mb-4">
                <div class="card border">
                  <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                      <div>
                        <h6 class="mb-1">Auto-Create Default Tasks</h6>
                        <small class="text-muted">Enable this to automatically create standard project phases and tasks</small>
                      </div>
                      <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="auto_create_tasks" name="auto_create_tasks" checked>
                        <label class="form-check-label" for="auto_create_tasks">Enabled</label>
                      </div>
                    </div>
                    <div id="auto_create_tasks_info" class="mt-3" style="display: none;">
                      <small class="text-muted">
                        When enabled, the following default tasks will be created:
                      </small>
                      @if ($defaultTasks->isEmpty())
                        <div class="alert alert-info mt-2 mb-0" style="font-size: 0.875rem;">
                          <em>No default tasks configured. Please configure tasks in <a href="{{ route('default-tasks.index') }}">Manage Default Tasks</a></em>
                        </div>
                      @else
                        <ul class="mt-2 mb-0" style="font-size: 0.875rem; color: #6c757d;">
                          @foreach ($defaultTasks as $task)
                            <li>
                              <strong>{{ $task->title }}</strong>
                              @if ($task->subtasks->isNotEmpty())
                                - {{ implode(', ', $task->subtasks->take(3)->pluck('title')->toArray()) }}{{ $task->subtasks->count() > 3 ? ', ...' : '' }}
                              @endif
                            </li>
                          @endforeach
                        </ul>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-12 mb-4">
                <x-form.label for="color" required>Project Color</x-form.label>
                <div id="projectColorOptionsRow" class="row g-2">
                  @php
                    $colors = [
                        ['name' => 'Blue', 'value' => '#696cff'],
                        ['name' => 'Green', 'value' => '#71dd37'],
                        ['name' => 'Red', 'value' => '#ff3e1d'],
                        ['name' => 'Yellow', 'value' => '#FFFF00'],
                        ['name' => 'Orange', 'value' => '#f97316'],
                    ];
                    $selectedColor = old('color', '#696cff');
                    $isCustomColor = !collect($colors)->pluck('value')->contains($selectedColor);
                  @endphp
                  
                  @foreach($colors as $color)
                    <div class="col-3 col-md-2 col-lg-1">
                      <label class="cursor-pointer d-block">
                        <input type="radio" name="color" value="{{ $color['value'] }}" 
                               {{ $selectedColor === $color['value'] ? 'checked' : '' }}
                               class="d-none color-radio">
                        <div class="w-100 h-100 rounded-2 border-2 transition-all position-relative color-option"
                             style="background-color: {{ $color['value'] }}; aspect-ratio: 1; min-height: 35px; border-color: {{ $selectedColor === $color['value'] ? '#696cff' : '#e9ecef' }}; transform: {{ $selectedColor === $color['value'] ? 'scale(1.1)' : 'scale(1)' }}; box-shadow: {{ $selectedColor === $color['value'] ? '0 4px 8px rgba(105, 108, 255, 0.3)' : 'none' }};"
                             data-color="{{ $color['value'] }}">
                          <div class="check-icon position-absolute top-50 start-50 translate-middle text-white" 
                               style="font-size: 16px; font-weight: bold; display: {{ $selectedColor === $color['value'] ? 'block' : 'none' }}; text-shadow: 0 0 3px rgba(0,0,0,0.8);">
                            ✓
                          </div>
                        </div>
                        <div class="text-center mt-1" style="font-size: 10px; color: #6c757d;">{{ $color['name'] }}</div>
                      </label>
                    </div>
                  @endforeach

                  @if($isCustomColor)
                    <div class="col-3 col-md-2 col-lg-1">
                      <label class="cursor-pointer d-block">
                        <input type="radio" name="color" value="{{ $selectedColor }}" checked class="d-none color-radio">
                        <div class="w-100 h-100 rounded-2 border-2 transition-all position-relative color-option"
                             style="background-color: {{ $selectedColor }}; aspect-ratio: 1; min-height: 35px; border-color: #696cff; transform: scale(1.1); box-shadow: 0 4px 8px rgba(105, 108, 255, 0.3);"
                             data-color="{{ $selectedColor }}">
                          <div class="check-icon position-absolute top-50 start-50 translate-middle text-white"
                               style="font-size: 16px; font-weight: bold; display: block; text-shadow: 0 0 3px rgba(0,0,0,0.8);">
                            ✓
                          </div>
                        </div>
                        <div class="text-center mt-1" style="font-size: 10px; color: #6c757d;">Custom</div>
                      </label>
                    </div>
                  @endif

                  <div class="col-6 col-md-4 col-lg-2">
                    <label class="form-label d-block">Custom Color</label>
                    <div class="d-flex gap-2 align-items-center">
                      <input type="color" id="customColorInput" value="{{ $selectedColor }}" class="form-control form-control-color p-0" style="width:48px; height:48px; border:none;">
                      <input type="text" id="customColorHex" class="form-control form-control-sm" placeholder="#FFFFFF" value="{{ $selectedColor }}" style="width:110px;">
                      <button type="button" id="addCustomColorBtn" class="btn btn-sm btn-outline-primary">Add</button>
                    </div>
                    <div class="form-text">Pick a color and click Add to use it for this project.</div>
                  </div>
                </div>
                @error('color')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>
            </div>


            <div class="row">
              <div class="col-12">
                <div class="d-flex justify-content-end gap-3">
                  <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">
                    <i class='bx bx-x me-1'></i>Cancel
                  </a>
                  <button type="submit" class="btn btn-primary">
                    <i class='bx bx-plus me-1'></i>Create Project
                  </button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script>
  document.addEventListener('DOMContentLoaded', function() {

    const projectColorRow = document.getElementById('projectColorOptionsRow');
    const customColorInput = document.getElementById('customColorInput');
    const customColorHex = document.getElementById('customColorHex');
    const addCustomColorBtn = document.getElementById('addCustomColorBtn');

    function getAllColorOptions() {
      return projectColorRow ? Array.from(projectColorRow.querySelectorAll('.color-option')) : [];
    }

    function getAllColorRadios() {
      return projectColorRow ? Array.from(projectColorRow.querySelectorAll('.color-radio')) : [];
    }

    function resetAllColorOptions() {
      getAllColorOptions().forEach(opt => {
        opt.style.borderColor = '#e9ecef';
        opt.style.transform = 'scale(1)';
        opt.style.boxShadow = 'none';
        const checkIcon = opt.querySelector('.check-icon');
        if (checkIcon) checkIcon.style.display = 'none';
      });
    }

    function setSelectedState(option) {
      option.style.borderColor = '#696cff';
      option.style.transform = 'scale(1.1)';
      option.style.boxShadow = '0 4px 8px rgba(105, 108, 255, 0.3)';
      const checkIcon = option.querySelector('.check-icon');
      if (checkIcon) checkIcon.style.display = 'block';
    }

    function attachColorOptionEvents(option) {
      option.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();

        const colorValue = this.getAttribute('data-color');
        const radio = this.parentElement.querySelector('.color-radio');

        getAllColorRadios().forEach(r => r.checked = false);
        resetAllColorOptions();

        if (radio) radio.checked = true;
        setSelectedState(this);
      });
    }

    function createCustomColorOption(hex) {
      const wrapper = document.createElement('div');
      wrapper.className = 'col-3 col-md-2 col-lg-1';
      wrapper.innerHTML = `
        <label class="cursor-pointer d-block">
          <input type="radio" name="color" value="${hex}" class="d-none color-radio" checked>
          <div class="w-100 h-100 rounded-2 border-2 transition-all position-relative color-option"
               style="background-color: ${hex}; aspect-ratio: 1; min-height: 35px; border-color: #696cff; transform: scale(1.1); box-shadow: 0 4px 8px rgba(105, 108, 255, 0.3);"
               data-color="${hex}">
            <div class="check-icon position-absolute top-50 start-50 translate-middle text-white"
                 style="font-size: 16px; font-weight: bold; display: block; text-shadow: 0 0 3px rgba(0,0,0,0.8);">✓</div>
          </div>
          <div class="text-center mt-1" style="font-size: 10px; color: #6c757d;">Custom</div>
        </label>
      `;
      return wrapper;
    }

    if (customColorInput && customColorHex) {
      customColorHex.value = customColorInput.value.toUpperCase();

      customColorInput.addEventListener('input', function() {
        customColorHex.value = customColorInput.value.toUpperCase();
      });

      customColorHex.addEventListener('input', function() {
        const value = customColorHex.value.trim();
        if (/^#([0-9A-Fa-f]{6})$/.test(value)) {
          customColorInput.value = value;
        }
      });
    }

    if (addCustomColorBtn && projectColorRow) {
      addCustomColorBtn.addEventListener('click', function() {
        const hex = (customColorHex.value || customColorInput.value || '').trim().toUpperCase();
        if (!/^#([0-9A-F]{6})$/.test(hex)) {
          alert('Please enter a valid hex code like #1A2B3C');
          return;
        }

        getAllColorRadios().forEach(radio => radio.checked = false);
        resetAllColorOptions();

        const newColorOption = createCustomColorOption(hex);
        projectColorRow.insertBefore(newColorOption, addCustomColorBtn.closest('.col-6'));
        attachColorOptionEvents(newColorOption.querySelector('.color-option'));
      });
    }

    getAllColorOptions().forEach(option => {
      attachColorOptionEvents(option);
      const radio = option.parentElement.querySelector('.color-radio');
      if (radio && radio.checked) {
        setSelectedState(option);
      }
    });

    // Auto-create tasks toggle functionality
    const autoCreateToggle = document.getElementById('auto_create_tasks');
    const autoCreateInfo = document.getElementById('auto_create_tasks_info');
    const toggleLabel = document.querySelector('label[for="auto_create_tasks"]');

    function updateToggleState() {
      if (autoCreateToggle.checked) {
        autoCreateInfo.style.display = 'block';
        toggleLabel.textContent = 'Enabled';
      } else {
        autoCreateInfo.style.display = 'none';
        toggleLabel.textContent = 'Disabled';
      }
    }

    // Initialize state
    updateToggleState();

    // Add event listener for toggle changes
    autoCreateToggle.addEventListener('change', updateToggleState);

    function bindSearchableMultiSelect(wrapper) {
      const searchInput = wrapper.querySelector('.searchable-multi-select-search');
      const select = wrapper.querySelector('.searchable-multi-select-select');
      if (!searchInput || !select) return;

      function filterOptions() {
        const query = searchInput.value.trim().toLowerCase();
        Array.from(select.options).forEach(option => {
          option.style.display = option.text.toLowerCase().includes(query) ? '' : 'none';
        });
      }

      searchInput.addEventListener('input', filterOptions);
      filterOptions();
    }

    function initSearchableMultiSelects() {
      document.querySelectorAll('.searchable-multi-select').forEach(bindSearchableMultiSelect);
    }

    function bindProjectUnitPicker(wrapper) {
      const hiddenInput = wrapper.querySelector('#project_owner_value');
      const toggle = wrapper.querySelector('[data-project-unit-toggle]');
      const menu = wrapper.querySelector('[data-project-unit-menu]');
      const label = wrapper.querySelector('[data-project-unit-label]');
      const options = Array.from(wrapper.querySelectorAll('[data-project-unit-option]'));

      if (!hiddenInput || !toggle || !menu || options.length === 0) {
        return;
      }

      function closeMenu() {
        menu.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
      }

      function openMenu() {
        menu.hidden = false;
        toggle.setAttribute('aria-expanded', 'true');
      }

      function setValue(value) {
        hiddenInput.value = value;
        label.textContent = value || 'Select Unit';
        options.forEach(option => {
          option.classList.toggle('is-selected', option.dataset.value === value);
        });
      }

      toggle.addEventListener('click', function() {
        if (menu.hidden) {
          openMenu();
        } else {
          closeMenu();
        }
      });

      options.forEach(option => {
        option.addEventListener('click', function() {
          setValue(option.dataset.value || '');
          closeMenu();
        });
      });

      document.addEventListener('click', function(event) {
        if (!wrapper.contains(event.target)) {
          closeMenu();
        }
      });

      setValue(hiddenInput.value || '');
    }

    function initProjectUnitPickers() {
      document.querySelectorAll('[data-project-unit-picker]').forEach(bindProjectUnitPicker);
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initSearchableMultiSelects);
      document.addEventListener('DOMContentLoaded', initProjectUnitPickers);
    } else {
      initSearchableMultiSelects();
      initProjectUnitPickers();
    }
  });
  </script>

  <style>
    .searchable-multi-select {
      position: relative;
    }

    .searchable-multi-select-search {
      width: 100%;
      border-radius: 0.75rem;
      border: 1px solid #cbd5e1;
      background: #ffffff;
      color: #0f172a;
      padding: 0.85rem 1rem;
      margin-bottom: 0.75rem;
      box-shadow: inset 0 1px 2px rgba(148, 163, 184, 0.15);
    }

    html[data-theme='dark'] .searchable-multi-select-search {
      border-color: #334155;
      background: #0f172a;
      color: #f8fafc;
      box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.25);
    }

    .searchable-multi-select-search::placeholder {
      color: #94a3b8;
    }

    .searchable-multi-select-select {
      min-height: 220px;
    }

    .project-unit-picker {
      position: relative;
    }

    .project-unit-picker [data-project-unit-toggle] {
      font: inherit;
      border-radius: 0;
    }

    .project-unit-menu {
      position: absolute;
      top: 100%;
      left: 0;
      right: 0;
      z-index: 1050;
      display: flex;
      flex-direction: column;
      max-height: 280px;
      overflow-y: auto;
      padding: 0;
      border: 1px solid #d9dee3;
      border-top: 0;
      border-radius: 0;
      background: #fff;
      box-shadow: none;
    }

    .project-unit-option {
      width: 100%;
      border: 0;
      background: transparent;
      padding: 0.45rem 1rem;
      text-align: left;
      color: #566a7f;
      font: inherit;
      line-height: 1.5;
    }

    .project-unit-option:hover,
    .project-unit-option:focus-visible {
      background: #f5f5f9;
      color: #566a7f;
      outline: 0;
    }

    .project-unit-option.is-selected {
      background: #7c7c7c;
      color: #fff;
    }

    html[data-theme='dark'] .project-unit-menu {
      border-color: #334155;
      background: #1f2937;
      box-shadow: none;
    }

    html[data-theme='dark'] .project-unit-option {
      color: #e5e7eb;
    }

    html[data-theme='dark'] .project-unit-option:hover,
    html[data-theme='dark'] .project-unit-option:focus-visible {
      background: #334155;
      color: #e5e7eb;
    }

    html[data-theme='dark'] .project-unit-option.is-selected {
      background: #6b7280;
      color: #fff;
    }
  </style>
@endsection