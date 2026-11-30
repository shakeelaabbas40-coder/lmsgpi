<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="About Government Polytechnic Institute (GPI) Gilgit - Vision, Mission, History, Faculty, and Smart LMS Platform">

    <title>About Us - Government Polytechnic Institute, Gilgit | GPI LMS</title>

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

    <!-- GPI LMS Custom Theme Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/gpi.css') }}">

    <style>
        .about-hero-section {
            background: linear-gradient(135deg, #0b1a30 0%, #112d58 50%, #0d6efd 100%);
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }

        .about-hero-pattern {
            position: absolute;
            inset: 0;
            opacity: 0.08;
            background-image: radial-gradient(#ffffff 1.5px, transparent 1.5px);
            background-size: 24px 24px;
            pointer-events: none;
        }

        .about-card {
            border: 1px solid rgba(13, 110, 253, 0.12);
            border-radius: 1.25rem;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            background: #ffffff;
        }

        .about-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 32px -8px rgba(13, 110, 253, 0.12);
            border-color: rgba(13, 110, 253, 0.3);
        }

        .facility-icon-box {
            width: 58px;
            height: 58px;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .principal-quote-box {
            background: linear-gradient(145deg, #f0f7ff 0%, #ffffff 100%);
            border-left: 5px solid var(--gpi-primary);
            border-radius: 1.25rem;
            box-shadow: 0 12px 30px -10px rgba(13, 110, 253, 0.1);
        }

        .value-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 50rem;
            background: #f0f7ff;
            color: #0b1a30;
            font-weight: 600;
            font-size: 0.9rem;
            border: 1px solid #dbeafe;
        }

        .badge-dept {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
    </style>
</head>
<body class="gpi-body">

    {{-- Top Navbar / Header Section --}}
    @include('sections.navbar')

    <main>
        {{-- ========================================================
             1. About Hero & Breadcrumb Section
             ======================================================== --}}
        <section class="about-hero-section py-5 position-relative">
            <div class="about-hero-pattern"></div>
            <div class="container-xl py-4 position-relative z-1">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white-50 text-decoration-none"><i class="bi bi-house-door me-1"></i> Home</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">About Us</li>
                    </ol>
                </nav>

                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1-5 rounded-pill bg-white bg-opacity-15 text-white small fw-bold mb-3">
                            <i class="bi bi-mortarboard-fill text-warning"></i> Government of Gilgit-Baltistan
                        </div>
                        <h1 class="display-5 fw-extrabold text-white mb-3 lh-sm">
                            Government Polytechnic Institute, Gilgit
                        </h1>
                        <p class="lead text-white-50 mb-4" style="max-width: 720px;">
                            Pioneering technical and vocational engineering education in Gilgit-Baltistan since establishment. Empowering youth with practical skills, innovative minds, and digital smart learning via <strong>GPI LMS</strong>.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="#history" class="btn btn-primary rounded-pill px-4 py-2-5 fw-semibold shadow-sm d-inline-flex align-items-center">
                                <i class="bi bi-compass me-2"></i> Explore Our Story
                            </a>
                            <a href="{{ url('/#departments') }}" class="btn btn-outline-light rounded-pill px-4 py-2-5 fw-semibold d-inline-flex align-items-center">
                                <i class="bi bi-book-half me-2"></i> Academic Programs
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4 text-center d-none d-lg-block">
                        <div class="p-4 bg-white bg-opacity-10 rounded-4 border border-white border-opacity-20 backdrop-blur">
                            <img src="{{ asset('images/logo.png') }}" alt="GPI Emblem" class="img-fluid rounded-circle p-2 bg-white shadow-lg mb-3" width="130" height="130">
                            <h5 class="fw-bold text-white mb-1">GPI LMS</h5>
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-1 small fw-bold">Session 2024–2026</span>
                            <p class="text-white-50 small mt-2 mb-0">Learn Today &bull; Lead Tomorrow</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ========================================================
             2. Institute Overview & Campus Heritage
             ======================================================== --}}
        <section id="history" class="py-5 bg-white position-relative">
            <div class="container-xl py-3">
                <div class="row align-items-center g-4 g-lg-5">
                    <!-- Left: Campus Image Showcase -->
                    <div class="col-lg-6">
                        <div class="position-relative rounded-4 overflow-hidden shadow-lg border">
                            <img src="{{ asset('images/gpi-campus-panorama.jpg') }}" alt="GPI Gilgit Campus" class="img-fluid w-100 object-fit-cover" style="min-height: 380px;">
                            <div class="position-absolute bottom-0 start-0 end-0 p-4 text-white" style="background: linear-gradient(180deg, transparent 0%, rgba(11, 26, 48, 0.92) 100%);">
                                <div class="d-flex justify-content-between align-items-end">
                                    <div>
                                        <h5 class="fw-bold mb-1 text-white"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Main Campus</h5>
                                        <p class="small text-white-50 mb-0">Government Polytechnic Institute, Gilgit, GB, Pakistan</p>
                                    </div>
                                    <span class="badge bg-primary text-white rounded-pill px-3 py-1-5 fw-semibold small">KP-BTE Affiliated</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Overview Description -->
                    <div class="col-lg-6">
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1-5 rounded-pill bg-primary-subtle text-primary small fw-bold mb-2">
                            <i class="bi bi-building"></i> Overview &amp; Background
                        </div>
                        <h2 class="fw-bold text-navy mb-3">Nurturing Technical Leaders of Tomorrow</h2>
                        <p class="text-secondary mb-3">
                            <strong>Government Polytechnic Institute (GPI) Gilgit</strong> is the premier state-owned technical institute operating under the Directorate of Technical Education and Vocational Training, Government of Gilgit-Baltistan.
                        </p>
                        <p class="text-secondary mb-4">
                            The institute offers 3-Year Diploma of Associate Engineering (DAE) programs affiliated with the Technical Board. With state-of-the-art computer labs, high-voltage electrical machinery workshops, and modern civil engineering testing facilities, GPI Gilgit bridges the gap between academic theory and real-world industrial demand.
                        </p>

                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light border">
                                    <div class="rounded-circle bg-primary text-white p-2 fs-4 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                        <i class="bi bi-shield-check"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-navy mb-0">Government Accredited</h6>
                                        <small class="text-secondary">Official Recognized DAE</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-light border">
                                    <div class="rounded-circle bg-success text-white p-2 fs-4 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                        <i class="bi bi-cpu-fill"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-navy mb-0">Digital Campus</h6>
                                        <small class="text-secondary">Full Smart LMS Integration</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ========================================================
             3. Vision, Mission & Core Values
             ======================================================== --}}
        <section class="py-5 bg-light-subtle position-relative" style="background: linear-gradient(180deg, #f0f7ff 0%, #ffffff 100%);">
            <div class="container-xl py-3">
                <div class="text-center mb-5">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1-5 rounded-pill bg-primary-subtle text-primary small fw-bold mb-2">
                        <i class="bi bi-bullseye"></i> Direction &amp; Ideology
                    </div>
                    <h2 class="fw-bold text-navy mb-2">Our Vision &amp; Mission</h2>
                    <p class="text-secondary small" style="max-width: 600px; margin: 0 auto;">
                        Guiding our institute to become the center of technological excellence and community transformation across Gilgit-Baltistan.
                    </p>
                </div>

                <div class="row g-4 mb-5">
                    <!-- Vision Card -->
                    <div class="col-md-6">
                        <div class="about-card p-4 h-100 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="facility-icon-box bg-primary text-white">
                                    <i class="bi bi-eye-fill"></i>
                                </div>
                                <div>
                                    <span class="badge bg-primary-subtle text-primary rounded-pill px-2-5 py-1 small fw-bold">Our Vision</span>
                                    <h4 class="fw-bold text-navy mb-0 mt-1">Center of Technical Excellence</h4>
                                </div>
                            </div>
                            <p class="text-secondary mb-0 lh-base">
                                To be recognized as the premier polytechnic and vocational learning hub in northern Pakistan, known for producing ethically grounded, highly skilled, and technologically adept associate engineers capable of driving economic growth and industrial innovation.
                            </p>
                        </div>
                    </div>

                    <!-- Mission Card -->
                    <div class="col-md-6">
                        <div class="about-card p-4 h-100 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="facility-icon-box bg-success text-white">
                                    <i class="bi bi-flag-fill"></i>
                                </div>
                                <div>
                                    <span class="badge bg-success-subtle text-success rounded-pill px-2-5 py-1 small fw-bold">Our Mission</span>
                                    <h4 class="fw-bold text-navy mb-0 mt-1">Practical Education for Career Readiness</h4>
                                </div>
                            </div>
                            <p class="text-secondary mb-0 lh-base">
                                To provide accessible, high-quality technical education through hands-on practical lab experiences, rigorous curriculum standards, dedicated faculty mentorship, and digital e-learning platforms (GPI LMS) that prepare students for leadership in technical professions.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Core Values Row -->
                <div class="card border-0 rounded-4 p-4 shadow-sm bg-white">
                    <h5 class="fw-bold text-navy mb-3 text-center"><i class="bi bi-gem text-primary me-2"></i>Our Guiding Core Values</h5>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <span class="value-pill"><i class="bi bi-check-circle-fill text-primary"></i> Practical Competence</span>
                        <span class="value-pill"><i class="bi bi-shield-lock-fill text-success"></i> Academic Integrity</span>
                        <span class="value-pill"><i class="bi bi-lightbulb-fill text-warning"></i> Technical Innovation</span>
                        <span class="value-pill"><i class="bi bi-people-fill text-info"></i> Inclusivity &amp; Merit</span>
                        <span class="value-pill"><i class="bi bi-award-fill text-danger"></i> Discipline &amp; Professionalism</span>
                        <span class="value-pill"><i class="bi bi-globe-americas text-primary"></i> Regional Development</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- ========================================================
             4. Principal's Message Section
             ======================================================== --}}
        <section class="py-5 bg-white">
            <div class="container-xl py-3">
                <div class="principal-quote-box p-4 p-md-5">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-3 text-center">
                            <div class="d-inline-block position-relative mb-2">
                                <div class="rounded-circle p-1 bg-white shadow border border-3 border-primary overflow-hidden mx-auto" style="width: 150px; height: 150px;">
                                    <img src="{{ asset('images/principal.jpg') }}?v=2" alt="Engr. Syed Shabiaull Hassan - Principal GPI Gilgit" class="w-100 h-100 object-fit-cover rounded-circle" style="object-position: center top;">
                                </div>
                                <span class="badge bg-primary text-white position-absolute bottom-0 start-50 translate-middle-x rounded-pill px-3 py-1 small fw-bold shadow-sm">Principal</span>
                            </div>
                            <h5 class="fw-bold text-navy mt-2 mb-0">Engr. Syed Shabiaull Hassan</h5>
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-2-5 py-0-5 small fw-semibold mt-1">Head of Institute</span>
                            <p class="text-secondary small mt-1 mb-0">Government Polytechnic Institute, Gilgit</p>
                        </div>

                        <div class="col-lg-9 border-start-lg ps-lg-4">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bi bi-quote text-primary display-5 lh-1"></i>
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 small fw-bold">Message From The Principal</span>
                            </div>
                            <blockquote class="text-secondary fs-6 mb-3 fst-italic">
                                "Welcome to Government Polytechnic Institute, Gilgit. In this area of rapid technological advancement, technical skills and vocational expertise are the most powerful catalysts for personal and national progress. Our aim is to empower the energetic youth of Gilgit-Baltistan with market-relevant engineering knowledge, hands-on workshop training, and digital competence. Through our official GPI LMS platform, we are committed to making academic schedules, resources, and attendance transparent and accessible. We welcome every aspiring engineer to embark on this transformative journey with us."
                            </blockquote>
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-2 border-top">
                                <span class="fw-bold text-navy small"><i class="bi bi-mortarboard-fill text-primary me-1"></i> Directorate of Technical Education, GB</span>
                                <span class="text-muted small">Government of Gilgit-Baltistan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ========================================================
             5. Three Academic Disciplines (DAE Programs)
             ======================================================== --}}
        <section class="py-5 bg-light-subtle">
            <div class="container-xl py-3">
                <div class="text-center mb-5">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1-5 rounded-pill bg-primary-subtle text-primary small fw-bold mb-2">
                        <i class="bi bi-journal-bookmark-fill"></i> DAE Disciplines
                    </div>
                    <h2 class="fw-bold text-navy mb-2">Our Academic Departments</h2>
                    <p class="text-secondary small" style="max-width: 600px; margin: 0 auto;">
                        Three-year accredited technical diploma programs combining strong fundamentals with industry-focused practical mastery.
                    </p>
                </div>

                <div class="row g-4">
                    <!-- CIT Department -->
                    <div class="col-lg-4 col-md-6">
                        <div class="about-card p-4 h-100 d-flex flex-column shadow-xs">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="facility-icon-box bg-primary-subtle text-primary">
                                    <i class="bi bi-laptop"></i>
                                </div>
                                <span class="badge bg-primary text-white rounded-pill px-2-5 py-1 badge-dept">CIT</span>
                            </div>
                            <h5 class="fw-bold text-navy mb-2">Computer Information Technology</h5>
                            <p class="text-secondary small mb-4 flex-grow-1">
                                Full-stack Web Development, Relational Databases (RDBMS), Computer Networks (Cisco/CCNA), Operating Systems, and Final Year Software Capstones.
                            </p>
                            <div class="border-top pt-3 d-flex justify-content-between align-items-center mt-auto">
                                <span class="small fw-semibold text-muted"><i class="bi bi-clock-history me-1"></i> 3-Year DAE</span>
                                <a href="{{ route('department.cit') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                                    Department Details <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Electrical Department -->
                    <div class="col-lg-4 col-md-6">
                        <div class="about-card p-4 h-100 d-flex flex-column shadow-xs">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="facility-icon-box bg-warning-subtle text-warning">
                                    <i class="bi bi-lightning-charge"></i>
                                </div>
                                <span class="badge bg-warning text-dark rounded-pill px-2-5 py-1 badge-dept">ET</span>
                            </div>
                            <h5 class="fw-bold text-navy mb-2">Electrical Technology</h5>
                            <p class="text-secondary small mb-4 flex-grow-1">
                                AC/DC Electrical Machines, Power Transmission &amp; Distribution, Switchgear &amp; Protection, Industrial PLC Automation, and Electrical Wiring.
                            </p>
                            <div class="border-top pt-3 d-flex justify-content-between align-items-center mt-auto">
                                <span class="small fw-semibold text-muted"><i class="bi bi-clock-history me-1"></i> 3-Year DAE</span>
                                <a href="{{ route('department.electrical') }}" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3 fw-semibold">
                                    Department Details <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Civil Department -->
                    <div class="col-lg-4 col-md-6 mx-auto">
                        <div class="about-card p-4 h-100 d-flex flex-column shadow-xs">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="facility-icon-box bg-success-subtle text-success">
                                    <i class="bi bi-buildings"></i>
                                </div>
                                <span class="badge bg-success text-white rounded-pill px-2-5 py-1 badge-dept">CT</span>
                            </div>
                            <h5 class="fw-bold text-navy mb-2">Civil Technology</h5>
                            <p class="text-secondary small mb-4 flex-grow-1">
                                Advanced Land Surveying (Total Station &amp; Theodolite), Concrete &amp; Soil Mechanics, Structural CAD Drafting, Public Health, and Highway Engineering.
                            </p>
                            <div class="border-top pt-3 d-flex justify-content-between align-items-center mt-auto">
                                <span class="small fw-semibold text-muted"><i class="bi bi-clock-history me-1"></i> 3-Year DAE</span>
                                <a href="{{ route('department.civil') }}" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold">
                                    Department Details <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ========================================================
             6. Campus Facilities & Technical Laboratories
             ======================================================== --}}
        <section class="py-5 bg-white">
            <div class="container-xl py-3">
                <div class="text-center mb-5">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1-5 rounded-pill bg-primary-subtle text-primary small fw-bold mb-2">
                        <i class="bi bi-tools"></i> Infrastructure
                    </div>
                    <h2 class="fw-bold text-navy mb-2">Campus Facilities &amp; Labs</h2>
                    <p class="text-secondary small" style="max-width: 600px; margin: 0 auto;">
                        Modern equipment, spacious workshops, and digital resources to foster hands-on learning.
                    </p>
                </div>

                <div class="row g-4">
                    <!-- Facility 1 -->
                    <div class="col-md-6 col-lg-3">
                        <div class="p-4 rounded-4 border bg-light h-100 text-center shadow-2xs">
                            <div class="rounded-circle bg-primary text-white mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 58px; height: 58px; font-size: 1.5rem;">
                                <i class="bi bi-pc-display"></i>
                            </div>
                            <h6 class="fw-bold text-navy mb-2">Modern Computer Labs</h6>
                            <p class="text-secondary small mb-0">High-performance workstations with software suites, IDEs, and dedicated LAN infrastructure.</p>
                        </div>
                    </div>

                    <!-- Facility 2 -->
                    <div class="col-md-6 col-lg-3">
                        <div class="p-4 rounded-4 border bg-light h-100 text-center shadow-2xs">
                            <div class="rounded-circle bg-warning text-dark mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 58px; height: 58px; font-size: 1.5rem;">
                                <i class="bi bi-motherboard"></i>
                            </div>
                            <h6 class="fw-bold text-navy mb-2">Electrical Workshops</h6>
                            <p class="text-secondary small mb-0">Machine test benches, transformers, protection panels, and PLC automation modules.</p>
                        </div>
                    </div>

                    <!-- Facility 3 -->
                    <div class="col-md-6 col-lg-3">
                        <div class="p-4 rounded-4 border bg-light h-100 text-center shadow-2xs">
                            <div class="rounded-circle bg-success text-white mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 58px; height: 58px; font-size: 1.5rem;">
                                <i class="bi bi-compass"></i>
                            </div>
                            <h6 class="fw-bold text-navy mb-2">Survey &amp; Civil Testing</h6>
                            <p class="text-secondary small mb-0">Total stations, optical levels, concrete compression presses, and soil testing apparatus.</p>
                        </div>
                    </div>

                    <!-- Facility 4 -->
                    <div class="col-md-6 col-lg-3">
                        <div class="p-4 rounded-4 border bg-light h-100 text-center shadow-2xs">
                            <div class="rounded-circle bg-info text-white mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 58px; height: 58px; font-size: 1.5rem;">
                                <i class="bi bi-book"></i>
                            </div>
                            <h6 class="fw-bold text-navy mb-2">Technical Library</h6>
                            <p class="text-secondary small mb-0">Curated engineering textbooks, reference standards, and quiet study spaces for students.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ========================================================
             7. Key Numbers & Achievements
             ======================================================== --}}
        <section class="py-5 text-white position-relative" style="background: #0b1a30;">
            <div class="container-xl py-2">
                <div class="row g-4 text-center">
                    <div class="col-6 col-md-3">
                        <h2 class="display-5 fw-bold text-primary mb-1">1000+</h2>
                        <span class="text-white-50 small fw-medium">Students &amp; Alumni</span>
                    </div>
                    <div class="col-6 col-md-3">
                        <h2 class="display-5 fw-bold text-warning mb-1">3+</h2>
                        <span class="text-white-50 small fw-medium">DAE Disciplines</span>
                    </div>
                    <div class="col-6 col-md-3">
                        <h2 class="display-5 fw-bold text-success mb-1">20+</h2>
                        <span class="text-white-50 small fw-medium">Qualified Faculty &amp; Staff</span>
                    </div>
                    <div class="col-6 col-md-3">
                        <h2 class="display-5 fw-bold text-info mb-1">100%</h2>
                        <span class="text-white-50 small fw-medium">Practical Lab Orientation</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- ========================================================
             8. Call-To-Action (Explore LMS & Portal)
             ======================================================== --}}
        <section class="py-5 bg-white">
            <div class="container-xl py-3">
                <div class="rounded-4 p-4 p-md-5 text-center position-relative overflow-hidden shadow-sm border" style="background: linear-gradient(135deg, #eef6ff 0%, #ffffff 100%);">
                    <img src="{{ asset('images/books-cap.png') }}" alt="Academic Cap" class="mb-3" width="90">
                    <h3 class="fw-bold text-navy mb-2">Ready to Start Your Learning Journey?</h3>
                    <p class="text-secondary mb-4 mx-auto" style="max-width: 600px;">
                        Access your class timetables, attendance records, assignments, and exam results directly through the GPI LMS Smart Portal.
                    </p>
                    <div class="d-flex justify-content-center flex-wrap gap-3">
                        <a href="{{ Auth::check() ? route('home') : route('login') }}" class="btn btn-primary rounded-pill px-4 py-2-5 fw-semibold shadow-sm d-inline-flex align-items-center">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Open Student Portal
                        </a>
                        <a href="{{ url('/#timetable') }}" class="btn btn-outline-primary rounded-pill px-4 py-2-5 fw-semibold d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#timetableModal">
                            <i class="bi bi-clock-history me-2"></i> View Weekly Timetable
                        </a>
                        <a href="#" class="btn btn-outline-secondary rounded-pill px-4 py-2-5 fw-semibold d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#supportModal">
                            <i class="bi bi-headset me-2"></i> Contact Administration
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer Section --}}
    @include('sections.footer')

    {{-- Interactive Modals (Timetable, Date Sheet, Events, Support, Video, Notices, FAQs) --}}
    @include('sections.modals')

    <!-- Theme Toggle & Smooth Scroll Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const themeToggleBtn = document.getElementById('themeToggleBtn');
            const themeIcon = document.getElementById('themeIcon');
            const htmlElement = document.documentElement;

            const savedTheme = localStorage.getItem('gpi-theme') || 'light';
            setTheme(savedTheme);

            if (themeToggleBtn) {
                themeToggleBtn.addEventListener('click', function () {
                    const currentTheme = htmlElement.getAttribute('data-bs-theme');
                    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                    setTheme(newTheme);
                });
            }

            function setTheme(theme) {
                htmlElement.setAttribute('data-bs-theme', theme);
                localStorage.setItem('gpi-theme', theme);

                if (themeIcon) {
                    if (theme === 'dark') {
                        themeIcon.classList.remove('bi-sun', 'text-secondary');
                        themeIcon.classList.add('bi-moon-stars-fill', 'text-warning');
                    } else {
                        themeIcon.classList.remove('bi-moon-stars-fill', 'text-warning');
                        themeIcon.classList.add('bi-sun', 'text-secondary');
                    }
                }
            }
        });
    </script>
</body>
</html>
