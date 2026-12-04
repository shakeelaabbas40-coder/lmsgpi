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
                                    <i class="bi bi-shield-lock-fill text-primary me-2"></i> Secure Academic Portal
                                </div>

                                <h3 class="fw-bold text-white mb-3">Welcome to Your Learning Gateway</h3>
                                <p class="text-white-50 small mb-4">
                                    Access course materials, submit assignments, view results, and communicate with instructors seamlessly.
                                </p>

                                <ul class="list-unstyled d-flex flex-column gap-3 text-white-50 small">
                                    <li class="d-flex align-items-center text-white">
                                        <i class="bi bi-check-circle-fill text-primary me-2 fs-6"></i> 3-Year Technical Diplomas (CIT, Civil, Electrical)
                                    </li>
                                    <li class="d-flex align-items-center text-white">
                                        <i class="bi bi-check-circle-fill text-primary me-2 fs-6"></i> Digital Attendance & Exam Records
                                    </li>
                                    <li class="d-flex align-items-center text-white">
                                        <i class="bi bi-check-circle-fill text-primary me-2 fs-6"></i> 24/7 Access to Digital Learning Material
                                    </li>
                                </ul>
                            </div>

                            <!-- Bottom Slogan -->
                            <div class="position-relative z-1 pt-4 border-top border-white border-opacity-10">
                                <p class="fst-italic text-white-50 small mb-0">
                                    &ldquo;Education for a Brighter Future&rdquo;
                                </p>
                            </div>
                        </div>

                        <!-- Right Panel: Login Form -->
                        <div class="col-12 col-lg-7 p-4 p-md-5 d-flex flex-column justify-content-center">
                            <div class="auth-form-wrapper mx-auto w-100" style="max-width: 420px;">
                                <!-- Mobile Logo Header -->
                                <div class="text-center d-lg-none mb-4">
                                    <img src="{{ asset('images/logo.png') }}" alt="GPI Emblem" class="rounded-circle shadow-sm mb-2" width="50" height="50">
                                    <h4 class="fw-bold text-navy mb-0">GPI LMS</h4>
                                    <small class="text-muted">Government Polytechnic Institute, Gilgit</small>
                                </div>

                                <div class="mb-4">
                                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1-5 fw-semibold mb-2">Student & Faculty Portal</span>
                                    <h2 class="fw-bold text-navy mb-1">Sign In</h2>
                                    <p class="text-secondary small">Enter your Student Reg No, Username, or Email and password to continue.</p>
                                </div>

                                <form method="POST" action="{{ route('login') }}">
                                    @csrf

                                    <!-- Email Address Field -->
                                    <div class="mb-3">
                                        <label for="email" class="form-label text-navy fw-semibold small mb-1">
                                            {{ __('Reg No / Username / Email') }} <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group auth-input-group">
                                            <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                                            <input id="email" type="text" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="username" autofocus placeholder="2023-gpi-IT0001, admin, or email">
                                        </div>
                                        <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">Students can log in directly with their Registration No (e.g. <code>2023-gpi-IT0001</code>, <code>2023-gpi-CV0001</code>).</small>
                                        @error('email')
                                            <span class="d-block text-danger small mt-1" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <!-- Password Field -->
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <label for="password" class="form-label text-navy fw-semibold small mb-0">
                                                {{ __('Password') }} <span class="text-danger">*</span>
                                            </label>
                                            @if (Route::has('password.request'))
                                                <a class="text-primary small text-decoration-none fw-medium" href="{{ route('password.request') }}">
                                                    {{ __('Forgot password?') }}
                                                </a>
                                            @endif
                                        </div>
                                        <div class="input-group auth-input-group">
                                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                            <input id="password" type="password" class="form-control has-toggle @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="••••••••">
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

                                    <!-- Remember Me Checkbox -->
                                    <div class="mb-4 form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                        <label class="form-check-label text-secondary small user-select-none" for="remember">
                                            {{ __('Keep me signed in on this device') }}
                                        </label>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="d-grid mb-4">
                                        <button type="submit" class="btn btn-primary auth-btn-submit text-white d-flex align-items-center justify-content-center">
                                            <span>{{ __('Sign In to Portal') }}</span>
                                            <i class="bi bi-arrow-right ms-2"></i>
                                        </button>
                                    </div>

                                    <!-- Register Option -->
                                    @if (Route::has('register'))
                                        <div class="text-center text-secondary small pt-3 border-top">
                                            Don't have an account yet? 
                                            <a href="{{ route('register') }}" class="text-primary fw-semibold text-decoration-none ms-1">
                                                {{ __('Register now') }}
                                            </a>
                                        </div>
                                    @endif

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
