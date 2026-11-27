<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top py-2 border-bottom shadow-xs gpi-navbar">
    <div class="container-xl">
        <!-- Brand Logo & Name -->
        <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
            <img src="{{ asset('images/logo.png') }}" alt="GPI Logo" class="brand-logo rounded-circle shadow-sm" width="50" height="50">
            <div class="brand-text-wrapper ms-3 ps-3 border-start">
                <span class="d-block brand-title fw-bold text-navy lh-1">GPI LMS</span>
                <small class="d-block brand-subtitle text-muted mt-1">Government Polytechnic Institute, Gilgit</small>
            </div>
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#gpiNavMenu" aria-controls="gpiNavMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Links & Actions -->
        <div class="collapse navbar-collapse" id="gpiNavMenu">
            <!-- Center Menu Links -->
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 align-items-lg-center gap-1 gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'nav-pill-active text-white' : 'text-dark' }} px-3 py-1-5 fw-semibold d-inline-flex align-items-center" href="{{ url('/') }}">
                        <i class="bi bi-house-door-fill me-1-5"></i> Home
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-dark fw-medium px-2-5 d-inline-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-mortarboard-fill me-1-5 text-primary"></i> Departments
                    </a>
                    <ul class="dropdown-menu border-0 shadow-sm rounded-3 py-2">
                        <li><a class="dropdown-item py-2" href="{{ route('department.cit') }}"><i class="bi bi-laptop me-2 text-primary"></i>Computer Information Tech (CIT)</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('department.electrical') }}"><i class="bi bi-lightning-charge me-2 text-warning"></i>Electrical Technology</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('department.civil') }}"><i class="bi bi-buildings me-2 text-success"></i>Civil Technology</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item py-1 small text-muted" href="{{ url('/') }}#departments"><i class="bi bi-grid-fill me-2"></i>View All 3-Year DAE Programs</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark fw-medium px-2-5 d-inline-flex align-items-center" href="{{ url('/') }}#departments">
                        <i class="bi bi-book-half me-1-5 text-primary"></i> Courses
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark fw-medium px-2-5 d-inline-flex align-items-center" href="{{ url('/') }}#features">
                        <i class="bi bi-bell-fill me-1-5 text-primary"></i> Notices
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('faculty') ? 'nav-pill-active text-white' : 'text-dark' }} fw-medium px-2-5 d-inline-flex align-items-center" href="{{ route('faculty') }}">
                        <i class="bi bi-people-fill me-1-5 {{ request()->routeIs('faculty') ? '' : 'text-primary' }}"></i> Faculty
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'nav-pill-active text-white' : 'text-dark' }} fw-medium px-2-5 d-inline-flex align-items-center" href="{{ route('about') }}">
                        <i class="bi bi-info-circle-fill me-1-5 {{ request()->routeIs('about') ? '' : 'text-primary' }}"></i> About
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark fw-medium px-2-5 d-inline-flex align-items-center" href="{{ url('/') }}#contact">
                        <i class="bi bi-envelope-fill me-1-5 text-primary"></i> Contact
                    </a>
                </li>
            </ul>

            <!-- Right Actions (Theme Toggle & Login Button) -->
            <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                <!-- Theme Toggle Button -->
                <button type="button" class="btn btn-outline-light text-dark rounded-circle theme-toggle-btn d-flex align-items-center justify-content-center p-0" id="themeToggleBtn" title="Toggle theme" style="width: 38px; height: 38px;">
                    <i class="bi bi-sun text-secondary fs-5" id="themeIcon"></i>
                </button>

                <!-- Auth Buttons -->
                @if (Route::has('login'))
                    @auth
                        <div class="dropdown">
                            <a class="btn btn-primary rounded-pill px-4 py-2 fw-semibold d-inline-flex align-items-center shadow-sm dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-fill me-2"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-3 py-2">
                                <li>
                                    <a class="dropdown-item py-2" href="{{ url('/home') }}">
                                        <i class="bi bi-speedometer2 me-2 text-primary"></i> Dashboard
                                    </a>
                                </li>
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
                        <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold d-inline-flex align-items-center shadow-sm btn-login">
                            <i class="bi bi-person-fill me-2"></i> Login <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </div>
</nav>
