<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Electrical Technology - Government Polytechnic Institute, Gilgit (GPI Gilgit)">

    <title>Electrical Technology - GPI Gilgit</title>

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
        .dept-hero-section {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 50%, #ffffff 100%);
            position: relative;
            overflow: hidden;
        }

        .dept-visual-box {
            position: relative;
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0 16px 40px -12px rgba(217, 119, 6, 0.22);
        }

        .floating-pill {
            position: absolute;
            z-index: 3;
            background: rgba(15, 23, 42, 0.88);
            color: #ffffff;
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50rem;
            padding: 0.35rem 0.95rem;
            font-size: 0.8rem;
            font-weight: 600;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }

        .floating-pill-warning {
            background: rgba(217, 119, 6, 0.95);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .quick-access-btn {
            background-color: #fffdf5;
            border: 1.5px solid #fed7aa;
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
            border-color: #f59e0b;
            box-shadow: 0 8px 20px -4px rgba(245, 158, 11, 0.2);
            color: #d97706;
        }

        .start-learning-card-et {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            color: #ffffff;
            border-radius: 1.25rem;
            position: relative;
            overflow: hidden;
        }

        .et-sub-footer {
            background: #fffbeb;
            border-top: 1px solid #fef3c7;
            color: #78350f;
            font-size: 0.9rem;
        }
    </style>
</head>
<body class="gpi-body bg-light-subtle">

    {{-- Top Navbar --}}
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
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#etNavMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Links & Right Area -->
            <div class="collapse navbar-collapse" id="etNavMenu">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 align-items-lg-center gap-1">
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-medium px-3" href="{{ url('/') }}">
                            <i class="bi bi-house-door-fill text-primary me-1"></i> Home
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-dark fw-semibold px-2 text-warning" href="#" role="button" data-bs-toggle="dropdown">
                            Departments
                        </a>
                        <ul class="dropdown-menu border-0 shadow-sm rounded-3 py-2">
                            <li><a class="dropdown-item py-2" href="{{ route('department.cit') }}"><i class="bi bi-laptop me-2 text-primary"></i>Computer Information Tech (CIT)</a></li>
                            <li><a class="dropdown-item py-2 active bg-warning text-dark fw-bold" href="{{ route('department.electrical') }}"><i class="bi bi-lightning-charge me-2"></i>Electrical Technology</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('department.civil') }}"><i class="bi bi-buildings me-2 text-success"></i>Civil Technology</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-medium px-2" href="#courses">Courses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-medium px-2" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-medium px-2" href="{{ url('/') }}#features">Notices</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-medium px-2" href="{{ url('/') }}#departments">All Technologies</a>
                    </li>
                </ul>

                <!-- Right Side Actions: Search, Notification & Auth -->
                <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ route('home') }}" class="btn btn-warning rounded-pill px-4 py-2 fw-semibold d-inline-flex align-items-center shadow-sm text-dark">
                                <i class="bi bi-person-fill me-1"></i> Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-warning rounded-pill px-4 py-2 fw-semibold d-inline-flex align-items-center shadow-sm text-dark">
                                <i class="bi bi-person-fill me-1"></i> Login <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Electrical Hero Section matching New Graphic -->
    <section class="dept-hero-section py-5">
        <div class="container-xl py-lg-4">
            <div class="row align-items-center g-5">
                <!-- Left Details matching Image -->
                <div class="col-lg-6">
                    <div class="d-flex align-items-center gap-2 mb-3 text-secondary small fw-semibold">
                        <span class="hero-tagline-dash bg-primary" style="width: 28px; height: 2px;"></span>
                        <span>Learn &bull; Innovate &bull; Excel</span>
                    </div>

                    <h1 class="display-4 fw-bolder text-navy mb-3 lh-sm" style="letter-spacing: -1px;">
                        Electrical<br>
                        <span class="text-primary d-inline-flex align-items-center">
                            Technology <i class="bi bi-lightning-charge-fill ms-2 fs-2 text-primary"></i>
                        </span><br>
                        <span class="fs-2 text-dark fw-bold">Department</span>
                    </h1>

                    <p class="lead text-secondary mb-4" style="max-width: 520px; font-size: 1.15rem; line-height: 1.6;">
                        Powering Knowledge, Building a Brighter Future.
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

                <!-- Right Visual: New Electrical Engineering Graphic -->
                <div class="col-lg-6">
                    <div class="dept-visual-box position-relative overflow-hidden rounded-4 shadow-sm border border-primary-subtle">
                        <img src="{{ asset('images/electrical-hero-visual.png') }}" alt="Electrical Technology Department - GPI Gilgit" class="img-fluid w-100 object-fit-cover rounded-4">
                    </div>
                </div>
            </div>

            <!-- 4 Modern Features Strip matching Image -->
            <div class="row g-3 mt-4 pt-3">
                <div class="col-6 col-lg-3">
                    <div class="card h-100 border rounded-4 p-3 bg-white shadow-2xs d-flex flex-row align-items-center gap-3 transition-hover">
                        <div class="bg-primary-subtle text-primary rounded-3 p-2 fs-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                            <i class="bi bi-cpu-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-navy mb-0 small">Explore Subjects</h6>
                            <small class="text-secondary" style="font-size: 0.74rem;">Learn Core Electrical Concepts</small>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="card h-100 border rounded-4 p-3 bg-white shadow-2xs d-flex flex-row align-items-center gap-3 transition-hover">
                        <div class="bg-primary-subtle text-primary rounded-3 p-2 fs-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-navy mb-0 small">Smart Learning</h6>
                            <small class="text-secondary" style="font-size: 0.74rem;">Anywhere, Anytime</small>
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

    <!-- Middle Section: About Electrical & 4 Technical Pillars -->
    <section id="about" class="py-5 bg-white">
        <div class="container-xl py-3">
            <div class="row g-4 align-items-stretch">
                <!-- Left: About Department Card -->
                <div class="col-lg-6">
                    <div class="card h-100 border rounded-4 p-4 p-md-5 shadow-xs bg-light-subtle">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="bi bi-lightning-charge-fill text-warning fs-4"></i>
                            <h4 class="fw-bold text-navy mb-0">About Electrical Department</h4>
                        </div>

                        <p class="text-secondary mb-4 leading-relaxed">
                            The Department of Electrical Technology at GPI Gilgit equips students with technical expertise in high-voltage grids, power plant distribution, modern switchgear protection, and automated robotic PLC controls.
                        </p>

                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <h6 class="fw-bold text-navy mb-2">Key Highlights</h6>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-2 text-navy fw-medium">
                                    <i class="bi bi-check-circle-fill text-warning"></i> 3-Year DAE Certification
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-2 text-navy fw-medium">
                                    <i class="bi bi-check-circle-fill text-warning"></i> Modern High-Voltage Labs
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-2 text-navy fw-medium">
                                    <i class="bi bi-check-circle-fill text-warning"></i> Industrial Automation
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-2 text-navy fw-medium">
                                    <i class="bi bi-check-circle-fill text-warning"></i> WAPDA / Power Sector Careers
                                </div>
                            </div>
                        </div>

                        <div class="mt-auto">
                            <a href="{{ route('register') }}?dept=2" class="btn btn-outline-warning text-dark rounded-pill px-4 py-2 fw-semibold">
                                Enrol in DAE Electrical <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right: 4 Technical Pillars (2x2 Grid) -->
                <div class="col-lg-6">
                    <div class="row g-3 h-100">
                        <div class="col-sm-6">
                            <div class="card border rounded-4 p-4 h-100 shadow-xs bg-white transition-hover d-flex flex-row align-items-center gap-3">
                                <div class="bg-warning-subtle text-warning rounded-4 p-3 fs-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 54px; height: 54px;">
                                    <i class="bi bi-lightning-fill"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-navy mb-1 lh-sm">Power Systems &amp; Grid</h6>
                                    <small class="text-secondary">Transmission &amp; Distribution</small>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="card border rounded-4 p-4 h-100 shadow-xs bg-white transition-hover d-flex flex-row align-items-center gap-3">
                                <div class="bg-warning-subtle text-warning rounded-4 p-3 fs-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 54px; height: 54px;">
                                    <i class="bi bi-cpu-fill"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-navy mb-1 lh-sm">Industrial Automation</h6>
                                    <small class="text-secondary">PLC &amp; Microcontrollers</small>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="card border rounded-4 p-4 h-100 shadow-xs bg-white transition-hover d-flex flex-row align-items-center gap-3">
                                <div class="bg-warning-subtle text-warning rounded-4 p-3 fs-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 54px; height: 54px;">
                                    <i class="bi bi-gear-wide-connected"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-navy mb-1 lh-sm">AC &amp; DC Machines</h6>
                                    <small class="text-secondary">Motors, Dynamos &amp; Turbines</small>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="card border rounded-4 p-4 h-100 shadow-xs bg-white transition-hover d-flex flex-row align-items-center gap-3">
                                <div class="bg-warning-subtle text-warning rounded-4 p-3 fs-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 54px; height: 54px;">
                                    <i class="bi bi-shield-fill-check"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-navy mb-1 lh-sm">Switchgear &amp; Protection</h6>
                                    <small class="text-secondary">Circuit Breakers &amp; Relays</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3 Classes Breakdown Section -->
    <section id="courses" class="py-5 bg-light-subtle">
        <div class="container-xl py-3">
            <div class="text-center mb-5">
                <span class="badge bg-warning text-dark rounded-pill px-3 py-1-5 fw-semibold mb-2">Academic Roadmap</span>
                <h2 class="fw-bold text-navy">Electrical Technology 3-Year Curriculum</h2>
                <p class="text-secondary small">Comprehensive training structured across 3 progressive academic years</p>
            </div>

            <div class="row g-4">
                <!-- 1st Year -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border rounded-4 p-4 bg-white shadow-xs d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-1">1st Year DAE</span>
                            <span class="text-muted small">Foundation</span>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">First Year Class</h4>
                        <p class="text-secondary small mb-3">Direct current principles, workshop tools, wiring safety standards, and engineering math.</p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="bi bi-book text-warning me-1"></i> Core Subjects:</h6>
                        <ul class="list-unstyled small text-secondary mb-4">
                            <li class="mb-1"><i class="bi bi-check2 text-warning me-1"></i> Principles of Electrical Engineering (ET-115)</li>
                            <li class="mb-1"><i class="bi bi-check2 text-warning me-1"></i> Basic Electronics (ET-125)</li>
                            <li class="mb-1"><i class="bi bi-check2 text-warning me-1"></i> Electrical Wiring Practice (ET-146)</li>
                            <li class="mb-1"><i class="bi bi-check2 text-warning me-1"></i> Applied Mathematics &amp; Physics</li>
                        </ul>
                        <div class="mt-auto pt-3 border-top">
                            <a href="{{ route('register') }}?dept=2&year=1st+Year" class="btn btn-outline-warning text-dark w-100 rounded-pill py-2 fw-semibold">
                                Register in 1st Year &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 2nd Year -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border rounded-4 p-4 bg-white shadow-xs d-flex flex-column border-warning">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-1">2nd Year DAE</span>
                            <span class="badge bg-warning-subtle text-dark">Intermediate</span>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">Second Year Class</h4>
                        <p class="text-secondary small mb-3">Alternating current machinery, transformers, measuring meters, and line networks.</p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="bi bi-book text-warning me-1"></i> Core Subjects:</h6>
                        <ul class="list-unstyled small text-secondary mb-4">
                            <li class="mb-1"><i class="bi bi-check2 text-warning me-1"></i> AC Machines &amp; Alternators (ET-213)</li>
                            <li class="mb-1"><i class="bi bi-check2 text-warning me-1"></i> Electrical Instruments &amp; Measurements (ET-223)</li>
                            <li class="mb-1"><i class="bi bi-check2 text-warning me-1"></i> Industrial Electronics (ET-233)</li>
                            <li class="mb-1"><i class="bi bi-check2 text-warning me-1"></i> Circuit Analysis &amp; Line Networks (ET-242)</li>
                        </ul>
                        <div class="mt-auto pt-3 border-top">
                            <a href="{{ route('register') }}?dept=2&year=2nd+Year" class="btn btn-warning text-dark w-100 rounded-pill py-2 fw-bold shadow-xs">
                                Register in 2nd Year &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 3rd Year -->
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border rounded-4 p-4 bg-white shadow-xs d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-1">3rd Year DAE</span>
                            <span class="text-muted small">Final Specialization</span>
                        </div>
                        <h4 class="fw-bold text-navy mb-2">Final Year Class</h4>
                        <p class="text-secondary small mb-3">High-voltage generation, industrial PLC automation, switchgear protection, and capstone project.</p>
                        <h6 class="fw-bold text-navy small mb-2"><i class="bi bi-book text-warning me-1"></i> Core Subjects:</h6>
                        <ul class="list-unstyled small text-secondary mb-4">
                            <li class="mb-1"><i class="bi bi-check2 text-warning me-1"></i> Power Generation, Transmission &amp; Dist. (ET-313)</li>
                            <li class="mb-1"><i class="bi bi-check2 text-warning me-1"></i> Switchgear &amp; Protective Relays (ET-323)</li>
                            <li class="mb-1"><i class="bi bi-check2 text-warning me-1"></i> Industrial Automation &amp; PLC Control (ET-332)</li>
                            <li class="mb-1"><i class="bi bi-check2 text-warning me-1"></i> Final Year Electrical Engineering Project (ET-364)</li>
                        </ul>
                        <div class="mt-auto pt-3 border-top">
                            <a href="{{ route('register') }}?dept=2&year=3rd+Year" class="btn btn-outline-warning text-dark w-100 rounded-pill py-2 fw-semibold">
                                Register in 3rd Year &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Access & CTA -->
    <section class="py-5 bg-white">
        <div class="container-xl py-3">
            <div class="row g-4 align-items-stretch">
                <!-- Left: Quick Access Grid (6 Items) -->
                <div class="col-lg-7">
                    <div class="mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-grid-3x3-gap-fill text-warning fs-5"></i>
                        <h4 class="fw-bold text-navy mb-0">Quick Access</h4>
                    </div>

                    <div class="row row-cols-2 row-cols-sm-3 g-3">
                        <div class="col">
                            <a href="{{ route('login') }}" class="quick-access-btn">
                                <div class="text-warning fs-2 mb-2"><i class="bi bi-book"></i></div>
                                <h6 class="fw-bold mb-0">Courses</h6>
                            </a>
                        </div>
                        <div class="col">
                            <a href="{{ route('login') }}" class="quick-access-btn">
                                <div class="text-warning fs-2 mb-2"><i class="bi bi-calendar-event"></i></div>
                                <h6 class="fw-bold mb-0">Timetable</h6>
                            </a>
                        </div>
                        <div class="col">
                            <a href="{{ route('login') }}" class="quick-access-btn">
                                <div class="text-warning fs-2 mb-2"><i class="bi bi-clipboard-check"></i></div>
                                <h6 class="fw-bold mb-0">Assignments</h6>
                            </a>
                        </div>
                        <div class="col">
                            <a href="{{ route('login') }}" class="quick-access-btn">
                                <div class="text-warning fs-2 mb-2"><i class="bi bi-bar-chart-line"></i></div>
                                <h6 class="fw-bold mb-0">Results</h6>
                            </a>
                        </div>
                        <div class="col">
                            <a href="{{ route('login') }}" class="quick-access-btn">
                                <div class="text-warning fs-2 mb-2"><i class="bi bi-people"></i></div>
                                <h6 class="fw-bold mb-0">Teachers</h6>
                            </a>
                        </div>
                        <div class="col">
                            <a href="{{ route('login') }}" class="quick-access-btn">
                                <div class="text-warning fs-2 mb-2"><i class="bi bi-file-earmark-text"></i></div>
                                <h6 class="fw-bold mb-0">Resources</h6>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right: Start Learning Card -->
                <div class="col-lg-5">
                    <div class="card h-100 start-learning-card-et p-4 p-md-5 d-flex flex-column justify-content-between shadow-sm">
                        <div class="d-flex align-items-start gap-3 mb-4">
                            <div class="fs-1 text-white bg-white bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center p-3" style="width: 64px; height: 64px;">
                                <i class="bi bi-lightning-charge-fill"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold text-white mb-2">Power Your Career Today!</h3>
                                <p class="text-white-50 mb-0">Your journey in Electrical Engineering begins at GPI Gilgit.</p>
                            </div>
                        </div>

                        <div>
                            <a href="{{ route('register') }}?dept=2" class="btn btn-light rounded-pill px-4 py-2-5 fw-bold text-dark shadow-sm d-inline-flex align-items-center">
                                Enrol in Electrical Portal <i class="bi bi-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sub-Footer Strip -->
    <div class="et-sub-footer py-3 position-relative overflow-hidden">
        <div class="container-xl d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-lightning-charge-fill text-warning fs-5"></i>
                <span class="fw-bold text-navy">GPI LMS</span>
                <span class="text-muted">|</span>
                <span class="text-secondary small">Department of Electrical Technology &bull; GPI Gilgit</span>
            </div>
            <div class="text-secondary fw-semibold small fst-italic">
                Power &bull; Precision &bull; Innovation
            </div>
        </div>
    </div>

    {{-- Main Full Footer --}}
    @include('sections.footer')

</body>
</html>
