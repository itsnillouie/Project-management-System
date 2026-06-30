@extends('layouts/contentNavbarLayoutPMS')

@section('title', 'Edit Project')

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
        <div class="card-header d-flex align-items-center justify-content-between">
          <h5 class="card-title m-0 me-2">Edit Project</h5>
          <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">
            <i class='bx bx-arrow-back me-1'></i>Back to Projects
          </a>
        </div>
        <div class="card-body">
          <form action="{{ route('projects.update', $project) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
              <div class="col-12 mb-4">
                <x-form.label for="name" required>Project Name</x-form.label>
                <x-form.input type="text" name="name" id="name" 
                  value="{{ old('name', $project->name) }}" placeholder="Enter project name" required />
              </div>
            </div>

            <div class="row">
              <div class="col-12 mb-4">
                <x-form.label for="description">Description</x-form.label>
                <x-form.textarea name="description" id="description" rows="3"
                  placeholder="Enter project description (optional)" value="{{ old('description', $project->description) }}" />
              </div>
            </div>

            <div class="row">
              <div class="col-md-4 mb-4">
                <x-form.label for="project_type_id" required>Project Type</x-form.label>
                <x-form.select name="project_type_id" id="project_type_id" 
                  :options="\App\Models\ProjectType::active()->orderBy('name')->get()->map(function($type) {
                    return ['value' => $type->id, 'text' => $type->name];
                  })->toArray()"
                  value="{{ old('project_type_id', $project->project_type_id) }}" 
                  placeholder="Select Project Type" required />
              </div>

              <div class="col-md-4 mb-4">
                <x-form.label for="project_category_id" required>Project Classification</x-form.label>
                <x-form.select name="project_category_id" id="project_category_id" 
                  :options="\App\Models\ProjectCategory::active()->orderBy('name')->get()->map(function($category) {
                    return ['value' => $category->id, 'text' => $category->name];
                  })->toArray()"
                  value="{{ old('project_category_id', $project->project_category_id) }}" 
                  placeholder="Select Project Classification" required />
              </div>

              <div class="col-md-4 mb-4">
                <x-form.label for="project_status_id" required>Project Status</x-form.label>
                <x-form.select name="project_status_id" id="project_status_id" 
                  :options="\App\Models\ProjectStatus::active()->orderBy('name')->get()->map(function($status) {
                    return ['value' => $status->id, 'text' => $status->name, 'data-color' => $status->color];
                  })->toArray()"
                  value="{{ old('project_status_id', $project->project_status_id) }}" 
                  required />
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-4">
                <x-form.label for="start_date" required>Start Date</x-form.label>
                <x-form.input type="date" name="start_date" id="start_date" 
                  value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}" required />
              </div>

              <div class="col-md-6 mb-4">
                <x-form.label for="target_date" required>Target Date</x-form.label>
                <x-form.input type="date" name="target_date" id="target_date" 
                  value="{{ old('target_date', $project->target_date?->format('Y-m-d')) }}" required />
              </div>
            </div>

            <div class="row">
              <div class="col-12 mb-4">
                <x-form.label for="project_owner" required>Project Owner (Office/Division)</x-form.label>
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
                  $selectedProjectUnit = old('project_owner', $project->project_owner);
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
              <div class="col-12 mb-4">
                <x-form.label for="dev_tools">DevTools</x-form.label>
                <x-form.input type="text" name="dev_tools" id="dev_tools" 
                  placeholder="Enter DevTools link or details (optional)" value="{{ old('dev_tools', $project->dev_tools) }}" />
                @error('dev_tools')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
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
                  value="{{ old('priority', $project->priority ?? 'medium') }}"
                  placeholder="Select Priority" required />
                @error('priority')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6 mb-4">
                <x-form.label for="remarks">Remarks</x-form.label>
                <x-form.textarea name="remarks" id="remarks" rows="3"
                  placeholder="Enter additional remarks or notes (optional)" value="{{ old('remarks', $project->remarks) }}" />
              </div>
            </div>

            <div class="row">
              <div class="col-12 mb-4">
                <x-form.label for="color" required>Project Color</x-form.label>
                <div class="row g-2">
                  @php
                    $colors = [
                        ['name' => 'Blue', 'value' => '#696cff', 'class' => 'bg-primary'],
                        ['name' => 'Gray', 'value' => '#8592a3', 'class' => 'bg-secondary'],
                        ['name' => 'Green', 'value' => '#71dd37', 'class' => 'bg-success'],
                        ['name' => 'Red', 'value' => '#ff3e1d', 'class' => 'bg-danger'],
                        ['name' => 'Yellow', 'value' => '#ffab00', 'class' => 'bg-warning'],
                        ['name' => 'Cyan', 'value' => '#03c3ec', 'class' => 'bg-info'],
                        ['name' => 'Purple', 'value' => '#8b5cf6', 'class' => 'bg-purple'],
                        ['name' => 'Pink', 'value' => '#ec4899', 'class' => 'bg-pink'],
                        ['name' => 'Brown', 'value' => '#8b4513', 'class' => 'bg-brown'],
                        ['name' => 'Teal', 'value' => '#14b8a6', 'class' => 'bg-teal'],
                        ['name' => 'Orange', 'value' => '#f97316', 'class' => 'bg-orange'],
                        ['name' => 'Lime', 'value' => '#84cc16', 'class' => 'bg-lime']
                    ];
                    $selectedColor = old('color', $project->color);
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
                    <i class='bx bx-save me-1'></i>Update Project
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
    // Color picker functionality
    const colorOptions = document.querySelectorAll('.color-option');
    const colorRadios = document.querySelectorAll('.color-radio');
    const projectUnitPickers = document.querySelectorAll('[data-project-unit-picker]');
    
    // Function to reset all color options to unselected state
    function resetAllColorOptions() {
      colorOptions.forEach(opt => {
        opt.style.borderColor = '#e9ecef';
        opt.style.transform = 'scale(1)';
        opt.style.boxShadow = 'none';
        // Hide check icon
        const checkIcon = opt.querySelector('.check-icon');
        if (checkIcon) {
          checkIcon.style.display = 'none';
        }
      });
    }
    
    // Function to set selected state for specific option
    function setSelectedState(option) {
      option.style.borderColor = '#696cff';
      option.style.transform = 'scale(1.1)';
      option.style.boxShadow = '0 4px 8px rgba(105, 108, 255, 0.3)';
      // Show check icon
      const checkIcon = option.querySelector('.check-icon');
      if (checkIcon) {
        checkIcon.style.display = 'block';
      }
    }
    
    // Add click event listeners to each color option
    colorOptions.forEach((option, index) => {
      option.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const colorValue = this.getAttribute('data-color');
        const radio = this.parentElement.querySelector('.color-radio');
        
        // Uncheck all radios first
        colorRadios.forEach(radio => {
          radio.checked = false;
        });
        
        // Reset all color options to unselected state
        resetAllColorOptions();
        
        // Check the selected radio
        if (radio) {
          radio.checked = true;
        }
        
        // Set selected state for clicked option
        setSelectedState(this);
      });
    });
    
    // Initialize selected state for pre-selected colors on page load
    colorOptions.forEach((option, index) => {
      const radio = option.parentElement.querySelector('.color-radio');
      
      if (radio && radio.checked) {
        setSelectedState(option);
      }
    });

    projectUnitPickers.forEach(wrapper => {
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

      function setValue(value) {
        hiddenInput.value = value;
        label.textContent = value || 'Select Unit';
        options.forEach(option => {
          option.classList.toggle('is-selected', option.dataset.value === value);
        });
      }

      toggle.addEventListener('click', function() {
        menu.hidden = !menu.hidden;
        toggle.setAttribute('aria-expanded', String(!menu.hidden));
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
    });
  });
  </script>

  <style>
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