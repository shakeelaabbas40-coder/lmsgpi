<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'GPI LMS') }} - Government Polytechnic Institute, Gilgit</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <!-- Google Fonts (Plus Jakarta Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Bootstrap 5 & Vite Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    @endif

    <!-- GPI LMS Custom Theme Stylesheet -->
    <script>(function(){document.documentElement.setAttribute('data-bs-theme',localStorage.getItem('gpi-theme')||'light');})();</script>
    <link rel="stylesheet" href="{{ asset('css/gpi.css') }}?v={{ filemtime(public_path('css/gpi.css')) }}">
</head>
<body class="gpi-body d-flex flex-column min-vh-100">
    <div id="app" class="d-flex flex-column flex-grow-1">
        <!-- Branded Header / Navbar -->
        <nav class="navbar navbar-expand-md navbar-dark gpi-blue-navbar sticky-top py-2 shadow-sm">
            <div class="container-xl">
                <!-- Brand Logo & Title -->
                <a class="navbar-brand d-flex align-items-center gap-2 text-white" href="{{ url('/') }}">
                    <img src="{{ asset('images/logo.png') }}" alt="GPI Logo" class="rounded-circle bg-white p-1 shadow-sm" width="44" height="44">
                    <div>
                        <span class="d-block fw-bold lh-1 fs-5 text-white">GPI LMS</span>
                        <small class="d-none d-sm-block text-white-50" style="font-size: 0.7rem;">Government Polytechnic Institute, Gilgit</small>
                    </div>
                </a>

                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto ms-lg-3 gap-1">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/') }}">
                                <i class="bi bi-arrow-left me-1"></i> Home
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('departments.index') }}">Departments</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('faculty') }}">Faculty</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('portal.challan') }}">Online Challan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('portal.contact') }}">Contact</a>
                        </li>
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-2 mt-3 mt-lg-0">
                        <!-- Theme Toggle Button -->
                        <li class="nav-item">
                            <button type="button" class="btn btn-light btn-sm rounded-circle d-flex align-items-center justify-content-center p-0 shadow-xs" id="themeToggleBtn" title="Toggle theme" style="width: 36px; height: 36px;">
                                <i class="bi bi-sun text-secondary fs-6" id="themeIcon"></i>
                            </button>
                        </li>

                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="btn btn-light btn-sm text-primary rounded-pill px-3 py-1-5 fw-bold d-inline-flex align-items-center shadow-xs" href="{{ route('login') }}">
                                        <i class="bi bi-box-arrow-in-right me-1"></i> {{ __('Login') }}
                                    </a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="btn btn-outline-light btn-sm rounded-pill px-3 py-1-5 fw-semibold d-inline-flex align-items-center" href="{{ route('register') }}">
                                        <i class="bi bi-person-plus me-1"></i> {{ __('Register') }}
                                    </a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="btn btn-light btn-sm text-primary rounded-pill px-3 py-1-5 fw-bold dropdown-toggle d-inline-flex align-items-center shadow-xs" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    <i class="bi bi-person-circle me-2 text-primary"></i> {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-3 py-2" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item py-2" href="{{ url('/home') }}">
                                        <i class="bi bi-speedometer2 me-2 text-primary"></i> {{ __('Dashboard') }}
                                    </a>
                                    @if(Auth::user()->isAdmin())
                                        <a class="dropdown-item py-2 fw-semibold text-primary" href="{{ route('admin.panel') }}">
                                            <i class="bi bi-shield-lock-fill me-2"></i> Admin Panel
                                        </a>
                                        <a class="dropdown-item py-2" href="{{ route('admin.departments.index') }}">
                                            <i class="bi bi-building-gear me-2 text-warning"></i> Dept Reports
                                        </a>
                                    @endif
                                    <hr class="dropdown-divider">
                                    <a class="dropdown-item py-2 text-danger" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right me-2"></i> {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Main Content Area -->
        <main class="flex-grow-1">
            @yield('content')
        </main>

        <!-- Bottom Copyright Bar -->
        <footer class="bg-white border-top py-3 text-center text-muted small mt-auto">
            <div class="container">
                &copy; {{ date('Y') }} Government Polytechnic Institute, Gilgit. All Rights Reserved.
            </div>
        </footer>
    </div>

    <!-- Theme Toggle & Global Helpers -->
    <script>
        (function () {
            if (window.__gpiThemeBound) return;
            window.__gpiThemeBound = true;

            var applyGpiTheme = function (theme) {
                var html = document.documentElement;
                html.setAttribute('data-bs-theme', theme);
                try { localStorage.setItem('gpi-theme', theme); } catch (e) {}

                var icon = document.getElementById('themeIcon');
                var btn = document.getElementById('themeToggleBtn');
                if (icon) {
                    if (theme === 'dark') {
                        icon.classList.remove('bi-sun', 'text-secondary');
                        icon.classList.add('bi-moon-stars-fill', 'text-warning');
                    } else {
                        icon.classList.remove('bi-moon-stars-fill', 'text-warning');
                        icon.classList.add('bi-sun', 'text-secondary');
                    }
                }
                if (btn) {
                    btn.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
                }
            };

            var getSavedTheme = function () {
                try { return localStorage.getItem('gpi-theme') || 'light'; } catch (e) { return 'light'; }
            };

            var syncTheme = function () {
                applyGpiTheme(getSavedTheme());
            };

            syncTheme();
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', syncTheme);
            }

            document.addEventListener('click', function (e) {
                if (!e.target.closest('#themeToggleBtn')) return;
                var current = document.documentElement.getAttribute('data-bs-theme') || getSavedTheme();
                applyGpiTheme(current === 'dark' ? 'light' : 'dark');
            });
        })();

        // Toggle Password Visibility
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }
    </script>
</body>
</html>
