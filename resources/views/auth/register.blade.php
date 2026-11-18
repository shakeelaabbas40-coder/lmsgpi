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
@endsection
