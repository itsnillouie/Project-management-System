@extends('layouts/blankLayout')

@section('title', 'Register - Pages')

@section('page-style')
    @vite([
        'resources/assets/vendor/scss/pages/page-auth.scss'
    ])
@endsection

@section('content')
    @php
        $appName = config('variables.templateName') ?: config('app.name');
    @endphp

    <div class="authentication-wrapper authentication-basic auth-pnp-bg container-p-y">
        <div class="authentication-inner">
                <!-- Register Card -->
                <div class="card px-sm-6 px-0">
                    <div class="card-body">
                        <!-- Logo -->
                        <div class="app-brand justify-content-center mb-6">
                            <a href="{{url('/')}}" class="app-brand-link gap-2">
                                <span
                                    class="app-brand-logo demo">@include('_partials.macros', ["width" => 150, "withbg" => 'var(--bs-primary)'])</span>
                            </a>
                        </div>
                        <!-- /Logo -->
                        <h4 class="mb-1">Please Sign Up!</h4>
                        <p class="mb-6">Make your projects management easy and organize</p>

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form id="formAuthentication" class="mb-6" action="{{ route('register') }}" method="POST">
                            @csrf

                            <!-- Rank Field -->
                            <div class="mb-6">
                                <label for="rank_id" class="form-label">Rank</label>
                                <select class="form-select" id="rank_id" name="rank_id" required>
                                    <option value="">Select Rank</option>
                                    @foreach ($titles as $title)
                                        <option value="{{ $title->id }}" {{ old('rank_id') == $title->id ? 'selected' : '' }}>
                                            {{ $title->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('rank_id')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Name Fields -->
                            <div class="row">
                                <div class="col-md-6 mb-6">
                                    <label for="first_name" class="form-label">First Name</label>
                                    <input type="text" class="form-control" id="first_name" name="first_name"
                                        placeholder="Enter your first name" autofocus value="{{ old('first_name') }}">
                                </div>
                                <div class="col-md-6 mb-6">
                                    <label for="last_name" class="form-label">Last Name</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name"
                                        placeholder="Enter your last name" value="{{ old('last_name') }}">
                                </div>
                            </div>

                            <!-- Email Field -->
                            <div class="mb-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="Enter your email" value="{{ old('email') }}">
                            </div>

                            <!-- Division and Section Fields -->
                            <div class="row">
                                <div class="col-md-6 mb-6">
                                    <label for="division_id" class="form-label">Division</label>
                                    <select class="form-select" id="division_id" name="division_id" required onchange="updateSections(this.value)">
                                        <option value="">Select Division</option>
                                        @foreach ($divisions as $division)
                                            <option value="{{ $division->id }}" {{ old('division_id') == $division->id ? 'selected' : '' }}>
                                                {{ $division->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('division_id')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-6" id="sectionRow">
                                    <label for="section_id" class="form-label">Section</label>
                                    <select class="form-select" id="section_id" name="section_id">
                                        <option value="">Select Section</option>
                                    </select>
                                    @error('section_id')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Password Fields -->
                            <div class="row">
                                <div class="col-md-6 mb-6 form-password-toggle">
                                    <label class="form-label" for="password">Password</label>
                                    <div class="input-group input-group-merge">
                                        <input type="password" id="password" class="form-control" name="password"
                                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                            aria-describedby="password" />
                                        <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-6 form-password-toggle">
                                    <label class="form-label" for="password_confirmation">Confirm Password</label>
                                    <div class="input-group input-group-merge">
                                        <input type="password" id="password_confirmation" class="form-control"
                                            name="password_confirmation"
                                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                            aria-describedby="password_confirmation" />
                                        <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                    </div>
                                </div>
                            </div>

                            <div class="my-8">
                                <div class="form-check mb-0 ms-2">
                                    <input class="form-check-input" type="checkbox" id="terms-conditions" name="terms" required value="1">
                                    <label class="form-check-label" for="terms-conditions">
                                        <span style="color: #ABCFFF;">I agree to</span>
                                        <a href="javascript:void(0);">privacy policy & terms</a>
                                    </label>
                                </div>
                            </div>
                            <button class="btn btn-primary d-grid w-100" type="submit">
                                Sign up
                            </button>
                        </form>

                        <script>
                            const divisions = @json($divisionSectionData);

                            function updateSections(divisionId, selectedSectionId = null) {
                                const sectionRow = document.getElementById('sectionRow');
                                const sectionSelect = document.getElementById('section_id');
                                sectionSelect.innerHTML = '<option value="">Select Section</option>';

                                if (!divisionId) {
                                    sectionRow.style.display = 'none';
                                    return;
                                }

                                const division = divisions.find(div => String(div.id) === String(divisionId));
                                if (!division) {
                                    sectionRow.style.display = 'none';
                                    return;
                                }

                                sectionRow.style.display = '';

                                division.sections.forEach((section) => {
                                    const option = document.createElement('option');
                                    option.value = section.id;
                                    option.textContent = section.name;
                                    if (selectedSectionId && String(selectedSectionId) === String(section.id)) {
                                        option.selected = true;
                                    }
                                    sectionSelect.appendChild(option);
                                });
                            }

                            document.addEventListener('DOMContentLoaded', function () {
                                const oldDivisionId = @json(old('division_id'));
                                const oldSectionId = @json(old('section_id'));
                                if (oldDivisionId) {
                                    updateSections(oldDivisionId, oldSectionId);
                                }
                            });
                        </script>

                        <p class="text-center">
                            <span>Already have an account?</span>
                            <a href="{{ route('login') }}">
                                <span>Sign in instead</span>
                            </a>
                        </p>
                    </div>
                </div>
                <!-- Register Card -->
            </div>
        </div>
@endsection

@section('page-script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const divisionSelect = document.getElementById('division_id');
            const sectionSelect = document.getElementById('section_id');

            divisionSelect.addEventListener('change', function() {
                const divisionId = this.value;

                // Reset section dropdown
                sectionSelect.innerHTML = '<option value="">Select Section</option>';

                if (divisionId) {
                    fetch(`/api/sections-by-division/${divisionId}`)
                        .then(response => response.json())
                        .then(data => {
                            data.forEach(section => {
                                const option = document.createElement('option');
                                option.value = section.id;
                                option.textContent = section.name;
                                sectionSelect.appendChild(option);
                            });
                        })
                        .catch(error => console.error('Error:', error));
                }
            });

            // Trigger change event if division is already selected (on form reload with errors)
            if (divisionSelect.value) {
                divisionSelect.dispatchEvent(new Event('change'));
            }
        });
    </script>
@endsection