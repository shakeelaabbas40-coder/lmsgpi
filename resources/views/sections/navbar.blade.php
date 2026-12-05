<nav class="navbar navbar-expand-lg navbar-dark gpi-blue-navbar sticky-top py-2 shadow-sm">
    <div class="container-xl">
        <!-- Brand Logo & Name -->
        <a class="navbar-brand d-flex align-items-center gap-2 text-white" href="{{ url('/') }}">
            <img src="{{ asset('images/logo.png') }}" alt="GPI Logo" class="rounded-circle bg-white p-1 shadow-sm" width="44" height="44">
            <div>
                <span class="d-block fw-bold lh-1 fs-5 text-white">GPI LMS</span>
                <small class="d-none d-sm-block text-white-50" style="font-size: 0.7rem;">Government Polytechnic Institute, Gilgit</small>
            </div>
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#gpiNavMenu" aria-controls="gpiNavMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Links & Actions -->
        <div class="collapse navbar-collapse" id="gpiNavMenu">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 align-items-lg-center gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'nav-pill-active' : '' }}" href="{{ url('/') }}">Home</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('departments.*') || request()->routeIs('department.*') ? 'nav-pill-active' : '' }}" href="{{ route('departments.index') }}" data-bs-toggle="dropdown" aria-expanded="false">
                        Departments
                    </a>
                    <ul class="dropdown-menu border-0 shadow-sm rounded-3 py-2">
                        <li><a class="dropdown-item py-2 fw-semibold" href="{{ route('departments.index') }}"><i class="bi bi-grid-fill me-2 text-primary"></i>All Departments</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item py-2" href="{{ route('departments.show', 'CIT') }}"><i class="bi bi-laptop me-2 text-primary"></i>Computer Information Tech (CIT)</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('departments.show', 'ET') }}"><i class="bi bi-lightning-charge me-2 text-warning"></i>Electrical Technology</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('departments.show', 'CT') }}"><i class="bi bi-buildings me-2 text-success"></i>Civil Technology</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('faculty') ? 'nav-pill-active' : '' }}" href="{{ route('faculty') }}">Faculty</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('portal.tutorials') ? 'nav-pill-active' : '' }}" href="{{ route('portal.tutorials') }}">Tutorials</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('portal.policies') ? 'nav-pill-active' : '' }}" href="{{ route('portal.policies') }}">Policies</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#faqsModal">FAQs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('portal.challan') ? 'nav-pill-active' : '' }}" href="{{ route('portal.challan') }}">Online Challan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('portal.contact') ? 'nav-pill-active' : '' }}" href="{{ route('portal.contact') }}">Contact</a>
                </li>
            </ul>

            <!-- Right Actions (Theme Toggle & Auth) -->
            <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                <button type="button" class="btn btn-light btn-sm rounded-circle d-flex align-items-center justify-content-center p-0 shadow-xs" id="themeToggleBtn" title="Toggle theme" style="width: 36px; height: 36px;">
                    <i class="bi bi-sun text-secondary fs-6" id="themeIcon"></i>
                </button>

                @if (Route::has('login'))
                    @auth
                        <div class="dropdown">
                            <a class="btn btn-light btn-sm text-primary rounded-pill px-3 py-1-5 fw-bold d-inline-flex align-items-center shadow-xs dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1-5"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-3 py-2">
                                <li>
                                    <a class="dropdown-item py-2" href="{{ url('/home') }}">
                                        <i class="bi bi-speedometer2 me-2 text-primary"></i> Dashboard
                                    </a>
                                </li>
                                @if(Auth::user()->isAdmin())
                                    <li>
                                        <a class="dropdown-item py-2 fw-semibold text-primary" href="{{ route('admin.panel') }}">
                                            <i class="bi bi-shield-lock-fill me-2"></i> Admin Panel
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('admin.departments.index') }}">
                                            <i class="bi bi-building-gear me-2 text-warning"></i> Dept Reports
                                        </a>
                                    </li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item py-2 text-danger" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form-nav').submit();">
                                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                                    </a>
                                    <form id="logout-form-nav" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-light btn-sm text-primary rounded-pill px-3 py-1-5 fw-bold d-inline-flex align-items-center shadow-xs">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </div>
</nav>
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
</script>
