@extends('layouts.app')

@section('content')
<div class="auth-page-bg py-5 d-flex align-items-center">
    <div class="container-xl">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                <div class="card auth-card bg-white shadow-lg border-0 p-4 p-md-5">
                    <div class="text-center mb-4">
                        <img src="{{ asset('images/logo.png') }}" alt="GPI Emblem" class="rounded-circle shadow-sm mb-3" width="56" height="56">
                        <h3 class="fw-bold text-navy mb-1">{{ __('Reset Password') }}</h3>
                        <p class="text-secondary small mb-0">Enter your registered email address to receive password reset instructions.</p>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
                            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                            <div>{{ session('status') }}</div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <!-- Email Address Field -->
                        <div class="mb-4">
                            <label for="email" class="form-label text-navy fw-semibold small mb-1">
                                {{ __('Email Address') }} <span class="text-danger">*</span>
                            </label>
                            <div class="input-group auth-input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="name@gpi.edu.pk">
                            </div>
                            @error('email')
                                <span class="d-block text-danger small mt-1" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary auth-btn-submit text-white d-flex align-items-center justify-content-center">
                                <span>{{ __('Send Reset Link') }}</span>
                                <i class="bi bi-send-fill ms-2"></i>
                            </button>
                        </div>

                        <!-- Back to Login -->
                        <div class="text-center text-secondary small pt-3 border-top">
                            Remembered your password?
                            <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none ms-1">
                                {{ __('Back to Login') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
