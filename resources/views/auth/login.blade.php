@extends('layouts.app')

@section('content')
<div class="gpi-portal-canvas py-5 d-flex align-items-center flex-grow-1">
    <div class="container">
        <div class="d-flex justify-content-center">
            <div class="card kiu-login-card p-4 p-md-5">
                <div class="text-center mb-4">
                    <img src="{{ asset('images/logo.png') }}" alt="GPI Emblem" class="rounded-circle bg-white p-1 shadow-sm mb-2" width="76" height="76">
                    <h3 class="fw-bold text-primary mb-1">GPI LMS</h3>
                    <small class="text-muted d-block">Government Polytechnic Institute, Gilgit</small>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Registration No. / Username / Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label text-primary fw-bold small mb-1">
                            {{ __('Registration No. / Username / Email') }}
                        </label>
                        <input id="email" type="text"
                               class="form-control kiu-pill-input @error('email') is-invalid @enderror"
                               name="email" value="{{ old('email') }}" required autocomplete="username" autofocus
                               placeholder="YYYY-gpi-IT0001, admin, or email">
                        @error('email')
                            <span class="d-block text-danger small mt-1" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label text-primary fw-bold small mb-1">
                            {{ __('Password') }}
                        </label>
                        <div class="input-group kiu-pill-input-group">
                            <input id="password" type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   name="password" required autocomplete="current-password" placeholder="Enter your password">
                            <button class="btn" type="button" onclick="togglePassword('password', this)" title="Show/Hide Password">
                                <i class="bi bi-eye-slash"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="d-block text-danger small mt-1" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <!-- Remember & Forgot Password -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label text-primary small fw-semibold user-select-none" for="remember">
                                {{ __('Remember Me') }}
                            </label>
                        </div>
                        @if (Route::has('password.request'))
                            <a class="btn btn-danger btn-sm rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.78rem;" href="{{ route('password.request') }}">
                                {{ __('Forgot Password?') }}
                            </a>
                        @endif
                    </div>

                    <!-- Sign In Button -->
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary rounded-pill py-2-5 fw-bold fs-6 shadow-sm" style="background: linear-gradient(90deg, #0b1f3a, #15437c); border-color: #10315c;">
                            {{ __('Sign in') }}
                        </button>
                    </div>

                    <!-- Complaint Actions Matching Reference Login -->
                    <div class="d-flex justify-content-between gap-2 pt-3 border-top flex-wrap">
                        <a href="{{ route('portal.complaints') }}#track-complaint" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background: #10315c;">
                            Track your Complaint
                        </a>
                        <a href="{{ route('portal.complaints') }}" class="btn btn-sm btn-warning rounded-pill px-3 fw-semibold text-dark">
                            Submit a Complaint
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
