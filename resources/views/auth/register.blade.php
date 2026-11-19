@extends('layouts.app')

@section('content')
<div class="auth-page-bg py-5 d-flex align-items-center">
    <div class="container-xl">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10 col-xl-9">
                <div class="card auth-card bg-white shadow-lg border-0 overflow-hidden">
                    <div class="row g-0">
                        <!-- Left Panel: Institute Branding & Visuals (Hidden on small screens) -->
                        <div class="col-lg-5 auth-brand-side d-none d-lg-flex flex-column justify-content-between p-5 position-relative overflow-hidden">
                            <!-- Background Subtle Mountain Graphic -->
                            <div class="position-absolute bottom-0 start-0 end-0 pointer-events-none opacity-20">
                                <img src="{{ asset('images/footer-mountains.png') }}" alt="Mountains Silhouette" class="w-100 object-fit-cover" style="height: 120px;">
                            </div>

                            <!-- Top Branding -->
                            <div class="position-relative z-1">
                                <div class="d-flex align-items-center mb-4">
                                    <img src="{{ asset('images/logo.png') }}" alt="GPI Emblem" class="rounded-circle bg-white p-1 shadow-sm me-3" width="56" height="56">
                                    <div>
                                        <h4 class="fw-bold mb-0 text-white lh-1">GPI LMS</h4>
                                        <small class="text-white-50 mt-1 d-block">Govt Polytechnic Institute, Gilgit</small>
                                    </div>
                                </div>

                                <div class="brand-badge d-inline-flex align-items-center rounded-pill px-3 py-1-5 mb-3 text-white small">
                                    <i class="bi bi-stars text-warning me-2"></i> Start Your Learning Journey
                                </div>

                                <h3 class="fw-bold text-white mb-3">Join Our Academic Community</h3>
                                <p class="text-white-50 small mb-4">
                                    Register as a student or faculty member to unlock modern course management and digital learning resources.
                                </p>

                                <div class="d-flex flex-column gap-3 text-white-50 small">
                                    <div class="d-flex align-items-start text-white">
                                        <div class="bg-primary rounded-circle p-1 me-2 mt-1 d-flex align-items-center justify-content-center" style="width: 20px; height: 20px;">
                                            <i class="bi bi-laptop text-white fs-6"></i>
                                        </div>
                                        <span>Computer Information Technology (CIT)</span>
                                    </div>
                                    <div class="d-flex align-items-start text-white">
                                        <div class="bg-primary rounded-circle p-1 me-2 mt-1 d-flex align-items-center justify-content-center" style="width: 20px; height: 20px;">
                                            <i class="bi bi-lightning-charge text-white fs-6"></i>
                                        </div>
                                        <span>Electrical Technology</span>
                                    </div>
                                    <div class="d-flex align-items-start text-white">
                                        <div class="bg-primary rounded-circle p-1 me-2 mt-1 d-flex align-items-center justify-content-center" style="width: 20px; height: 20px;">
                                            <i class="bi bi-gear-wide text-white fs-6"></i>
                                        </div>
                                        <span>Civil Technology</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom Slogan -->
                            <div class="position-relative z-1 pt-4 border-top border-white border-opacity-10">
                                <p class="fst-italic text-white-50 small mb-0">
                                    &ldquo;Learn &bull; Grow &bull; Achieve&rdquo;
                                </p>
                            </div>
                        </div>

                        <!-- Right Panel: Register Form -->
                        <div class="col-12 col-lg-7 p-4 p-md-5 d-flex flex-column justify-content-center">
                            <div class="auth-form-wrapper mx-auto w-100" style="max-width: 440px;">
                                <!-- Mobile Logo Header -->
                                <div class="text-center d-lg-none mb-4">
                                    <img src="{{ asset('images/logo.png') }}" alt="GPI Emblem" class="rounded-circle shadow-sm mb-2" width="50" height="50">
                                    <h4 class="fw-bold text-navy mb-0">GPI LMS</h4>
                                    <small class="text-muted">Government Polytechnic Institute, Gilgit</small>
                                </div>

                                <div class="mb-4">
                                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1-5 fw-semibold mb-2">New Account</span>
                                    <h2 class="fw-bold text-navy mb-1">Create Account</h2>
                                    <p class="text-secondary small">Fill in the fields below to register your account.</p>
                                </div>

                                <form method="POST" action="{{ route('register') }}">
                                    @csrf

                                    <!-- Full Name Field -->
                                    <div class="mb-3">
                                        <label for="name" class="form-label text-navy fw-semibold small mb-1">
                                            {{ __('Full Name') }} <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group auth-input-group">
                                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="e.g. Ali Ahmed">
                                        </div>
                                        @error('name')
                                            <span class="d-block text-danger small mt-1" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <!-- Email Address Field -->
                                    <div class="mb-3">
                                        <label for="email" class="form-label text-navy fw-semibold small mb-1">
                                            {{ __('Email Address') }} <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group auth-input-group">
                                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="name@gpi.edu.pk">
                                        </div>
                                        @error('email')
                                            <span class="d-block text-danger small mt-1" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    @php
                                        $departmentsList = $departments ?? \App\Models\Department::all();
                                        $selectedDeptId = old('department_id', request('dept'));
                                        $selectedYear = old('year', request('year', '1st Year'));
                                    @endphp

                                    <!-- Technology / Department Selection -->
                                    <div class="mb-3">
                                        <label class="form-label text-navy fw-semibold small mb-1 d-flex justify-content-between align-items-center">
                                            <span>{{ __('Select Technology / Department') }} <span class="text-danger">*</span></span>
                                            <small class="text-muted fw-normal">Choose 1 of 3</small>
                                        </label>

                                        <!-- Interactive Technology Clickable Cards -->
                                        <div class="row g-2 mb-2" id="techCardsRow">
                                            @foreach($departmentsList as $dept)
                                                @php
                                                    $isCit = str_contains(strtoupper($dept->code), 'CIT') || str_contains(strtoupper($dept->name), 'COMPUTER');
                                                    $isEt = str_contains(strtoupper($dept->code), 'ET') || str_contains(strtoupper($dept->name), 'ELECTRICAL');
                                                    $isCt = str_contains(strtoupper($dept->code), 'CT') || str_contains(strtoupper($dept->name), 'CIVIL');

                                                    $icon = 'bi-gear';
                                                    $colorClass = 'text-primary';
                                                    $shortTitle = $dept->name;
                                                    if ($isCit) {
                                                        $icon = 'bi-laptop';
                                                        $colorClass = 'text-primary';
                                                        $shortTitle = 'CIT';
                                                    } elseif ($isEt) {
                                                        $icon = 'bi-lightning-charge-fill';
                                                        $colorClass = 'text-warning';
                                                        $shortTitle = 'Electrical';
                                                    } elseif ($isCt) {
                                                        $icon = 'bi-buildings-fill';
                                                        $colorClass = 'text-success';
                                                        $shortTitle = 'Civil';
                                                    }

                                                    $isActive = ($selectedDeptId == $dept->id) || (!$selectedDeptId && $loop->first && false);
                                                @endphp
                                                <div class="col-4">
                                                    <div class="card p-2 text-center tech-card-radio rounded-3 h-100 {{ $isActive ? 'active' : '' }}" 
                                                         onclick="selectTechnology('{{ $dept->id }}', '{{ addslashes($dept->name) }}', this)"
                                                         id="techCard_{{ $dept->id }}"
                                                         role="button"
                                                         tabindex="0"
                                                         title="{{ $dept->name }}">
                                                        <div class="fs-4 {{ $colorClass }} mb-1">
                                                            <i class="bi {{ $icon }}"></i>
                                                        </div>
                                                        <div class="fw-bold text-navy small lh-1">{{ $shortTitle }}</div>
                                                        <small class="text-muted" style="font-size: 0.68rem;">3 Classes</small>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <!-- Hidden or Synced Form Select for Technology -->
                                        <div class="input-group auth-input-group mt-1">
                                            <span class="input-group-text"><i class="bi bi-mortarboard"></i></span>
                                            <select id="department_id" name="department_id" class="form-select @error('department_id') is-invalid @enderror" required onchange="onSelectChangeDepartment(this)">
                                                <option value="" disabled {{ !$selectedDeptId ? 'selected' : '' }}>-- Or Select from Dropdown --</option>
                                                @foreach($departmentsList as $dept)
                                                    <option value="{{ $dept->id }}" {{ $selectedDeptId == $dept->id ? 'selected' : '' }}>
                                                        {{ $dept->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('department_id')
                                            <span class="d-block text-danger small mt-1" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <!-- 3 Classes Section (Revealed when a Technology is clicked/selected) -->
                                    <div class="mb-3 p-3 rounded-3 border bg-light-subtle shadow-2xs" id="classesSection" style="{{ $selectedDeptId ? '' : 'display: none;' }}">
                                        <label class="form-label text-navy fw-semibold small mb-2 d-flex justify-content-between align-items-center">
                                            <span>
                                                <i class="bi bi-mortarboard-fill text-primary me-1"></i>
                                                <span id="classesSectionTitle">Available Classes</span>
                                                <span class="text-danger">*</span>
                                            </span>
                                            <span class="badge bg-primary rounded-pill px-2 py-1" style="font-size: 0.7rem;">
                                                3 Classes
                                            </span>
                                        </label>

                                        <p class="text-muted small mb-2" id="classesNoticeText" style="font-size: 0.78rem;">
                                            Select your current class / year:
                                        </p>

                                        <div class="row g-2">
                                            @php
                                                $classes = [
                                                    ['val' => '1st Year', 'label' => '1st Year', 'sub' => 'First Year', 'icon' => '1-circle-fill'],
                                                    ['val' => '2nd Year', 'label' => '2nd Year', 'sub' => 'Second Year', 'icon' => '2-circle-fill'],
                                                    ['val' => '3rd Year', 'label' => '3rd Year', 'sub' => 'Final Year', 'icon' => '3-circle-fill'],
                                                ];
                                            @endphp
                                            @foreach($classes as $c)
                                                @php
                                                    $isClassChecked = ($selectedYear === $c['val']);
                                                @endphp
                                                <div class="col-4">
                                                    <input type="radio" class="btn-check" name="year" id="year_{{ Str::slug($c['val']) }}" value="{{ $c['val'] }}" {{ $isClassChecked ? 'checked' : '' }} required>
                                                    <label class="btn btn-outline-primary class-year-pill w-100 p-2 text-center rounded-3 fw-semibold small d-flex flex-column align-items-center justify-content-center h-100" for="year_{{ Str::slug($c['val']) }}">
                                                        <i class="bi bi-{{ $c['icon'] }} fs-5 mb-1 text-primary"></i>
                                                        <span class="fw-bold">{{ $c['label'] }}</span>
                                                        <span class="text-muted" style="font-size: 0.65rem;">{{ $c['sub'] }}</span>
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>

                                        @error('year')
                                            <span class="d-block text-danger small mt-2" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <!-- Password Field -->
                                    <div class="mb-3">
                                        <label for="password" class="form-label text-navy fw-semibold small mb-1">
                                            {{ __('Password') }} <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group auth-input-group">
                                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                            <input id="password" type="password" class="form-control has-toggle @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Minimum 8 characters">
                                            <button class="btn btn-toggle-pass" type="button" onclick="togglePassword('password', this)" title="Show/Hide Password">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                        @error('password')
                                            <span class="d-block text-danger small mt-1" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <!-- Confirm Password Field -->
                                    <div class="mb-4">
                                        <label for="password-confirm" class="form-label text-navy fw-semibold small mb-1">
                                            {{ __('Confirm Password') }} <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group auth-input-group">
                                            <span class="input-group-text"><i class="bi bi-shield-check"></i></span>
                                            <input id="password-confirm" type="password" class="form-control has-toggle" name="password_confirmation" required autocomplete="new-password" placeholder="Repeat your password">
                                            <button class="btn btn-toggle-pass" type="button" onclick="togglePassword('password-confirm', this)" title="Show/Hide Password">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="d-grid mb-4">
                                        <button type="submit" class="btn btn-primary auth-btn-submit text-white d-flex align-items-center justify-content-center">
                                            <span>{{ __('Create Account') }}</span>
                                            <i class="bi bi-arrow-right ms-2"></i>
                                        </button>
                                    </div>

                                    <!-- Login Link -->
                                    <div class="text-center text-secondary small pt-3 border-top">
                                        Already have an account? 
                                        <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none ms-1">
                                            {{ __('Sign in here') }}
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .tech-card-radio {
        cursor: pointer;
        border: 2px solid #e2e8f0;
        background-color: #f8fafc;
        transition: all 0.2s ease-in-out;
    }
    .tech-card-radio:hover {
        border-color: #0d6efd;
        background-color: #f0f7ff;
        transform: translateY(-2px);
    }
    .tech-card-radio.active {
        border-color: #0d6efd !important;
        background-color: #eef6ff !important;
        box-shadow: 0 4px 14px rgba(13, 110, 253, 0.18);
    }
    .class-year-pill {
        cursor: pointer;
        border: 2px solid #e2e8f0;
        background-color: #ffffff;
        color: #1e293b;
        transition: all 0.2s ease;
    }
    .class-year-pill:hover {
        border-color: #0d6efd;
        background-color: #f8fbff;
    }
    .btn-check:checked + .class-year-pill {
        border-color: #0d6efd !important;
        background-color: #0d6efd !important;
        color: #ffffff !important;
        box-shadow: 0 4px 10px rgba(13, 110, 253, 0.25);
    }
    .btn-check:checked + .class-year-pill .text-muted,
    .btn-check:checked + .class-year-pill i {
        color: #ffffff !important;
    }
    #classesSection {
        animation: fadeInDown 0.3s ease-out;
    }
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<script>
    function selectTechnology(deptId, deptName, cardEl) {
        document.querySelectorAll('.tech-card-radio').forEach(c => c.classList.remove('active'));
        if (cardEl) {
            cardEl.classList.add('active');
        } else {
            const card = document.getElementById('techCard_' + deptId);
            if (card) card.classList.add('active');
        }

        const select = document.getElementById('department_id');
        if (select) {
            select.value = deptId;
        }

        showClassesForTech(deptName);
    }

    function onSelectChangeDepartment(selectEl) {
        const selectedId = selectEl.value;
        const selectedOption = selectEl.options[selectEl.selectedIndex];
        const deptName = selectedOption ? selectedOption.text : 'Selected Technology';

        document.querySelectorAll('.tech-card-radio').forEach(c => c.classList.remove('active'));
        const card = document.getElementById('techCard_' + selectedId);
        if (card) card.classList.add('active');

        showClassesForTech(deptName);
    }

    function showClassesForTech(deptName) {
        const classesSec = document.getElementById('classesSection');
        const titleEl = document.getElementById('classesSectionTitle');
        const noticeEl = document.getElementById('classesNoticeText');

        if (classesSec) {
            classesSec.style.display = 'block';
        }
        if (titleEl) {
            titleEl.textContent = '3 Classes for ' + deptName;
        }
        if (noticeEl) {
            noticeEl.innerHTML = 'Showing 3 classes for <strong>' + deptName + '</strong> (1st, 2nd, and 3rd Year). Please pick one:';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const select = document.getElementById('department_id');
        if (select && select.value) {
            const selectedOption = select.options[select.selectedIndex];
            const deptName = selectedOption ? selectedOption.text : 'Selected Technology';
            showClassesForTech(deptName);
            const card = document.getElementById('techCard_' + select.value);
            if (card) card.classList.add('active');
        }
    });
</script>
@endsection
