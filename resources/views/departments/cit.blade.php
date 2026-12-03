<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Computer Information Technology (CIT) - Government Polytechnic Institute, Gilgit">

    <title>Computer Information Technology (CIT)</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <!-- Google Fonts (Plus Jakarta Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Bootstrap 5 & Vite Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    @endif

    <script>(function(){document.documentElement.setAttribute('data-bs-theme',localStorage.getItem('gpi-theme')||'light');})();</script>
    <!-- GPI Custom Theme Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/gpi.css') }}?v={{ filemtime(public_path('css/gpi.css')) }}">

    <style>
        .cit-hero-section {
            background: linear-gradient(135deg, #f0f7ff 0%, #e8f2fe 50%, #ffffff 100%);
            position: relative;
            overflow: hidden;
        }

        .cit-visual-box {
            position: relative;
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0 16px 40px -12px rgba(13, 110, 253, 0.18);
        }

        .floating-pill {
            position: absolute;
            z-index: 3;
            background: rgba(15, 23, 42, 0.85);
            color: #ffffff;
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50rem;
            padding: 0.35rem 0.95rem;
            font-size: 0.8rem;
            font-weight: 600;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }

        .floating-pill-primary {
            background: rgba(13, 110, 253, 0.9);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .quick-access-btn {
            background-color: #f8fbff;
            border: 1.5px solid #e2ecf8;
            border-radius: 1rem;
            padding: 1.25rem 0.75rem;
            text-align: center;
            transition: all 0.25s ease;
            text-decoration: none;
            color: var(--gpi-navy);
            display: block;
        }

        .quick-access-btn:hover {
            background-color: #ffffff;
            transform: translateY(-4px);
            border-color: #b9d8fc;
            box-shadow: 0 8px 20px -4px rgba(13, 110, 253, 0.15);
            color: var(--gpi-primary);
        }

        .start-learning-card {
            background: linear-gradient(135deg, #0d6efd 0%, #0052cc 100%);
            color: #ffffff;
            border-radius: 1.25rem;
            position: relative;
            overflow: hidden;
        }

        .cit-sub-footer {
            background: #eef6ff;
            border-top: 1px solid #dbeafe;
            color: #334155;
            font-size: 0.9rem;
        }
    </style>
</head>
<body class="gpi-body bg-light-subtle">

    {{-- Top Navbar matching Image 2 --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top py-2 border-bottom shadow-xs">
        <div class="container-xl">
            <!-- Brand -->
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                <img src="{{ asset('images/logo.png') }}" alt="GPI Emblem" class="rounded-circle shadow-sm" width="46" height="46">
                <div class="ms-3 ps-3 border-start">
                    <span class="d-block fw-bold text-navy lh-1" style="font-size: 1.2rem;">GPI</span>
                    <small class="d-block text-muted" style="font-size: 0.72rem;">Government Polytechnic Institute, Gilgit</small>
                </div>
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#citNavMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Links & Right Area -->
            <div class="collapse navbar-collapse" id="citNavMenu">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 align-items-lg-center gap-1">
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-medium px-3" href="{{ url('/') }}">
                            <i class="bi bi-house-door-fill text-primary me-1"></i> Home
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-dark fw-semibold px-2 text-primary" href="#" role="button" data-bs-toggle="dropdown">
                            Departments
                        </a>
                        <ul class="dropdown-menu border-0 shadow-sm rounded-3 py-2">
                            <li><a class="dropdown-item py-2 active bg-primary text-white" href="{{ route('department.cit') }}"><i class="bi bi-laptop me-2"></i>Computer Information Tech (CIT)</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('department.electrical') }}"><i class="bi bi-lightning-charge me-2 text-warning"></i>Electrical Technology</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('department.civil') }}"><i class="bi bi-buildings me-2 text-success"></i>Civil Technology</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-medium px-2" href="#courses">Courses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-medium px-2" href="#about">Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-medium px-2" href="{{ url('/') }}#features">Notices</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-medium px-2" href="#about">About</a>
                    </li>
                </ul>

                <!-- Right Side Actions: Search, Notification & Auth -->
                <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                    <!-- Search Input -->
                    <div class="input-group input-group-sm bg-light rounded-pill px-2 py-1 border d-none d-xl-flex" style="width: 220px;">
                        <input type="text" class="form-control bg-transparent border-0 shadow-none small" placeholder="Search anything...">
                        <span class="input-group-text bg-transparent border-0 text-muted"><i class="bi bi-search"></i></span>
                    </div>

                    <!-- Notification Bell -->
                    <div class="position-relative">
                        <button type="button" class="btn btn-light rounded-circle p-0 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i class="bi bi-bell-fill text-secondary fs-5"></i>
                        </button>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                            2
                        </span>
                    </div>

                    <!-- Auth Button / Avatar -->
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ route('home') }}" class="btn btn-primary rounded-pill px-3 py-1-5 fw-semibold d-inline-flex align-items-center shadow-sm">
                                <i class="bi bi-person-fill me-1"></i> Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold d-inline-flex align-items-center shadow-sm">
                                <i class="bi bi-person-fill me-1"></i> Login <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- CIT Hero Section matching Image 2 -->
    <section class="cit-hero-section py-5">
        <div class="container-xl py-lg-4">
            <div class="row align-items-center g-5">
                <!-- Left Details matching Image 2 -->
                <div class="col-lg-6">
                    <div class="d-flex align-items-center gap-2 mb-3 text-secondary small fw-semibold">
                        <span class="hero-tagline-dash bg-primary" style="width: 28px; height: 2px;"></span>
                        <span>Learn &bull; Innovate &bull; Excel</span>
                    </div>

                    <h1 class="display-4 fw-bolder text-navy mb-3 lh-sm" style="letter-spacing: -1px;">
                        Computer Information<br>
                        <span class="text-primary">Technology (CIT)</span><br>
                        <span class="fs-2 text-dark fw-bold">Department</span>
                    </h1>

                    <p class="lead text-secondary mb-4" style="max-width: 520px; font-size: 1.15rem; line-height: 1.6;">
                        Build Your Skills in the Digital World and Shape a Better Future.
                    </p>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <a href="#courses" class="btn btn-primary btn-lg rounded-pill px-4 py-2-5 fw-semibold shadow-sm d-inline-flex align-items-center">
                            <i class="bi bi-mortarboard-fill me-2"></i> Explore Courses <i class="bi bi-arrow-right ms-2"></i>
                        </a>

                        <a href="#about" class="btn btn-outline-primary bg-white btn-lg rounded-pill px-4 py-2-5 fw-semibold shadow-sm d-inline-flex align-items-center text-primary">
                            <i class="bi bi-book-half me-2"></i> Learn More
                        </a>
                    </div>
                </div>

                <!-- Right Visual: New Modern CIT Lab Graphic (Image 2) -->
                <div class="col-lg-6">
                    <div class="cit-visual-box position-relative overflow-hidden rounded-4 shadow-sm border border-primary-subtle">
                        <img src="{{ asset('images/cit-hero-visual.png') }}" alt="CIT Modern Computer Lab - GPI Gilgit" class="img-fluid w-100 object-fit-cover rounded-4">
                    </div>
                </div>
            </div>

            <!-- 4 Modern Features Strip matching Image 2 -->
            <div class="row g-3 mt-4 pt-3">
                <div class="col-6 col-lg-3">
                    <div class="card h-100 border rounded-4 p-3 bg-white shadow-2xs d-flex flex-row align-items-center gap-3 transition-hover">
                        <div class="bg-primary-subtle text-primary rounded-3 p-2 fs-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                            <i class="bi bi-display"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-navy mb-0 small">Explore Subjects</h6>
                            <small class="text-secondary" style="font-size: 0.74rem;">Programming to AI</small>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="card h-100 border rounded-4 p-3 bg-white shadow-2xs d-flex flex-row align-items-center gap-3 transition-hover">
                        <div class="bg-primary-subtle text-primary rounded-3 p-2 fs-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                            <i class="bi bi-code-slash"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-navy mb-0 small">Smart Learning</h6>
                            <small class="text-secondary" style="font-size: 0.74rem;">Anytime, Anywhere</small>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="card h-100 border rounded-4 p-3 bg-white shadow-2xs d-flex flex-row align-items-center gap-3 transition-hover">
                        <div class="bg-primary-subtle text-primary rounded-3 p-2 fs-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-navy mb-0 small">Supportive Community</h6>
                            <small class="text-secondary" style="font-size: 0.74rem;">Together We Grow</small>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="card h-100 border rounded-4 p-3 bg-white shadow-2xs d-flex flex-row align-items-center gap-3 transition-hover">
                        <div class="bg-primary-subtle text-primary rounded-3 p-2 fs-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                            <i class="bi bi-trophy-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-navy mb-0 small">Academic Excellence</h6>
                            <small class="text-secondary" style="font-size: 0.74rem;">Our Commitment</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Middle Section: About CIT & 4 Pillars -->
    <section id="about" class="py-5 bg-white">
        <div class="container-xl py-3">
            <div class="row g-4 align-items-stretch">
                <!-- Left: About CIT Department Card with Highlights -->
                <div class="col-lg-6">
                    <div class="card h-100 border rounded-4 p-4 p-md-5 shadow-xs bg-light-subtle">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="bi bi-info-circle-fill text-primary fs-4"></i>
                            <h4 class="fw-bold text-navy mb-0">About CIT Department</h4>
                        </div>

                        <p class="text-secondary mb-4 leading-relaxed">
                            The Computer Information Technology (CIT) department offers a comprehensive 3-year DAE program to equip students with the latest IT skills, preparing them for a successful career in the digital world and higher education.
                        </p>

                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <h6 class="fw-bold text-navy mb-2">Key Highlights</h6>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-2 text-navy fw-medium">
                                    <i class="bi bi-check-circle-fill text-primary"></i> 3-Year DAE Program
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-2 text-navy fw-medium">
                                    <i class="bi bi-check-circle-fill text-primary"></i> Modern Curriculum
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-2 text-navy fw-medium">
                                    <i class="bi bi-check-circle-fill text-primary"></i> Skilled Faculty
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-2 text-navy fw-medium">
                                    <i class="bi bi-check-circle-fill text-primary"></i> Bright Career Opportunities
                                </div>
                            </div>
                        </div>

                        <div class="mt-auto">
                            <a href="#courses" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">
                                Learn More <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right: 4 Technical Pillars (2x2 Grid) -->
                <div class="col-lg-6">
                    <div class="row g-3 h-100">
                        <div class="col-sm-6">
                            <div class="card border rounded-4 p-4 h-100 shadow-xs bg-white transition-hover d-flex flex-row align-items-center gap-3">
                                <div class="bg-primary-subtle text-primary rounded-4 p-3 fs-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 54px; height: 54px;">
                                    <i class="bi bi-code-slash"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-navy mb-1 lh-sm">Programming &amp; Development</h6>
                                    <small class="text-secondary">C++, Python, PHP &amp; OOP</small>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="card border rounded-4 p-4 h-100 shadow-xs bg-white transition-hover d-flex flex-row align-items-center gap-3">
                                <div class="bg-primary-subtle text-primary rounded-4 p-3 fs-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 54px; height: 54px;">
                                    <i class="bi bi-database-fill"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-navy mb-1 lh-sm">Database Management</h6>
                                    <small class="text-secondary">SQL, Relational DBs &amp; Admin</small>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="card border rounded-4 p-4 h-100 shadow-xs bg-white transition-hover d-flex flex-row align-items-center gap-3">
                                <div class="bg-primary-subtle text-primary rounded-4 p-3 fs-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 54px; height: 54px;">
                                    <i class="bi bi-diagram-3-fill"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-navy mb-1 lh-sm">Networking &amp; Cybersecurity</h6>
                                    <small class="text-secondary">LAN/WAN, Routing &amp; Protocols</small>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="card border rounded-4 p-4 h-100 shadow-xs bg-white transition-hover d-flex flex-row align-items-center gap-3">
                                <div class="bg-primary-subtle text-primary rounded-4 p-3 fs-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 54px; height: 54px;">
                                    <i class="bi bi-laptop-fill"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-navy mb-1 lh-sm">Software Engineering</h6>
                                    <small class="text-secondary">System Analysis &amp; FYP</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bottom Section: Quick Access & Start Learning Today -->
    <section id="courses" class="py-5 bg-light-subtle">
        <div class="container-xl py-3">
            <div class="row g-4 align-items-stretch">
                <!-- Left: Quick Access Grid (6 Items) -->
                <div class="col-lg-7">
                    <div class="mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-grid-3x3-gap-fill text-primary fs-5"></i>
                        <h4 class="fw-bold text-navy mb-0">Quick Access</h4>
                    </div>

                    <div class="row row-cols-2 row-cols-sm-3 g-3">
                        <div class="col">
                            <a href="{{ route('login') }}" class="quick-access-btn">
                                <div class="text-primary fs-2 mb-2"><i class="bi bi-book"></i></div>
                                <h6 class="fw-bold mb-0">Courses</h6>
                            </a>
                        </div>
                        <div class="col">
                            <a href="{{ route('login') }}" class="quick-access-btn">
                                <div class="text-primary fs-2 mb-2"><i class="bi bi-calendar-event"></i></div>
                                <h6 class="fw-bold mb-0">Timetable</h6>
                            </a>
                        </div>
                        <div class="col">
                            <a href="{{ route('login') }}" class="quick-access-btn">
                                <div class="text-primary fs-2 mb-2"><i class="bi bi-clipboard-check"></i></div>
                                <h6 class="fw-bold mb-0">Assignments</h6>
                            </a>
                        </div>
                        <div class="col">
                            <a href="{{ route('login') }}" class="quick-access-btn">
                                <div class="text-primary fs-2 mb-2"><i class="bi bi-bar-chart-line"></i></div>
                                <h6 class="fw-bold mb-0">Results</h6>
                            </a>
                        </div>
                        <div class="col">
                            <a href="{{ route('login') }}" class="quick-access-btn">
                                <div class="text-primary fs-2 mb-2"><i class="bi bi-people"></i></div>
                                <h6 class="fw-bold mb-0">Teachers</h6>
                            </a>
                        </div>
                        <div class="col">
                            <a href="{{ route('login') }}" class="quick-access-btn">
                                <div class="text-primary fs-2 mb-2"><i class="bi bi-file-earmark-text"></i></div>
                                <h6 class="fw-bold mb-0">Resources</h6>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right: Start Learning Today Card -->
                <div class="col-lg-5">
                    <div class="card h-100 start-learning-card p-4 p-md-5 d-flex flex-column justify-content-between shadow-sm">
                        <div class="d-flex align-items-start gap-3 mb-4">
                            <div class="fs-1 text-white bg-white bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center p-3" style="width: 64px; height: 64px;">
                                <i class="bi bi-rocket-takeoff-fill"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold text-white mb-2">Start Learning Today!</h3>
                                <p class="text-white-50 mb-0">Your future in IT begins here at GPI Gilgit.</p>
                            </div>
                        </div>

                        <div>
                            @if (Route::has('login'))
                                @auth
                                    <a href="{{ route('home') }}" class="btn btn-light rounded-pill px-4 py-2-5 fw-bold text-primary shadow-sm d-inline-flex align-items-center">
                                        Go to CIT Portal <i class="bi bi-arrow-right ms-2"></i>
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-light rounded-pill px-4 py-2-5 fw-bold text-primary shadow-sm d-inline-flex align-items-center">
                                        Go to CIT Portal <i class="bi bi-arrow-right ms-2"></i>
                                    </a>
                                @endauth
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sub-Footer Strip matching Image 2 -->
    <div class="cit-sub-footer py-3 position-relative overflow-hidden">
        <div class="container-xl d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-mortarboard-fill text-primary fs-5"></i>
                <span class="fw-bold text-navy">GPI LMS</span>
                <span class="text-muted">|</span>
                <span class="text-secondary small">Government Polytechnic Institute, Gilgit</span>
            </div>
            <div class="text-secondary fw-semibold small fst-italic">
                Learn &bull; Practice &bull; Grow
            </div>
        </div>
    </div>

    {{-- Main Full Footer --}}
    @include('sections.footer')

</body>
</html>
