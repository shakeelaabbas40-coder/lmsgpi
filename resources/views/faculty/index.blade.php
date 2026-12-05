<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="GPI Gilgit Faculty & Teachers Profiles - Government Polytechnic Institute, Gilgit">

    <title>Faculty & Teacher Profiles - Government Polytechnic Institute, Gilgit | GPI LMS</title>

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
    <!-- GPI LMS Custom Theme Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/gpi.css') }}?v={{ filemtime(public_path('css/gpi.css')) }}">

    <style>
        .faculty-hero-section {
            background: linear-gradient(135deg, #0b1a30 0%, #112d58 50%, #0d6efd 100%);
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }

        .faculty-card {
            border: 1px solid rgba(13, 110, 253, 0.12);
            border-radius: 1.25rem;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            background: #ffffff;
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden;
            min-width: 0;
        }

        .faculty-card * {
            overflow-wrap: anywhere;
        }

        .faculty-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 36px -10px rgba(13, 110, 253, 0.15);
            border-color: rgba(13, 110, 253, 0.35);
        }

        .teacher-avatar-box {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            font-weight: 700;
            flex-shrink: 0;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
            border: 3px solid #ffffff;
            position: relative;
        }

        .avatar-cit {
            background: linear-gradient(135deg, #0d6efd 0%, #0052cc 100%);
            color: #ffffff;
        }

        .avatar-et {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #ffffff;
        }

        .avatar-ct {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
        }

        .avatar-gen {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: #ffffff;
        }

        .badge-subject {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.35rem 0.65rem;
            border-radius: 50rem;
            background: #f0f7ff;
            color: #0b1a30;
            border: 1px solid #dbeafe;
            max-width: 100%;
            white-space: normal;
            text-align: left;
            line-height: 1.3;
        }

        .badge-cert {
            display: inline-block;
            max-width: 100%;
            white-space: normal !important;
            text-align: left;
            line-height: 1.35;
            padding: 0.35rem 0.6rem;
        }

        .filter-btn {
            border: 1.5px solid #cbd5e1;
            background-color: #ffffff;
            color: #334155;
            font-weight: 600;
            padding: 0.4rem 1.15rem;
            transition: all 0.2s ease-in-out;
            cursor: pointer;
        }

        .filter-btn:hover {
            border-color: #94a3b8;
            background-color: #f8fafc;
            color: #0f172a;
        }

        .filter-btn.active {
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12) !important;
        }

        .filter-btn[data-filter="all"].active {
            background-color: #0d6efd !important;
            border-color: #0d6efd !important;
            color: #ffffff !important;
        }
        .filter-btn[data-filter="all"].active i {
            color: #ffffff !important;
        }

        .filter-btn[data-filter="leadership"].active {
            background-color: #0b1a30 !important;
            border-color: #0b1a30 !important;
            color: #ffffff !important;
        }
        .filter-btn[data-filter="leadership"].active i {
            color: #f59e0b !important;
        }

        .filter-btn[data-filter="cit"].active {
            background-color: #0284c7 !important;
            border-color: #0284c7 !important;
            color: #ffffff !important;
        }
        .filter-btn[data-filter="cit"].active i {
            color: #ffffff !important;
        }

        .filter-btn[data-filter="et"].active {
            background-color: #d97706 !important;
            border-color: #d97706 !important;
            color: #ffffff !important;
        }
        .filter-btn[data-filter="et"].active i {
            color: #ffffff !important;
        }

        .filter-btn[data-filter="ct"].active {
            background-color: #059669 !important;
            border-color: #059669 !important;
            color: #ffffff !important;
        }
        .filter-btn[data-filter="ct"].active i {
            color: #ffffff !important;
        }

        .filter-btn[data-filter="gen"].active {
            background-color: #6366f1 !important;
            border-color: #6366f1 !important;
            color: #ffffff !important;
        }
        .filter-btn[data-filter="gen"].active i {
            color: #ffffff !important;
        }
    </style>
</head>
<body class="gpi-body">

    {{-- Top Navbar / Header Section --}}
    @include('sections.navbar')

    <main>
        {{-- ========================================================
             1. Faculty Filter Pills & Search Bar
             ======================================================== --}}
        <section class="py-4 bg-white border-bottom shadow-2xs sticky-top" style="top: 70px; z-index: 10;">
            <div class="container-xl">
                <div class="row align-items-center g-3">
                    <!-- Department Filter Pills -->
                    <div class="col-lg-8">
                        <div class="d-flex flex-wrap gap-2" id="facultyFilters">
                            <button class="btn btn-sm rounded-pill px-3 py-1-5 fw-semibold filter-btn active" data-filter="all">
                                <i class="bi bi-grid-fill me-1 text-primary"></i> All Faculty (21)
                            </button>
                            <button class="btn btn-sm rounded-pill px-3 py-1-5 fw-semibold filter-btn" data-filter="leadership">
                                <i class="bi bi-star-fill me-1 text-warning"></i> Leadership
                            </button>
                            <button class="btn btn-sm rounded-pill px-3 py-1-5 fw-semibold filter-btn" data-filter="cit">
                                <i class="bi bi-laptop me-1 text-info"></i> Computer (CIT)
                            </button>
                            <button class="btn btn-sm rounded-pill px-3 py-1-5 fw-semibold filter-btn" data-filter="et">
                                <i class="bi bi-lightning-charge me-1 text-warning"></i> Electrical (ET)
                            </button>
                            <button class="btn btn-sm rounded-pill px-3 py-1-5 fw-semibold filter-btn" data-filter="ct">
                                <i class="bi bi-buildings me-1 text-success"></i> Civil (CT)
                            </button>
                            <button class="btn btn-sm rounded-pill px-3 py-1-5 fw-semibold filter-btn" data-filter="gen">
                                <i class="bi bi-book-half me-1" style="color: #6366f1;"></i> General Teachers
                            </button>
                        </div>
                    </div>

                    <!-- Search Input -->
                    <div class="col-lg-4">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3 text-muted">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" id="facultySearchInput" class="form-control bg-light border-start-0 rounded-end-pill pe-3" placeholder="Search teacher, subject, or code...">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ========================================================
             3. Teachers Grid (All 21 Faculty & Leadership Profiles)
             ======================================================== --}}
        <section class="py-5 bg-light-subtle">
            <div class="container-xl">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-xs mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-xs mb-4" role="alert">
                        <ul class="mb-0 small">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row g-4" id="facultyGrid">

                    {{-- ----------------------------------------------------
                         EXECUTIVE LEADERSHIP & PRINCIPAL
                         ---------------------------------------------------- --}}
                    <!-- Principal: Engr. Syed Shabi Hassan -->
                    <div class="col-12 faculty-item" data-dept="leadership" data-name="Engr. Syed Shabi Hassan Principal Head of Institute" data-subject="Institutional Leadership Governance Quality DAE Academic Head">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden position-relative" style="background: linear-gradient(135deg, #0b1a30 0%, #172554 100%);">
                            <div class="card-body p-4 p-md-5 text-white position-relative">
                                <div class="row align-items-center g-4">
                                    <div class="col-md-auto text-center text-md-start">
                                        <div class="position-relative d-inline-block">
                                            <div class="rounded-4 p-1 bg-white bg-opacity-20 shadow-lg border border-2 border-warning overflow-hidden" style="width: 140px; height: 140px;">
                                                <img src="{{ asset('images/faculty/principal.jpg') }}?v=2" alt="Engr. Syed Shabi Hassan" class="w-100 h-100 object-fit-cover rounded-3" style="object-position: center top;">
                                            </div>
                                            <span class="badge bg-warning text-dark position-absolute bottom-0 start-50 translate-middle-x rounded-pill px-2.5 py-1 small fw-bold shadow-sm text-nowrap">
                                                <i class="bi bi-star-fill me-1"></i> Principal
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md">
                                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                            <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-1 small fw-semibold">
                                                <i class="bi bi-shield-check text-warning me-1"></i> Head of Institute
                                            </span>
                                            <span class="badge bg-warning-subtle text-warning border border-warning rounded-pill px-3 py-1 small fw-bold">Executive Leadership</span>
                                            <span class="badge bg-white bg-opacity-10 text-white-50 rounded-pill px-2.5 py-1 small">GPI-PRIN-001</span>
                                        </div>
                                        <h3 class="fw-extrabold text-white mb-1">Engr. Syed Shabi Hassan</h3>
                                        <p class="text-white-50 mb-3 fs-6">
                                            Principal &bull; Government Polytechnic Institute, Gilgit (Directorate of Technical Education, GB)
                                        </p>
                                        <div class="row g-2 text-white-50 small mb-3">
                                            <div class="col-sm-6">
                                                <i class="bi bi-geo-alt text-warning me-1"></i> <strong>Office:</strong> Principal Secretariat, Administration Block
                                            </div>
                                            <div class="col-sm-6">
                                                <i class="bi bi-envelope text-warning me-1"></i> <strong>Email:</strong> principal@gpi.edu.pk
                                            </div>
                                            <div class="col-sm-6">
                                                <i class="bi bi-mortarboard text-warning me-1"></i> <strong>Qualification:</strong> Engineering &amp; Institutional Management
                                            </div>
                                            <div class="col-sm-6">
                                                <i class="bi bi-clock-history text-warning me-1"></i> <strong>Office Hours:</strong> Mon – Fri (08:30 AM – 02:30 PM)
                                            </div>
                                        </div>
                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                            <button type="button" 
                                                    class="btn btn-warning rounded-pill px-4 py-2 fw-bold text-dark shadow-sm view-profile-btn"
                                                    data-name="Engr. Syed Shabi Hassan"
                                                    data-dept="Executive Leadership"
                                                    data-role="Principal / Head of Institute"
                                                    data-qual="Engineering &amp; Institutional Management"
                                                    data-emp="GPI-PRIN-001"
                                                    data-email="principal@gpi.edu.pk"
                                                    data-office="Principal Secretariat, Administration Block, GPI Gilgit"
                                                    data-subjects="Institutional Governance, Technical Education Quality, Academic Planning, Industry Linkages"
                                                    data-schedule="Monday to Friday: 08:30 AM – 02:30 PM (Office / Administrative Hours)"
                                                    data-photo="{{ asset('images/faculty/principal.jpg') }}?v=2"
                                                    data-initials="SH"
                                                    data-color="avatar-cit">
                                                <i class="bi bi-person-lines-fill me-1"></i> View Principal Profile
                                            </button>
                                            <a href="{{ route('about') }}" class="btn btn-outline-light rounded-pill px-3 py-2 fw-semibold small">
                                                <i class="bi bi-chat-quote-fill me-1"></i> Read Principal's Message
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ----------------------------------------------------
                         A. COMPUTER (CIT) DEPARTMENT TEACHERS
                         ---------------------------------------------------- --}}

                    <!-- 1. Chand Safi (HOD CIT) -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="cit" data-name="Chand Safi HOD CIT" data-subject="CIT-204 CIT-314 CIT-372 CIT-392 AI Machine Learning Data Science Deep Learning Python SQL Web Development">
                        <div class="faculty-card p-4 shadow-xs border-primary border-opacity-25">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-cit overflow-hidden p-0 border border-2 border-primary shadow-sm bg-white">
                                    <img src="{{ asset('images/faculty/chand_avatar.jpg') }}?v=1" alt="Chand Safi" class="w-100 h-100 object-fit-cover bg-white" style="object-position: center top;">
                                </div>
                                <div>
                                    <div class="d-flex flex-wrap gap-1 mb-1">
                                        <span class="badge bg-warning text-dark rounded-pill px-2.5 py-0.5 small fw-bold"><i class="bi bi-star-fill me-1"></i>HOD CIT</span>
                                    </div>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Chand Safi</h5>
                                    <small class="text-secondary d-block">HOD CIT &bull; AI/ML Engineer</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-primary me-1"></i> <strong>Qualification:</strong> MS Computer Science (KIU)</div>
                                <div class="text-muted mb-1"><i class="bi bi-cpu text-primary me-1"></i> <strong>Specialization:</strong> AI &amp; Data Science</div>
                                <div class="text-muted mb-1"><i class="bi bi-briefcase text-primary me-1"></i> <strong>Experience:</strong> 15 Years Teaching &amp; Training</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-primary me-1"></i> <strong>Employee ID:</strong> GPI-CIT-101</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-primary me-1"></i> <strong>Office:</strong> HOD Office, Software Center &amp; Lab 1</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">CIT-204</span>
                                    <span class="badge-subject">CIT-314</span>
                                    <span class="badge-subject">CIT-372</span>
                                    <span class="badge-subject">CIT-392</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Chand Safi"
                                        data-dept="Computer Information Technology (CIT) • HOD"
                                        data-role="HOD CIT • AI/ML Engineer"
                                        data-qual="MS Computer Science (KIU, 2022–2026) • BS-Hons Telecommunication & Networking (COMSATS, 2005–2009)"
                                        data-emp="GPI-CIT-101"
                                        data-email="chandsafi87@gmail.com | chand.safi@gpi.edu.pk"
                                        data-office="HOD Office, Software Center &amp; Lab 1"
                                        data-subjects="CIT-204 (Computer-2nd), CIT-314 (Computer-3rd), CIT-372 (Computer-3rd), CIT-392 (Computer-3rd)"
                                        data-schedule="CIT 2nd Year: Tue, Thu, Fri, Sat (CIT-204) • CIT 3rd Year: Mon, Wed (CIT-392), Tue, Wed (CIT-372), Thu-Sat (CIT-314)"
                                        data-photo="{{ asset('images/faculty/chand_avatar.jpg') }}?v=1"
                                        data-initials="CS"
                                        data-color="avatar-cit">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Batool Zehra -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="cit" data-name="Batool Zehra" data-subject="CIT-103 CIT-222 CIT-293 CIT-314 CIT-381 Software Engineering Web Development E-Commerce Digital Marketing ICT MS Office Databases QA Testing">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-cit">
                                    BZ
                                </div>
                                <div>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Batool Zehra</h5>
                                    <small class="text-secondary d-block">IT Faculty (CIT) &bull; Web &amp; ICT Instructor</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-primary me-1"></i> <strong>Qualification:</strong> BS Software Engineering (KIU, CGPA 3.68)</div>
                                <div class="text-muted mb-1"><i class="bi bi-cpu text-primary me-1"></i> <strong>Specialization:</strong> Web Dev, E-Commerce &amp; ICT</div>
                                <div class="text-muted mb-1"><i class="bi bi-briefcase text-primary me-1"></i> <strong>Experience:</strong> IT Faculty GPI (Oct 2024–Present) &bull; Web &amp; E-Commerce</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-primary me-1"></i> <strong>Employee ID:</strong> GPI-CIT-104</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-primary me-1"></i> <strong>Office:</strong> Software Center &amp; Room 3</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">CIT-103: Computing &amp; ICT</span>
                                    <span class="badge-subject">CIT-222 / CIT-293</span>
                                    <span class="badge-subject">CIT-314 / CIT-381</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Batool Zehra"
                                        data-dept="Computer Information Technology (CIT)"
                                        data-role="IT Faculty (CIT) • Web Development & ICT Instructor"
                                        data-qual="BS Software Engineering (KIU, 2019–2023, CGPA 3.68) • F.Sc Pre-Engineering (The Learning Academy Danyore, 2016–2018, 76%)"
                                        data-emp="GPI-CIT-104"
                                        data-email="batoolzehra1322@gmail.com"
                                        data-office="Software Center &amp; Room 3"
                                        data-subjects="CIT-103 (Computing &amp; ICT, 1st Year), CIT-222 &amp; CIT-293 (2nd Year), CIT-314 &amp; CIT-381 (3rd Year), Software Applications, Coding &amp; Databases"
                                        data-schedule="Computer-1st, 2nd &amp; 3rd Year (Mon-Sat)"
                                        data-initials="BZ"
                                        data-color="avatar-cit">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Syeda Tasnia Zahra -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="cit" data-name="Syeda Tasnia Zahra" data-subject="CIT-114 CIT-322 Comp-122 CIT-212 Computer Programming Applications BS Information Technology">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-cit overflow-hidden p-0 border border-2 border-primary shadow-sm">
                                    <img src="{{ asset('images/faculty/tasnia_avatar.jpg') }}?v=1" alt="Syeda Tasnia Zahra" class="w-100 h-100 object-fit-cover" style="object-position: center top;">
                                </div>
                                <div>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Syeda Tasnia Zahra</h5>
                                    <small class="text-secondary d-block">Instructor in Computing</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-primary me-1"></i> <strong>Qualification:</strong> BS Information Technology</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-primary me-1"></i> <strong>Employee ID:</strong> GPI-CIT-103</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-primary me-1"></i> <strong>Office:</strong> Junior Lab 1</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">CIT-114: Computing</span>
                                    <span class="badge-subject">CIT-322</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Syeda Tasnia Zahra"
                                        data-dept="Computer Information Technology (CIT)"
                                        data-role="Instructor in Computing &amp; Programming"
                                        data-qual="BS Information Technology"
                                        data-emp="GPI-CIT-103"
                                        data-email="tasnia@gpi.edu.pk"
                                        data-office="Lab 1, Ground Floor"
                                        data-subjects="CIT-114 (Computer Programming - 1st Year), CIT-322 (3rd Year)"
                                        data-schedule="Computer-1st &amp; Computer-3rd: Mon-Sat"
                                        data-photo="{{ asset('images/faculty/tasnia.jpg') }}?v=1"
                                        data-initials="TA"
                                        data-color="avatar-cit">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Inzamam -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="cit" data-name="Inzamam Inzimam" data-subject="CIT-141 CIT-203 CIT-283 CIT-313 Computer Applications Data Structures Network Web Development">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-cit overflow-hidden p-0 border border-2 border-primary shadow-sm">
                                    <img src="{{ asset('images/faculty/inzamam_avatar.jpg') }}?v=1" alt="Inzamam" class="w-100 h-100 object-fit-cover" style="object-position: center top;">
                                </div>
                                <div>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Inzamam</h5>
                                    <small class="text-secondary d-block">Instructor in CIT</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-primary me-1"></i> <strong>Qualification:</strong> BS Information Technology</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-primary me-1"></i> <strong>Employee ID:</strong> GPI-CIT-107</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-primary me-1"></i> <strong>Office:</strong> CIT Computer Lab &amp; Faculty Room</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">CIT-141: Computer Apps</span>
                                    <span class="badge-subject">CIT-203: Data Structures</span>
                                    <span class="badge-subject">CIT-283: Network &amp; DB</span>
                                    <span class="badge-subject">CIT-313: Web Dev</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Inzamam"
                                        data-dept="Computer Information Technology (CIT)"
                                        data-role="Instructor in CIT"
                                        data-qual="BS Information Technology"
                                        data-emp="GPI-CIT-107"
                                        data-email="inzamam@gpi.edu.pk"
                                        data-office="CIT Computer Lab &amp; Faculty Room, Academic Block"
                                        data-subjects="CIT-141 (Computer Applications), CIT-203 (Data Structures), CIT-283 (Network &amp; DB Apps), CIT-313 (Web Development)"
                                        data-schedule="CIT-1st Year: CIT-141 &bull; CIT-2nd Year: CIT-203 &amp; CIT-283 &bull; CIT-3rd Year: CIT-313"
                                        data-photo="{{ asset('images/faculty/inzamam.jpg') }}?v=1"
                                        data-initials="IN"
                                        data-color="avatar-cit">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- ----------------------------------------------------
                         B. ELECTRICAL TECHNOLOGY (ET) DEPARTMENT TEACHERS
                         ---------------------------------------------------- --}}

                    <!-- 5. Hassaan Ahmed -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="et" data-name="Hassaan Ahmed" data-subject="ET-115 Principles of Electrical Engineering DLD Electrical DLD CIT IoT Internet of Things">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-et overflow-hidden p-0 border border-2 border-warning shadow-sm bg-white">
                                    <img src="{{ asset('images/faculty/hassaan_avatar.jpg') }}?v=1" alt="Hassaan Ahmed" class="w-100 h-100 object-fit-cover bg-white" style="object-position: center top;">
                                </div>
                                <div>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Hassaan Ahmed</h5>
                                    <small class="text-secondary d-block">Instructor in Electrical Technology</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-cpu text-warning me-1"></i> <strong>Department:</strong> Electrical Technology</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-warning me-1"></i> <strong>Employee ID:</strong> GPI-ET-2</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-warning me-1"></i> <strong>Office:</strong> Electrical Block &amp; DLD / IoT Lab</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">Principles of Electrical Engg.</span>
                                    <span class="badge-subject">DLD (Electrical)</span>
                                    <span class="badge-subject">DLD (CIT)</span>
                                    <span class="badge-subject">IoT</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Hassaan Ahmed"
                                        data-dept="Electrical Technology (ET)"
                                        data-role="Instructor in Electrical Technology"
                                        data-qual="Electrical Technology"
                                        data-emp="GPI-ET-2"
                                        data-email="hassaan.et@gpi.edu.pk"
                                        data-office="Electrical Block &amp; DLD / IoT Lab"
                                        data-subjects="Principles of Electrical Engineering, DLD (Electrical), DLD (CIT), IoT (Internet of Things)"
                                        data-schedule="Electrical &amp; CIT Classes (Mon–Sat)"
                                        data-photo="{{ asset('images/faculty/hassaan.jpg') }}?v=1"
                                        data-initials="HA"
                                        data-color="avatar-et">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 6. Adnan -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="et" data-name="Adnan" data-subject="ET-121 Power Lab Comp-122 Electrical">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-et">
                                    AD
                                </div>
                                <div>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Adnan</h5>
                                    <small class="text-secondary d-block">Instructor (Electrical Power &amp; Lab)</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-warning me-1"></i> <strong>Qualification:</strong> B.Tech Electrical Engineering</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-warning me-1"></i> <strong>Employee ID:</strong> GPI-ET-202</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-warning me-1"></i> <strong>Office:</strong> Electrical Workshop Hall 2</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">ET-115: Electrical Lab</span>
                                    <span class="badge-subject">ET-213: AC Machines</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Adnan"
                                        data-dept="Electrical Technology (ET)"
                                        data-role="Instructor (Electrical Power &amp; Lab)"
                                        data-qual="B.Tech Electrical Engineering"
                                        data-emp="GPI-ET-202"
                                        data-email="adnan@gpi.edu.pk"
                                        data-office="Electrical Workshop Hall 2"
                                        data-subjects="ET-115 (Principles of Electrical Lab), ET-213 (AC Machines Lab)"
                                        data-schedule="Electrical 1st &amp; 2nd Year Lab Sessions"
                                        data-initials="AD"
                                        data-color="avatar-et">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 7. Abdul Hadi -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="et" data-name="Abdul Hadi" data-subject="ET-303 ET-373 ET-283 CIT-343 Telecommunication Industrial Electronics Basic Electronics Microprocessor">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-et overflow-hidden p-0 border border-2 border-warning shadow-sm bg-white">
                                    <img src="{{ asset('images/faculty/hadi_avatar.jpg') }}?v=1" alt="Abdul Hadi" class="w-100 h-100 object-fit-cover bg-white" style="object-position: center top;">
                                </div>
                                <div>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Abdul Hadi</h5>
                                    <small class="text-secondary d-block">Instructor (Electrical Engineering Technology)</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-warning me-1"></i> <strong>Qualification:</strong> B.Tech Electrical / Electronics</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-warning me-1"></i> <strong>Employee ID:</strong> GPI-ET-203</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-warning me-1"></i> <strong>Office:</strong> Electrical Engineering Technology Lab</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">ET-303: Telecommunication</span>
                                    <span class="badge-subject">ET-373: Industrial Electronics</span>
                                    <span class="badge-subject">ET-283: Basic Electronics</span>
                                    <span class="badge-subject">CIT-343: Microprocessor</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Abdul Hadi"
                                        data-dept="Electrical Engineering Technology (ET)"
                                        data-role="Instructor in Electrical Engineering Technology"
                                        data-qual="B.Tech Electrical / Electronics"
                                        data-emp="GPI-ET-203"
                                        data-email="hadi@gpi.edu.pk"
                                        data-office="Electrical Engineering Technology Lab"
                                        data-subjects="ET-303 (Telecommunication), ET-373 (Industrial Electronics), ET-283 (Basic Electronics), CIT-343 (Microprocessor)"
                                        data-schedule="Electrical &amp; CIT Classes (Mon-Sat)"
                                        data-photo="{{ asset('images/faculty/hadi.jpg') }}?v=1"
                                        data-initials="AH"
                                        data-color="avatar-et">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 8. Iqbal Haider -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="et" data-name="Iqbal Haider" data-subject="CIT-124 ET-273 ET-345 Basic Electronics Measurements Instrumentation Transmission Distribution Protection">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-et overflow-hidden p-0 border border-2 border-warning shadow-sm bg-white">
                                    <img src="{{ asset('images/faculty/iqbal_avatar.jpg') }}?v=2" alt="Iqbal Haider" class="w-100 h-100 object-fit-cover bg-white" style="object-position: center top;">
                                </div>
                                <div>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Iqbal Haider</h5>
                                    <small class="text-secondary d-block">Instructor (Electrical Engineering Technology)</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-warning me-1"></i> <strong>Qualification:</strong> B.Sc Electrical Engineering</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-warning me-1"></i> <strong>Employee ID:</strong> GPI-CT-109</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-warning me-1"></i> <strong>Office:</strong> Electrical Engineering Technology Lab</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">CIT-124: Basic Electronics</span>
                                    <span class="badge-subject">ET-273: Measurements &amp; Instrumentation</span>
                                    <span class="badge-subject">ET-345: Transmission, Distribution &amp; Protection</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Iqbal Haider"
                                        data-dept="Electrical Engineering Technology (ET)"
                                        data-role="Instructor in Electrical Engineering Technology"
                                        data-qual="B.Sc Electrical Engineering"
                                        data-emp="GPI-CT-109"
                                        data-email="iqbal@gpi.edu.pk"
                                        data-office="Electrical Engineering Technology Lab"
                                        data-subjects="CIT-124 (Basic Electronics), ET-273 (Measurements &amp; Instrumentation), ET-345 (Transmission, Distribution &amp; Protection)"
                                        data-schedule="CIT 1st Year &amp; Electrical 2nd &amp; 3rd Year (Mon-Sat)"
                                        data-photo="{{ asset('images/faculty/iqbal.jpg') }}?v=2"
                                        data-initials="IH"
                                        data-color="avatar-et">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 9. Saqlain -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="et" data-name="Saqlain" data-subject="ET-115 Phy-122 Electrical Physics Lab">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-et">
                                    SA
                                </div>
                                <div>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Saqlain</h5>
                                    <small class="text-secondary d-block">Instructor (Electrical &amp; Physics Lab)</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-warning me-1"></i> <strong>Qualification:</strong> M.Sc Applied Physics</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-warning me-1"></i> <strong>Employee ID:</strong> GPI-ET-205</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-warning me-1"></i> <strong>Office:</strong> Electrical &amp; Physics Lab</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">Phy-122: Applied Physics</span>
                                    <span class="badge-subject">ET-115 Lab</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Saqlain"
                                        data-dept="Electrical Technology (ET)"
                                        data-role="Instructor (Electrical &amp; Physics Lab)"
                                        data-qual="M.Sc Applied Physics"
                                        data-emp="GPI-ET-205"
                                        data-email="saqlain@gpi.edu.pk"
                                        data-office="Electrical &amp; Physics Lab"
                                        data-subjects="Phy-122 (Applied Physics for Electrical), ET-115 Lab"
                                        data-schedule="Electrical 1st Year: Mon-Sat (Per 3)"
                                        data-initials="SA"
                                        data-color="avatar-et">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>


                    {{-- ----------------------------------------------------
                         C. CIVIL TECHNOLOGY (CT) DEPARTMENT TEACHERS
                         ---------------------------------------------------- --}}

                    <!-- 10. Jamil Hussain (HOD Civil) -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="ct" data-name="Jamil Hussain HOD Civil" data-subject="CT-103 CT-131 CT-273 CT-203 CT-292 Civil Engineering Drawing Wood work shop Advance Construction Technique Public Health Engineering AutoCAD">
                        <div class="faculty-card p-4 shadow-xs border-success border-opacity-25">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-ct overflow-hidden p-0 border border-2 border-success shadow-sm bg-white">
                                    <img src="{{ asset('images/faculty/jamil_avatar.jpg') }}?v=2" alt="Jamil Hussain" class="w-100 h-100 object-fit-cover bg-white" style="object-position: center top;">
                                </div>
                                <div>
                                    <div class="d-flex flex-wrap gap-1 mb-1">
                                        <span class="badge bg-warning text-dark rounded-pill px-2.5 py-0.5 small fw-bold"><i class="bi bi-star-fill me-1"></i>HOD Civil</span>
                                    </div>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Jamil Hussain</h5>
                                    <small class="text-secondary d-block">HOD Civil &bull; Senior Instructor in Civil Engineering Technology</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-success me-1"></i> <strong>Qualification:</strong> B.Tech Civil Engineering Technology</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-success me-1"></i> <strong>Employee ID:</strong> GPI-CT-106</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-success me-1"></i> <strong>Office:</strong> HOD Civil Office &amp; Engineering Lab</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">CT-103: Eng. Drawing 1</span>
                                    <span class="badge-subject">CT-131: Wood Workshop</span>
                                    <span class="badge-subject">CT-273: Adv. Construction</span>
                                    <span class="badge-subject">CT-203: Public Health</span>
                                    <span class="badge-subject">CT-292: AutoCAD</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Jamil Hussain"
                                        data-dept="Civil Engineering Technology (CT) • HOD"
                                        data-role="HOD Civil • Senior Instructor in Civil Engineering Technology"
                                        data-qual="B.Tech Civil Engineering Technology"
                                        data-emp="GPI-CT-106"
                                        data-email="jamil.ct@gpi.edu.pk"
                                        data-office="HOD Civil Office &amp; Engineering Lab"
                                        data-subjects="CT-103 (Civil Engineering Drawing 1), CT-131 (Wood Work Shop), CT-273 (Advance Construction Technique), CT-203 (Public Health Engineering), CT-292 (Engineering Drawing and AutoCAD)"
                                        data-schedule="Civil-1st &amp; 2nd Year: Drawing Hall, Wood Work Shop &amp; Construction Lab"
                                        data-initials="JH"
                                        data-photo="{{ asset('images/faculty/jamil.jpg') }}?v=2"
                                        data-color="avatar-ct">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 11. Tahir Abbas -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="ct" data-name="Tahir Abbas" data-subject="CT-263 CT-313 CT-374 Engineer mechanic Advance Quantity Surveyor Concrete technology and RCC Design">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-ct overflow-hidden p-0 border border-2 border-success shadow-sm">
                                    <img src="{{ asset('images/faculty/tahir_avatar.jpg') }}?v=1" alt="Tahir Abbas" class="w-100 h-100 object-fit-cover" style="object-position: center top;">
                                </div>
                                <div>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Tahir Abbas</h5>
                                    <small class="text-secondary d-block">Instructor Civil Engineering Technology</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-success me-1"></i> <strong>Qualification:</strong> B.Tech Civil Engineering Technology</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-success me-1"></i> <strong>Employee ID:</strong> GPI-CT-303</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-success me-1"></i> <strong>Office:</strong> Civil Engineering Technology Lab</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">CT-263: Engineering Mechanics</span>
                                    <span class="badge-subject">CT-313: Adv Quantity Surveyor</span>
                                    <span class="badge-subject">CT-374: Concrete Tech &amp; RCC</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Tahir Abbas"
                                        data-dept="Civil Technology (CT)"
                                        data-role="Instructor Civil Engineering Technology"
                                        data-qual="B.Tech Civil Engineering Technology"
                                        data-emp="GPI-CT-303"
                                        data-email="tahir@gpi.edu.pk"
                                        data-office="Civil Engineering Technology Lab"
                                        data-subjects="CT-263 (Engineering Mechanics), CT-313 (Advance Quantity Surveyor), CT-374 (Concrete Technology &amp; RCC Design)"
                                        data-schedule="Monday to Saturday &bull; Session 2024–2026 (Civil Engineering Lab &amp; Lectures)"
                                        data-photo="{{ asset('images/faculty/tahir.jpg') }}?v=1"
                                        data-initials="TA"
                                        data-color="avatar-ct">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 12. Mujahid Ali -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="ct" data-name="Mujahid Ali" data-subject="CT-124 CT-204 CT-333 Civil engineering surveying Advance surveying Transportation">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-ct overflow-hidden p-0 border border-2 border-success shadow-sm">
                                    <img src="{{ asset('images/faculty/mujahid_avatar.jpg') }}?v=2" alt="Mujahid Ali" class="w-100 h-100 object-fit-cover" style="object-position: center top;">
                                </div>
                                <div>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Mujahid Ali</h5>
                                    <small class="text-secondary d-block">Instructor in Civil Engineering Technology</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-success me-1"></i> <strong>Qualification:</strong> B.Tech Civil Engineering Technology</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-success me-1"></i> <strong>Employee ID:</strong> GPI-CT-105</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-success me-1"></i> <strong>Office:</strong> Civil Engineering Technology Lab</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">CT-124: Surveying</span>
                                    <span class="badge-subject">CT-204: Adv. Surveying</span>
                                    <span class="badge-subject">CT-333: Transportation</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Mujahid Ali"
                                        data-dept="Civil Engineering Technology (CT)"
                                        data-role="Instructor in Civil Engineering Technology"
                                        data-qual="B.Tech Civil Engineering Technology"
                                        data-emp="GPI-CT-105"
                                        data-email="mujahid.ct@gpi.edu.pk"
                                        data-office="Civil Engineering Technology Lab"
                                        data-subjects="CT-124 (Civil Engineering Surveying - 1st Year), CT-204 (Advance Civil Engineering Surveying - 2nd Year), CT-333 (Transportation Engineering - 3rd Year)"
                                        data-schedule="Civil-1st: Mon-Sat (Surveying Practical) &bull; Civil-2nd: Mon-Sat (Period 2, 5) &bull; Civil-3rd: Mon-Sat (Period 3)"
                                        data-initials="MA"
                                        data-photo="{{ asset('images/faculty/mujahid.jpg') }}?v=2"
                                        data-color="avatar-ct">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 13. Manzar Hussain Changezi -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="ct" data-name="Manzar Hussain Changezi" data-subject="CT-324 CT-393 CT-212 Hydraulics Irrigation Soil Mechanics Foundation Engineering Health Safety Environment">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-ct overflow-hidden p-0 border border-2 border-success shadow-sm">
                                    <img src="{{ asset('images/faculty/manzar_avatar.jpg') }}?v=2" alt="Manzar Hussain Changezi" class="w-100 h-100 object-fit-cover" style="object-position: center top;">
                                </div>
                                <div>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Manzar Hussain Changezi</h5>
                                    <small class="text-secondary d-block">Instructor in Civil Engineering Technology</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-success me-1"></i> <strong>Qualification:</strong> B.Tech Civil Engineering Technology</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-success me-1"></i> <strong>Employee ID:</strong> GPI-CT-107</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-success me-1"></i> <strong>Office:</strong> Civil Engineering Technology Lab</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">CT-324: Hydraulics</span>
                                    <span class="badge-subject">CT-393: Soil Mechanics</span>
                                    <span class="badge-subject">CT-212: Health &amp; Safety</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Manzar Hussain Changezi"
                                        data-dept="Civil Engineering Technology (CT)"
                                        data-role="Instructor in Civil Engineering Technology"
                                        data-qual="B.Tech Civil Engineering Technology"
                                        data-emp="GPI-CT-107"
                                        data-email="manzar.ct@gpi.edu.pk"
                                        data-office="Civil Engineering Technology Lab"
                                        data-subjects="CT-324 (Hydraulics and Irrigation), CT-393 (Soil Mechanics and Foundation Engineering), CT-212 (Health Safety Environment)"
                                        data-schedule="Civil-2nd: Mon-Sat (Health Safety) &bull; Civil-3rd: Mon-Sat (Hydraulics &amp; Soil Mechanics)"
                                        data-initials="MC"
                                        data-photo="{{ asset('images/faculty/manzar.jpg') }}?v=2"
                                        data-color="avatar-ct">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 14. Khawaja Muhammad Aman -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="ct" data-name="Khawaja Muhammad Aman" data-subject="Civil-153 Civil-283 Civil-304 Civil Engineering Materials Building Construction Quantity Survey Construction Project Planning Management">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-ct overflow-hidden p-0 border border-2 border-success shadow-sm">
                                    <img src="{{ asset('images/faculty/khawaja_avatar.jpg') }}?v=3" alt="Khawaja Muhammad Aman" class="w-100 h-100 object-fit-cover" style="object-position: center top;">
                                </div>
                                <div>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Khawaja Muhammad Aman</h5>
                                    <small class="text-secondary d-block">Instructor in Civil Technology</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-success me-1"></i> <strong>Qualification:</strong> B.Sc Civil Engineering Technology</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-success me-1"></i> <strong>Employee ID:</strong> GPI-CT-108</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-success me-1"></i> <strong>Office:</strong> Civil Engineering Technology Lab</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">Civil-153: Materials &amp; Construction</span>
                                    <span class="badge-subject">Civil-283: Quantity Survey</span>
                                    <span class="badge-subject">Civil-304: Planning &amp; Mgmt</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Khawaja Muhammad Aman"
                                        data-dept="Civil Engineering Technology (CT)"
                                        data-role="Instructor in Civil Engineering Materials &amp; Planning"
                                        data-qual="B.Sc Civil Engineering Technology"
                                        data-emp="GPI-CT-108"
                                        data-email="khawaja.ct@gpi.edu.pk"
                                        data-office="Civil Engineering Technology Lab"
                                        data-subjects="Civil-153 (Civil Engineering Materials and Building Construction), Civil-283 (Quantity Survey), Civil-304 (Construction Project Planning and Management)"
                                        data-schedule="Civil-1st: Materials &bull; Civil-2nd: Quantity Survey &bull; Civil-3rd: Project Planning"
                                        data-initials="KA"
                                        data-photo="{{ asset('images/faculty/khawaja.jpg') }}?v=3"
                                        data-color="avatar-ct">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 15. Khurram Abbas -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="ct" data-name="Khurram Abbas" data-subject="English R-26 Gen 221 ENG-112 Gen-111 Mgt-211 Gen-311 Civil Engineering Technology">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-ct overflow-hidden p-0 border border-2 border-success shadow-sm bg-white">
                                    <img src="{{ asset('images/faculty/khurram_avatar.jpg') }}?v=1" alt="Khurram Abbas" class="w-100 h-100 object-fit-cover bg-white" style="object-position: center top;">
                                </div>
                                <div>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Khurram Abbas</h5>
                                    <small class="text-secondary d-block">Instructor (English)</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-success me-1"></i> <strong>Qualification:</strong> MA / BS English</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-success me-1"></i> <strong>Employee ID:</strong> GPI-GEN-403</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-success me-1"></i> <strong>Office:</strong> Civil Engineering Technology Block</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">English (R-26)</span>
                                    <span class="badge-subject">Gen (221)</span>
                                    <span class="badge-subject">ENG-112 / MGT-211</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Khurram Abbas"
                                        data-dept="Civil Engineering Technology (CT)"
                                        data-role="Instructor (English)"
                                        data-qual="MA / BS English"
                                        data-emp="GPI-GEN-403"
                                        data-email="khurram@gpi.edu.pk"
                                        data-office="Civil Engineering Technology Block"
                                        data-subjects="English (R-26), Gen (221), ENG-112 (Technical English), MGT-211"
                                        data-schedule="Civil 1st &amp; 2nd Year, CIT &amp; Electrical Classes (Mon-Sat)"
                                        data-photo="{{ asset('images/faculty/khurram.jpg') }}?v=1"
                                        data-initials="KA"
                                        data-color="avatar-ct">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>


                    {{-- ----------------------------------------------------
                         D. GENERAL TEACHERS & APPLIED SCIENCES (6)
                         ---------------------------------------------------- --}}

                    <!-- 16. Qurban -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="gen" data-name="Qurban" data-subject="General Sciences Applied Physics Mathematics Engineering Studies">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-gen">
                                    QU
                                </div>
                                <div>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Qurban</h5>
                                    <small class="text-secondary d-block">Senior Instructor (General Sciences)</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-indigo me-1"></i> <strong>Qualification:</strong> M.Sc Applied Sciences</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-indigo me-1"></i> <strong>Employee ID:</strong> GPI-GEN-401</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-indigo me-1"></i> <strong>Office:</strong> General Faculty Room 1</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">Applied Sciences</span>
                                    <span class="badge-subject">General Studies</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Qurban"
                                        data-dept="General Faculty (Applied Sciences &amp; General Studies)"
                                        data-role="Senior Instructor (General Sciences)"
                                        data-qual="M.Sc Applied Sciences"
                                        data-emp="GPI-GEN-401"
                                        data-email="qurban@gpi.edu.pk"
                                        data-office="General Faculty Room 1"
                                        data-subjects="Applied Sciences &amp; General Studies across 1st-3rd Year DAE Technologies"
                                        data-schedule="Mon-Sat: General Sciences &amp; Allied Theory Lectures"
                                        data-initials="QU"
                                        data-color="avatar-gen">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 17. Zamir Hussain -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="gen" data-name="Zamir Hussain Zameer" data-subject="MATH-233 CH-132 CH-112 Applied Mathematics Applied Chemistry Azure AI NAVTTC">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-gen overflow-hidden p-0 border border-2 border-primary shadow-sm bg-white">
                                    <img src="{{ asset('images/faculty/zamir_avatar.jpg') }}?v=1" alt="Zamir Hussain" class="w-100 h-100 object-fit-cover bg-white" style="object-position: center top;">
                                </div>
                                <div>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Zamir Hussain</h5>
                                    <small class="text-secondary d-block">Instructor (Applied Mathematics &amp; Applied Chemistry)</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-indigo me-1"></i> <strong>Qualification:</strong> BS Mathematics + B.Ed</div>
                                <div class="text-muted mb-1"><i class="bi bi-cpu text-indigo me-1"></i> <strong>Specialization:</strong> Mathematics</div>
                                <div class="text-muted mb-1"><i class="bi bi-briefcase text-indigo me-1"></i> <strong>Experience:</strong> Jinnah Academy (2022–2024) &amp; GPI Gilgit</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-indigo me-1"></i> <strong>Employee ID:</strong> GPI-GEN-402</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-indigo me-1"></i> <strong>Office:</strong> Science &amp; Mathematics Block</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">MATH-233: Applied Math</span>
                                    <span class="badge-subject">CH-132: Applied Chemistry</span>
                                    <span class="badge-subject">CH-112: Applied Chemistry</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Zamir Hussain"
                                        data-dept="General Faculty (Applied Mathematics &amp; Chemistry)"
                                        data-role="Instructor (Applied Mathematics &amp; Applied Chemistry)"
                                        data-qual="BS Mathematics + B.Ed"
                                        data-emp="GPI-GEN-402"
                                        data-email="zamir@gpi.edu.pk"
                                        data-office="Science &amp; Mathematics Block"
                                        data-subjects="MATH-233 (Applied Mathematics), CH-132 (Applied Chemistry), CH-112 (Applied Chemistry)"
                                        data-schedule="1st Year CIT, ET &amp; CT (CH-132 / CH-112) &bull; 2nd Year (MATH-233)"
                                        data-photo="{{ asset('images/faculty/zamir_avatar.jpg') }}?v=1"
                                        data-initials="ZH"
                                        data-color="avatar-gen">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>


                    <!-- 19. Arifa Zahra -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="gen" data-name="Arifa Zahra" data-subject="Math-123 CIT-244 CIT-334 Graphic Design Networks Office Automation">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-gen">
                                    AZ
                                </div>
                                <div>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Arifa Zahra</h5>
                                    <small class="text-secondary d-block">Instructor (General Computing &amp; Math)</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-indigo me-1"></i> <strong>Qualification:</strong> MS Information Security</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-indigo me-1"></i> <strong>Employee ID:</strong> GPI-GEN-404</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-indigo me-1"></i> <strong>Office:</strong> General Block Room 2</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">Math-123: Applied Math</span>
                                    <span class="badge-subject">CIT-244: Graphic Design</span>
                                    <span class="badge-subject">CIT-334: Networks</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Arifa Zahra"
                                        data-dept="General Faculty (Applied Mathematics &amp; Computing)"
                                        data-role="Instructor (General Computing &amp; Mathematics)"
                                        data-qual="MS Information Security"
                                        data-emp="GPI-GEN-404"
                                        data-email="arifa@gpi.edu.pk"
                                        data-office="General Block Room 2"
                                        data-subjects="Math-123 (Applied Mathematics), CIT-244 (Graphic Design &amp; Office Automation), CIT-334 (Data Comm &amp; Networks)"
                                        data-schedule="General &amp; Applied Sessions across 1st-3rd Year DAE"
                                        data-initials="AZ"
                                        data-color="avatar-gen">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 20. Khanum -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="gen" data-name="Khanum" data-subject="PHY-132 PHY-222 PHY-122 CIT-101 GEN-201 Applied Physics General Faculty">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-gen overflow-hidden p-0 border border-2 border-primary shadow-sm bg-white">
                                    <img src="{{ asset('images/faculty/khanum_avatar.jpg') }}?v=1" alt="Khanum" class="w-100 h-100 object-fit-cover bg-white" style="object-position: center bottom;">
                                </div>
                                <div>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Khanum</h5>
                                    <small class="text-secondary d-block">Physics Instructor (General Faculty)</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-indigo me-1"></i> <strong>Qualification:</strong> M.Sc Physics</div>
                                <div class="text-muted mb-1"><i class="bi bi-cpu text-indigo me-1"></i> <strong>Specialization:</strong> Applied Physics</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-indigo me-1"></i> <strong>Employee ID:</strong> GPI-GEN-405</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-indigo me-1"></i> <strong>Office:</strong> Physics Lab &amp; General Faculty Block</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">PHY-132: Applied Physics</span>
                                    <span class="badge-subject">PHY-222: Applied Physics</span>
                                    <span class="badge-subject">PHY-122: Applied Physics</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Khanum"
                                        data-dept="General Faculty (Applied Physics)"
                                        data-role="Physics Instructor (General Faculty)"
                                        data-qual="M.Sc Physics"
                                        data-emp="GPI-GEN-405"
                                        data-email="khanum@gpi.edu.pk"
                                        data-office="Physics Lab &amp; General Faculty Block"
                                        data-subjects="PHY-132 (Applied Physics – CIT 1st), PHY-222 (Applied Physics – ET 2nd), PHY-122 (Applied Physics – CT 1st)"
                                        data-schedule="Computer-1st (PHY-132) &bull; Electrical-2nd (PHY-222) &bull; Civil-1st (PHY-122)"
                                        data-photo="{{ asset('images/faculty/khanum_avatar.jpg') }}?v=1"
                                        data-initials="KH"
                                        data-color="avatar-gen">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 21. Sulain -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="gen" data-name="Sulain" data-subject="General Education Islamiat Pakistan Studies Humanities">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-gen">
                                    SU
                                </div>
                                <div>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Sulain</h5>
                                    <small class="text-secondary d-block">Instructor (General Education &amp; Humanities)</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-indigo me-1"></i> <strong>Qualification:</strong> MA / M.Sc General Studies</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-indigo me-1"></i> <strong>Employee ID:</strong> GPI-GEN-406</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-indigo me-1"></i> <strong>Office:</strong> General Studies Block</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">Islamiat &amp; Pak Studies</span>
                                    <span class="badge-subject">General Education</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Sulain"
                                        data-dept="General Faculty (General Education &amp; Humanities)"
                                        data-role="Instructor (General Education &amp; Humanities)"
                                        data-qual="MA / M.Sc General Studies"
                                        data-emp="GPI-GEN-406"
                                        data-email="sulain@gpi.edu.pk"
                                        data-office="General Studies Block"
                                        data-subjects="Islamiat, Pakistan Studies &amp; General Education"
                                        data-schedule="Mon-Sat: General Education Lectures across 1st-3rd Year DAE"
                                        data-initials="SU"
                                        data-color="avatar-gen">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 22. Sir Riaz -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="gen" data-name="Riaz Sir Riaz" data-subject="CIT-235 Hardware TTQ-111 GEN-111 GEN-301 Computer Hardware Architecture">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-gen">
                                    RZ
                                </div>
                                <div>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Riaz</h5>
                                    <small class="text-secondary d-block">Instructor (Hardware &amp; General Computing)</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-indigo me-1"></i> <strong>Qualification:</strong> BS Computer Science / Hardware</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-indigo me-1"></i> <strong>Employee ID:</strong> GPI-GEN-408</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-indigo me-1"></i> <strong>Office:</strong> Hardware &amp; Repair Lab, Ground Floor</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">CIT-235: Hardware</span>
                                    <span class="badge-subject">TTQ-111</span>
                                    <span class="badge-subject">GEN-111 / GEN-301</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Riaz"
                                        data-dept="General Faculty (Hardware &amp; General Computing)"
                                        data-role="Instructor in Computer Hardware Architecture &amp; General Computing"
                                        data-qual="BS Computer Science / Hardware"
                                        data-emp="GPI-GEN-408"
                                        data-email="riaz@gpi.edu.pk"
                                        data-office="Hardware &amp; Repair Lab, Ground Floor"
                                        data-subjects="CIT-235 (Hardware), TTQ-111, GEN-111, GEN-301"
                                        data-schedule="CIT 1st, CIT 2nd &amp; Civil 3rd Year (Mon-Sat)"
                                        data-initials="RZ"
                                        data-color="avatar-gen">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>

    {{-- ========================================================
         4. Interactive Detailed Teacher Profile Modal
         ======================================================== --}}
    <div class="modal fade" id="teacherProfileModal" tabindex="-1" aria-labelledby="teacherProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <!-- Modal Header -->
                <div class="modal-header border-0 bg-navy text-white p-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="teacher-avatar-box border-2 border-white" id="modalTeacherAvatar" style="width: 72px; height: 72px; font-size: 1.6rem;">
                            CS
                        </div>
                        <div>
                            <span class="badge bg-primary text-white rounded-pill px-2.5 py-0.5 small fw-semibold" id="modalTeacherBadge">CIT Department</span>
                            <h4 class="fw-bold mb-0 text-white mt-1" id="modalTeacherName">Teacher Name</h4>
                            <small class="text-white-50" id="modalTeacherRole">Designation</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body p-4 bg-light-subtle">
                    <!-- Photo Upload Placeholder Notice -->
                    <div class="alert alert-primary-subtle border-primary-subtle d-flex align-items-center gap-2 p-3 rounded-3 mb-4" id="modalPhotoNotice">
                        <i class="bi bi-camera-fill text-primary fs-5"></i>
                        <small class="text-secondary mb-0">
                            <strong>Official Profile Slot:</strong> This teacher profile is synchronized with GPI Gilgit academic timetable. Official photo will be updated here.
                        </small>
                    </div>

                    <!-- Profile Key Details Grid -->
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="p-3 bg-white rounded-3 border h-100">
                                <small class="text-muted d-block mb-1"><i class="bi bi-mortarboard text-primary me-1"></i> Academic Qualification</small>
                                <strong class="text-navy small" id="modalTeacherQual">-</strong>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-white rounded-3 border h-100">
                                <small class="text-muted d-block mb-1"><i class="bi bi-person-badge text-primary me-1"></i> Employee ID</small>
                                <strong class="text-navy" id="modalTeacherEmp">-</strong>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-white rounded-3 border h-100">
                                <small class="text-muted d-block mb-1"><i class="bi bi-envelope text-primary me-1"></i> Official Email</small>
                                <strong class="text-navy small" id="modalTeacherEmail">-</strong>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-white rounded-3 border h-100">
                                <small class="text-muted d-block mb-1"><i class="bi bi-geo-alt text-primary me-1"></i> Office / Faculty Room</small>
                                <strong class="text-navy small" id="modalTeacherOffice">-</strong>
                            </div>
                        </div>
                        <div class="col-sm-6 d-none" id="modalSpecWrap">
                            <div class="p-3 bg-white rounded-3 border h-100">
                                <small class="text-muted d-block mb-1"><i class="bi bi-cpu text-primary me-1"></i> Specialization</small>
                                <strong class="text-navy small" id="modalTeacherSpec">-</strong>
                            </div>
                        </div>
                        <div class="col-sm-6 d-none" id="modalExpWrap">
                            <div class="p-3 bg-white rounded-3 border h-100">
                                <small class="text-muted d-block mb-1"><i class="bi bi-briefcase text-primary me-1"></i> Teaching &amp; Training Experience</small>
                                <strong class="text-navy small" id="modalTeacherExp">-</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Objective / Bio & Social Links -->
                    <div class="card border rounded-4 p-3 bg-white mb-3 shadow-2xs d-none" id="modalBioCard">
                        <h6 class="fw-bold text-navy mb-2"><i class="bi bi-person-lines-fill text-primary me-2"></i>Professional Objective &amp; Summary</h6>
                        <p class="text-secondary small mb-0" id="modalTeacherBio"></p>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mb-3 d-none" id="modalSocialWrap">
                        <a href="#" target="_blank" rel="noopener noreferrer" id="modalLinkedinBtn" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold d-none">
                            <i class="bi bi-linkedin me-1"></i> LinkedIn Profile
                        </a>
                        <a href="#" target="_blank" rel="noopener noreferrer" id="modalGithubBtn" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-semibold d-none">
                            <i class="bi bi-github me-1"></i> GitHub Portfolio
                        </a>
                    </div>

                    <!-- Technical Skills (when provided) -->
                    <div class="card border rounded-4 p-3 bg-white mb-3 shadow-2xs d-none" id="modalSkillsCard">
                        <h6 class="fw-bold text-navy mb-2"><i class="bi bi-tools text-primary me-2"></i>Technical Skills &amp; Tools</h6>
                        <div class="d-flex flex-wrap gap-1" id="modalTeacherSkills"></div>
                    </div>

                    <!-- Research & Projects (when provided) -->
                    <div class="card border rounded-4 p-3 bg-white mb-3 shadow-2xs d-none" id="modalProjectsCard">
                        <h6 class="fw-bold text-navy mb-2"><i class="bi bi-diagram-3-fill text-primary me-2"></i>Key AI / Engineering Projects</h6>
                        <div class="text-secondary small" id="modalTeacherProjects"></div>
                    </div>

                    <!-- Assigned Courses & Syllabus -->
                    <div class="card border rounded-4 p-3 bg-white mb-3 shadow-2xs">
                        <h6 class="fw-bold text-navy mb-2"><i class="bi bi-journal-check text-primary me-2"></i>Assigned Subjects &amp; Curriculum</h6>
                        <p class="text-secondary small mb-0" id="modalTeacherSubjects">-</p>
                    </div>

                    <!-- Weekly Timetable Schedule -->
                    <div class="card border rounded-4 p-3 bg-white mb-3 shadow-2xs">
                        <h6 class="fw-bold text-navy mb-2"><i class="bi bi-clock-history text-primary me-2"></i>Weekly Teaching Schedule (Days &amp; Periods)</h6>
                        <p class="text-secondary small mb-0" id="modalTeacherSchedule">-</p>
                    </div>

                    <!-- Certifications & Credentials -->
                    <div class="card border rounded-4 p-3 bg-white shadow-2xs">
                        <div class="d-flex justify-content-between align-items-center mb-2 gap-2 flex-wrap">
                            <h6 class="fw-bold text-navy mb-0"><i class="bi bi-award-fill text-success me-2"></i>Certifications &amp; Professional Credentials</h6>
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold" id="modalAddCertBtn">
                                <i class="bi bi-plus-lg me-1"></i> Add Certification
                            </button>
                        </div>
                        <div id="modalTeacherCerts" class="small text-secondary">
                            No certifications added yet.
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer border-0 bg-white p-3 d-flex justify-content-between flex-wrap gap-2">
                    <small class="text-muted"><i class="bi bi-shield-check text-success me-1"></i> Verified GPI Gilgit Faculty</small>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-primary rounded-pill px-3 fw-semibold" id="modalEditProfileBtn">
                            <i class="bi bi-pencil-square me-1"></i> Edit Profile
                        </button>
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ========================================================
         4B. Edit Teacher Self-Service Profile Modal
         ======================================================== --}}
    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <div class="modal-header border-0 bg-navy text-white p-4">
                    <div>
                        <span class="badge bg-primary text-white rounded-pill px-2.5 py-0.5 small fw-semibold mb-1">Teacher Self-Service</span>
                        <h5 class="fw-bold mb-0 text-white" id="editProfileModalLabel"><i class="bi bi-pencil-square text-warning me-2"></i>Edit Faculty Profile</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('faculty.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4 bg-light-subtle">
                        <div class="mb-3">
                            <label for="editTeacherSelect" class="form-label small fw-semibold text-navy">Select Faculty Member <span class="text-danger">*</span></label>
                            <select name="teacher_id" id="editTeacherSelect" class="form-select" required>
                                <option value="">-- Choose Faculty Profile --</option>
                                @foreach(($allTeachers ?? collect()) as $t)
                                    <option value="{{ $t->id }}" data-emp="{{ $t->employee_id }}">
                                        {{ $t->user?->name ?? 'Teacher' }} ({{ $t->department?->code ?? 'LEAD' }} &bull; {{ $t->employee_id }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="editNameInput" class="form-label small fw-semibold text-navy">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="editNameInput" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="editDesignationInput" class="form-label small fw-semibold text-navy">Designation / Role <span class="text-danger">*</span></label>
                                <input type="text" name="designation" id="editDesignationInput" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="editEmailInput" class="form-label small fw-semibold text-navy">Official Email</label>
                                <input type="email" name="email" id="editEmailInput" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="editPhoneInput" class="form-label small fw-semibold text-navy">Phone</label>
                                <input type="text" name="phone" id="editPhoneInput" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="editQualInput" class="form-label small fw-semibold text-navy">Academic Qualification</label>
                                <input type="text" name="qualification" id="editQualInput" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="editSpecInput" class="form-label small fw-semibold text-navy">Specialization</label>
                                <input type="text" name="specialization" id="editSpecInput" class="form-control" placeholder="e.g. AI & Data Science">
                            </div>
                            <div class="col-md-6">
                                <label for="editExpInput" class="form-label small fw-semibold text-navy">Experience</label>
                                <input type="text" name="experience" id="editExpInput" class="form-control" placeholder="e.g. 15 years teaching & training">
                            </div>
                            <div class="col-md-6">
                                <label for="editOfficeInput" class="form-label small fw-semibold text-navy">Office / Room</label>
                                <input type="text" name="office" id="editOfficeInput" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="editLinkedinInput" class="form-label small fw-semibold text-navy"><i class="bi bi-linkedin text-primary me-1"></i>LinkedIn URL</label>
                                <input type="url" name="linkedin_url" id="editLinkedinInput" class="form-control" placeholder="https://www.linkedin.com/in/...">
                            </div>
                            <div class="col-md-6">
                                <label for="editGithubInput" class="form-label small fw-semibold text-navy"><i class="bi bi-github me-1"></i>GitHub URL</label>
                                <input type="url" name="github_url" id="editGithubInput" class="form-control" placeholder="https://github.com/...">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="editSubjectsInput" class="form-label small fw-semibold text-navy">Assigned Subjects (Comma-separated codes / names)</label>
                            <input type="text" name="subjects_text" id="editSubjectsInput" class="form-control" placeholder="e.g. CIT-204, CIT-314, CIT-372, CIT-392">
                        </div>

                        <div class="mb-3">
                            <label for="editScheduleInput" class="form-label small fw-semibold text-navy">Weekly Teaching Schedule</label>
                            <input type="text" name="schedule_text" id="editScheduleInput" class="form-control" placeholder="e.g. Mon-Sat (Periods 1-3)">
                        </div>

                        <div class="mb-3">
                            <label for="editBioInput" class="form-label small fw-semibold text-navy">Objective / Summary</label>
                            <textarea name="bio" id="editBioInput" rows="2" class="form-control" placeholder="Brief professional summary..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="editSkillsInput" class="form-label small fw-semibold text-navy">Technical Skills (Comma-separated)</label>
                            <input type="text" name="skills" id="editSkillsInput" class="form-control" placeholder="Python, SQL, Web Development, ...">
                        </div>

                        <div class="mb-3">
                            <label for="editProjectsInput" class="form-label small fw-semibold text-navy">Key Projects (Separate with | )</label>
                            <textarea name="projects" id="editProjectsInput" rows="2" class="form-control" placeholder="Project 1 | Project 2"></textarea>
                        </div>

                        <div class="mb-0">
                            <label for="editPhotoInput" class="form-label small fw-semibold text-navy">Update Profile Photo (Optional, JPG/PNG)</label>
                            <input type="file" name="photo_file" id="editPhotoInput" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        </div>
                    </div>
                    <div class="modal-footer border-0 bg-white p-3">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                            <i class="bi bi-check-lg me-1"></i> Save Profile Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ========================================================
         5. Add Teacher Certification Modal
         ======================================================== --}}
    <div class="modal fade" id="addCertificationModal" tabindex="-1" aria-labelledby="addCertificationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <div class="modal-header border-0 bg-navy text-white p-4">
                    <div>
                        <span class="badge bg-primary text-white rounded-pill px-2.5 py-0.5 small fw-semibold mb-1">Faculty Credentials</span>
                        <h5 class="fw-bold mb-0 text-white" id="addCertificationModalLabel"><i class="bi bi-award-fill text-warning me-2"></i>Add Faculty Certification</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('faculty.certifications.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4 bg-light-subtle">
                        <div class="mb-3">
                            <label for="certTeacherSelect" class="form-label small fw-semibold text-navy">Select Faculty Member <span class="text-danger">*</span></label>
                            <select name="teacher_id" id="certTeacherSelect" class="form-select" required>
                                <option value="">-- Choose Teacher --</option>
                                @foreach(($allTeachers ?? collect()) as $t)
                                    <option value="{{ $t->id }}" data-emp="{{ $t->employee_id }}">
                                        {{ $t->user?->name ?? 'Teacher' }} ({{ $t->department?->code ?? 'LEAD' }} &bull; {{ $t->employee_id }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="certTitleInput" class="form-label small fw-semibold text-navy">Certification Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="certTitleInput" class="form-control" placeholder="e.g. Cisco CCNA, PEC Registered Engineer, Microsoft Azure" required>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-sm-8">
                                <label for="certOrgInput" class="form-label small fw-semibold text-navy">Issuing Organization</label>
                                <input type="text" name="issuing_organization" id="certOrgInput" class="form-control" placeholder="e.g. Cisco, HEC, NAVTTC, TEVTA">
                            </div>
                            <div class="col-sm-4">
                                <label for="certYearInput" class="form-label small fw-semibold text-navy">Year</label>
                                <input type="text" name="issue_year" id="certYearInput" class="form-control" placeholder="2026" maxlength="20">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="certCredInput" class="form-label small fw-semibold text-navy">Credential / Certificate ID (Optional)</label>
                            <input type="text" name="credential_id" id="certCredInput" class="form-control" placeholder="e.g. CERT-2026-8841">
                        </div>

                        <div class="mb-0">
                            <label for="certFileInput" class="form-label small fw-semibold text-navy">Certificate Document / Image (Optional, PDF/JPG/PNG)</label>
                            <input type="file" name="certificate_file" id="certFileInput" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.webp">
                        </div>
                    </div>
                    <div class="modal-footer border-0 bg-white p-3">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                            <i class="bi bi-check-lg me-1"></i> Save Certification
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <form id="deleteCertForm" method="POST" class="d-none">
        @csrf
        @method('DELETE')
    </form>

    {{-- Footer Section --}}
    @include('sections.footer')

    {{-- Interactive Modals (Timetable, Date Sheet, Events, Support, Video, Notices, FAQs) --}}
    @include('sections.modals')

    @php
        $facultyCertData = ($allTeachers ?? collect())->mapWithKeys(function ($t) {
            return [
                $t->employee_id => [
                    'teacher_id' => $t->id,
                    'name' => $t->user?->name ?? '',
                    'phone' => $t->user?->phone ?? '',
                    'email' => $t->user?->email ?? '',
                    'designation' => $t->designation ?? '',
                    'qualification' => $t->qualification ?? '',
                    'specialization' => $t->specialization ?? '',
                    'experience' => $t->experience ?? '',
                    'office' => $t->office ?? '',
                    'bio' => $t->bio ?? '',
                    'skills' => $t->skills ?? '',
                    'projects' => $t->projects ?? '',
                    'subjects_text' => $t->subjects_text ?? '',
                    'schedule_text' => $t->schedule_text ?? '',
                    'linkedin_url' => $t->linkedin_url ?? '',
                    'github_url' => $t->github_url ?? '',
                    'photo_url' => $t->photo_path ? asset($t->photo_path) . '?v=' . optional($t->updated_at)->timestamp : null,
                    'certifications' => $t->certifications->map(function ($c) {
                        return [
                            'id' => $c->id,
                            'title' => $c->title,
                            'issuing_organization' => $c->issuing_organization,
                            'issue_year' => $c->issue_year,
                            'credential_id' => $c->credential_id,
                            'file_url' => $c->certificate_file ? asset($c->certificate_file) : null,
                            'delete_url' => route('faculty.certifications.destroy', $c->id),
                        ];
                    })->values(),
                ],
            ];
        });
    @endphp

    <!-- Interactive Filtering & Profile Modal Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const facultyProfileMap = @json($facultyCertData);
            const teacherIdMap = {};
            Object.entries(facultyProfileMap).forEach(([emp, rec]) => {
                if (rec && rec.teacher_id) {
                    teacherIdMap[String(rec.teacher_id)] = { emp, ...rec };
                }
            });

            const addCertModalEl = document.getElementById('addCertificationModal');
            const addCertModal = addCertModalEl ? new bootstrap.Modal(addCertModalEl) : null;
            const certTeacherSelect = document.getElementById('certTeacherSelect');

            const editProfileModalEl = document.getElementById('editProfileModal');
            const editProfileModal = editProfileModalEl ? new bootstrap.Modal(editProfileModalEl) : null;
            const editTeacherSelect = document.getElementById('editTeacherSelect');

            function populateEditForm(teacherId) {
                const rec = teacherIdMap[String(teacherId)] || null;
                if (!rec) return;
                document.getElementById('editNameInput').value = rec.name || '';
                document.getElementById('editDesignationInput').value = rec.designation || '';
                document.getElementById('editEmailInput').value = rec.email || '';
                document.getElementById('editQualInput').value = rec.qualification || '';
                document.getElementById('editSpecInput').value = rec.specialization || '';
                document.getElementById('editExpInput').value = rec.experience || '';
                document.getElementById('editOfficeInput').value = rec.office || rec.fallback_office || '';
                document.getElementById('editPhoneInput').value = rec.phone || '';
                document.getElementById('editLinkedinInput').value = rec.linkedin_url || '';
                document.getElementById('editGithubInput').value = rec.github_url || '';
                document.getElementById('editSubjectsInput').value = rec.subjects_text || rec.fallback_subjects || '';
                document.getElementById('editScheduleInput').value = rec.schedule_text || rec.fallback_schedule || '';
                document.getElementById('editBioInput').value = rec.bio || '';
                document.getElementById('editSkillsInput').value = rec.skills || '';
                document.getElementById('editProjectsInput').value = rec.projects || '';
            }

            if (editTeacherSelect) {
                editTeacherSelect.addEventListener('change', function () {
                    populateEditForm(this.value);
                });
            }

            function openAddCertForTeacher(teacherId) {
                if (certTeacherSelect && teacherId) {
                    certTeacherSelect.value = String(teacherId);
                }
                if (addCertModal) {
                    addCertModal.show();
                }
            }

            function openEditForTeacher(teacherId) {
                if (editTeacherSelect && teacherId) {
                    editTeacherSelect.value = String(teacherId);
                    populateEditForm(teacherId);
                }
                if (editProfileModal) {
                    editProfileModal.show();
                }
            }

            // 1. Hydrate Live DB Edits, Social Links (LinkedIn/GitHub) & Certifications on Every Faculty Card
            document.querySelectorAll('.faculty-item').forEach(item => {
                const profileBtn = item.querySelector('.view-profile-btn');
                const card = item.querySelector('.faculty-card');
                const footer = card ? card.querySelector('.border-top') : null;
                if (!profileBtn || !card || !footer) return;

                const empId = profileBtn.getAttribute('data-emp') || '';
                const record = facultyProfileMap[empId] || null;
                const certs = record ? record.certifications : [];

                if (record) {
                    record.fallback_office = profileBtn.getAttribute('data-office') || '';
                    record.fallback_subjects = profileBtn.getAttribute('data-subjects') || '';
                    record.fallback_schedule = profileBtn.getAttribute('data-schedule') || '';
                    if (record.teacher_id && teacherIdMap[String(record.teacher_id)]) {
                        Object.assign(teacherIdMap[String(record.teacher_id)], {
                            fallback_office: record.fallback_office,
                            fallback_subjects: record.fallback_subjects,
                            fallback_schedule: record.fallback_schedule,
                        });
                    }

                    if (record.name) {
                        const h5 = card.querySelector('h5');
                        if (h5) h5.textContent = record.name;
                        profileBtn.setAttribute('data-name', record.name);
                        item.setAttribute('data-name', record.name);
                    }
                    if (record.designation) {
                        const roleEl = card.querySelector('.d-flex.align-items-center.gap-3 small.text-secondary');
                        if (roleEl) roleEl.textContent = record.designation;
                        profileBtn.setAttribute('data-role', record.designation);
                    }
                    if (record.qualification) {
                        profileBtn.setAttribute('data-qual', record.qualification);
                        const qualEl = Array.from(card.querySelectorAll('.mb-3.small > div')).find(d => d.textContent.includes('Qualification:'));
                        if (qualEl) {
                            const strong = qualEl.querySelector('strong');
                            const iconHtml = qualEl.querySelector('i') ? qualEl.querySelector('i').outerHTML : '';
                            qualEl.innerHTML = iconHtml + ' <strong>Qualification:</strong> ';
                            qualEl.appendChild(document.createTextNode(record.qualification));
                        }
                    }
                    if (record.office) {
                        profileBtn.setAttribute('data-office', record.office);
                        const offEl = Array.from(card.querySelectorAll('.mb-3.small > div')).find(d => d.textContent.includes('Office:'));
                        if (offEl) {
                            const iconHtml = offEl.querySelector('i') ? offEl.querySelector('i').outerHTML : '';
                            offEl.innerHTML = iconHtml + ' <strong>Office:</strong> ';
                            offEl.appendChild(document.createTextNode(record.office));
                        }
                    }
                    if (record.subjects_text) {
                        profileBtn.setAttribute('data-subjects', record.subjects_text);
                        const subWrap = card.querySelector('.d-flex.flex-wrap.gap-1');
                        if (subWrap) {
                            subWrap.innerHTML = '';
                            record.subjects_text.split(',').map(s => s.trim()).filter(Boolean).forEach(s => {
                                const sp = document.createElement('span');
                                sp.className = 'badge-subject';
                                sp.textContent = s;
                                subWrap.appendChild(sp);
                            });
                        }
                    }
                    if (record.schedule_text) {
                        profileBtn.setAttribute('data-schedule', record.schedule_text);
                    }
                    if (record.email) {
                        profileBtn.setAttribute('data-email', record.email);
                    }
                    if (record.photo_url) {
                        profileBtn.setAttribute('data-photo', record.photo_url);
                        const avatarBox = card.querySelector('.teacher-avatar-box');
                        if (avatarBox) {
                            avatarBox.classList.add('overflow-hidden', 'p-0', 'bg-white');
                            avatarBox.innerHTML = '';
                            const img = document.createElement('img');
                            img.src = record.photo_url;
                            img.alt = record.name || 'Faculty Photo';
                            img.className = 'w-100 h-100 object-fit-cover bg-white';
                            img.style.objectPosition = 'center top';
                            avatarBox.appendChild(img);
                        }
                    }

                    // Show LinkedIn & GitHub badges on card if set
                    if (record.linkedin_url || record.github_url) {
                        const socialRow = document.createElement('div');
                        socialRow.className = 'd-flex flex-wrap gap-2 mb-3';
                        if (record.linkedin_url) {
                            const li = document.createElement('a');
                            li.href = record.linkedin_url;
                            li.target = '_blank';
                            li.rel = 'noopener noreferrer';
                            li.className = 'btn btn-sm btn-outline-primary rounded-pill px-2.5 py-0 fw-semibold small';
                            li.innerHTML = '<i class="bi bi-linkedin me-1"></i>LinkedIn';
                            socialRow.appendChild(li);
                        }
                        if (record.github_url) {
                            const gh = document.createElement('a');
                            gh.href = record.github_url;
                            gh.target = '_blank';
                            gh.rel = 'noopener noreferrer';
                            gh.className = 'btn btn-sm btn-outline-dark rounded-pill px-2.5 py-0 fw-semibold small';
                            gh.innerHTML = '<i class="bi bi-github me-1"></i>GitHub';
                            socialRow.appendChild(gh);
                        }
                        card.insertBefore(socialRow, footer);
                    }
                }

                if (certs.length > 0) {
                    const existingSub = item.getAttribute('data-subject') || '';
                    item.setAttribute('data-subject', existingSub + ' ' + certs.map(c => c.title).join(' '));
                }

                const certBlock = document.createElement('div');
                certBlock.className = 'mb-3';

                const headerRow = document.createElement('div');
                headerRow.className = 'd-flex justify-content-between align-items-center mb-1';

                const labelEl = document.createElement('small');
                labelEl.className = 'fw-bold text-navy';
                labelEl.innerHTML = '<i class="bi bi-award text-success me-1"></i> Certifications:';
                headerRow.appendChild(labelEl);

                if (record && record.teacher_id) {
                    const btnGroup = document.createElement('div');
                    btnGroup.className = 'd-flex gap-2';

                    const editQuickBtn = document.createElement('button');
                    editQuickBtn.type = 'button';
                    editQuickBtn.className = 'btn btn-link btn-sm p-0 text-decoration-none fw-semibold small text-secondary';
                    editQuickBtn.innerHTML = '<i class="bi bi-pencil me-1"></i>Edit';
                    editQuickBtn.addEventListener('click', () => openEditForTeacher(record.teacher_id));
                    btnGroup.appendChild(editQuickBtn);

                    const quickAddBtn = document.createElement('button');
                    quickAddBtn.type = 'button';
                    quickAddBtn.className = 'btn btn-link btn-sm p-0 text-decoration-none fw-semibold small';
                    quickAddBtn.innerHTML = '<i class="bi bi-plus-circle me-1"></i>Add Cert';
                    quickAddBtn.addEventListener('click', () => openAddCertForTeacher(record.teacher_id));
                    btnGroup.appendChild(quickAddBtn);

                    headerRow.appendChild(btnGroup);
                }

                certBlock.appendChild(headerRow);

                const listWrap = document.createElement('div');
                listWrap.className = 'd-flex flex-wrap gap-1';

                if (certs.length === 0) {
                    const emptyNote = document.createElement('small');
                    emptyNote.className = 'text-muted fst-italic';
                    emptyNote.textContent = 'No certifications added yet';
                    listWrap.appendChild(emptyNote);
                } else {
                    certs.forEach(c => {
                        const badge = document.createElement('span');
                        badge.className = 'badge badge-cert bg-success-subtle text-success border border-success-subtle fw-semibold';
                        const hasYearInTitle = c.issue_year && c.title.includes(c.issue_year);
                        badge.textContent = c.title + (c.issue_year && !hasYearInTitle ? ' (' + c.issue_year + ')' : '');
                        listWrap.appendChild(badge);
                    });
                }

                certBlock.appendChild(listWrap);
                card.insertBefore(certBlock, footer);

                // Add direct Edit Profile button on every card footer beside View Profile
                if (record && record.teacher_id) {
                    const footerBtnWrap = document.createElement('div');
                    footerBtnWrap.className = 'd-flex align-items-center gap-1';
                    const cardEditBtn = document.createElement('button');
                    cardEditBtn.type = 'button';
                    cardEditBtn.className = 'btn btn-sm btn-outline-secondary rounded-pill px-2.5 fw-semibold';
                    cardEditBtn.title = 'Edit Profile';
                    cardEditBtn.innerHTML = '<i class="bi bi-pencil-square me-1"></i>Edit';
                    cardEditBtn.addEventListener('click', () => openEditForTeacher(record.teacher_id));
                    footer.replaceChild(footerBtnWrap, profileBtn);
                    footerBtnWrap.appendChild(cardEditBtn);
                    footerBtnWrap.appendChild(profileBtn);
                }
            });

            // 2. Department Filter Buttons
            const filterBtns = document.querySelectorAll('.filter-btn');
            const facultyItems = document.querySelectorAll('.faculty-item');

            filterBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    filterBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    const filter = this.getAttribute('data-filter');
                    facultyItems.forEach(item => {
                        if (filter === 'all' || item.getAttribute('data-dept') === filter) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            });

            // 3. Real-Time Search Bar
            const searchInput = document.getElementById('facultySearchInput');
            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    const query = this.value.toLowerCase().trim();
                    facultyItems.forEach(item => {
                        const name = (item.getAttribute('data-name') || '').toLowerCase();
                        const subject = (item.getAttribute('data-subject') || '').toLowerCase();
                        if (name.includes(query) || subject.includes(query)) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            }

            // 4. View Full Profile Modal Populate
            const viewProfileBtns = document.querySelectorAll('.view-profile-btn');
            const modalEl = document.getElementById('teacherProfileModal');
            const bsModal = new bootstrap.Modal(modalEl);
            const modalAddCertBtn = document.getElementById('modalAddCertBtn');
            const modalEditProfileBtn = document.getElementById('modalEditProfileBtn');
            let currentModalTeacherId = null;

            if (modalAddCertBtn) {
                modalAddCertBtn.addEventListener('click', function () {
                    bsModal.hide();
                    setTimeout(() => openAddCertForTeacher(currentModalTeacherId), 200);
                });
            }

            if (modalEditProfileBtn) {
                modalEditProfileBtn.addEventListener('click', function () {
                    bsModal.hide();
                    setTimeout(() => openEditForTeacher(currentModalTeacherId), 200);
                });
            }

            viewProfileBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    const empCode = this.getAttribute('data-emp') || '';
                    const record = facultyProfileMap[empCode] || null;
                    currentModalTeacherId = record ? record.teacher_id : null;

                    document.getElementById('modalTeacherName').textContent = (record && record.name) || this.getAttribute('data-name');
                    document.getElementById('modalTeacherBadge').textContent = this.getAttribute('data-dept');
                    document.getElementById('modalTeacherRole').textContent = (record && record.designation) || this.getAttribute('data-role');
                    document.getElementById('modalTeacherQual').textContent = (record && record.qualification) || this.getAttribute('data-qual');
                    document.getElementById('modalTeacherEmp').textContent = empCode;
                    document.getElementById('modalTeacherEmail').textContent = (record && record.email) || this.getAttribute('data-email');
                    document.getElementById('modalTeacherOffice').textContent = (record && record.office) || this.getAttribute('data-office');
                    document.getElementById('modalTeacherSubjects').textContent = (record && record.subjects_text) || this.getAttribute('data-subjects');
                    document.getElementById('modalTeacherSchedule').textContent = (record && record.schedule_text) || this.getAttribute('data-schedule');

                    // Specialization & Experience
                    const specWrap = document.getElementById('modalSpecWrap');
                    const expWrap = document.getElementById('modalExpWrap');
                    if (record && record.specialization) {
                        specWrap.classList.remove('d-none');
                        document.getElementById('modalTeacherSpec').textContent = record.specialization;
                    } else {
                        specWrap.classList.add('d-none');
                    }
                    if (record && record.experience) {
                        expWrap.classList.remove('d-none');
                        document.getElementById('modalTeacherExp').textContent = record.experience;
                    } else {
                        expWrap.classList.add('d-none');
                    }

                    // Bio
                    const bioCard = document.getElementById('modalBioCard');
                    if (record && record.bio) {
                        bioCard.classList.remove('d-none');
                        document.getElementById('modalTeacherBio').textContent = record.bio;
                    } else {
                        bioCard.classList.add('d-none');
                    }

                    // LinkedIn & GitHub
                    const socialWrap = document.getElementById('modalSocialWrap');
                    const liBtn = document.getElementById('modalLinkedinBtn');
                    const ghBtn = document.getElementById('modalGithubBtn');
                    if (record && (record.linkedin_url || record.github_url)) {
                        socialWrap.classList.remove('d-none');
                        if (record.linkedin_url) {
                            liBtn.href = record.linkedin_url;
                            liBtn.classList.remove('d-none');
                        } else {
                            liBtn.classList.add('d-none');
                        }
                        if (record.github_url) {
                            ghBtn.href = record.github_url;
                            ghBtn.classList.remove('d-none');
                        } else {
                            ghBtn.classList.add('d-none');
                        }
                    } else {
                        socialWrap.classList.add('d-none');
                    }

                    // Technical Skills
                    const skillsCard = document.getElementById('modalSkillsCard');
                    const skillsWrap = document.getElementById('modalTeacherSkills');
                    skillsWrap.innerHTML = '';
                    if (record && record.skills) {
                        skillsCard.classList.remove('d-none');
                        record.skills.split(',').map(s => s.trim()).filter(Boolean).forEach(skill => {
                            const sp = document.createElement('span');
                            sp.className = 'badge-subject';
                            sp.textContent = skill;
                            skillsWrap.appendChild(sp);
                        });
                    } else {
                        skillsCard.classList.add('d-none');
                    }

                    // Research & Projects
                    const projectsCard = document.getElementById('modalProjectsCard');
                    const projectsWrap = document.getElementById('modalTeacherProjects');
                    projectsWrap.innerHTML = '';
                    if (record && record.projects) {
                        projectsCard.classList.remove('d-none');
                        const ul = document.createElement('ul');
                        ul.className = 'mb-0 ps-3';
                        record.projects.split('|').map(p => p.trim()).filter(Boolean).forEach(proj => {
                            const li = document.createElement('li');
                            li.textContent = proj;
                            ul.appendChild(li);
                        });
                        projectsWrap.appendChild(ul);
                    } else {
                        projectsCard.classList.add('d-none');
                    }

                    const photo = (record && record.photo_url) || this.getAttribute('data-photo');
                    const avatarBox = document.getElementById('modalTeacherAvatar');
                    const noticeEl = document.getElementById('modalPhotoNotice');
                    if (photo) {
                        avatarBox.className = 'teacher-avatar-box border-2 border-white overflow-hidden p-0 bg-white';
                        avatarBox.innerHTML = '<img src="' + photo + '" alt="Teacher Photo" class="w-100 h-100 object-fit-cover bg-white" style="object-position: center top;">';
                        if (noticeEl) {
                            noticeEl.className = 'alert alert-success-subtle border-success-subtle d-flex align-items-center gap-2 p-3 rounded-3 mb-4';
                            noticeEl.innerHTML = '<i class="bi bi-patch-check-fill text-success fs-5"></i><small class="text-secondary mb-0"><strong>Verified Profile:</strong> Official portrait and academic schedule verified for GPI Gilgit.</small>';
                        }
                    } else {
                        avatarBox.className = 'teacher-avatar-box border-2 border-white ' + this.getAttribute('data-color');
                        avatarBox.textContent = this.getAttribute('data-initials');
                        if (noticeEl) {
                            noticeEl.className = 'alert alert-primary-subtle border-primary-subtle d-flex align-items-center gap-2 p-3 rounded-3 mb-4';
                            noticeEl.innerHTML = '<i class="bi bi-camera-fill text-primary fs-5"></i><small class="text-secondary mb-0"><strong>Official Profile Slot:</strong> This teacher profile is synchronized with GPI Gilgit academic timetable.</small>';
                        }
                    }

                    // Populate Certifications inside Profile Modal
                    const certContainer = document.getElementById('modalTeacherCerts');
                    const certs = record ? record.certifications : [];

                    if (certContainer) {
                        certContainer.innerHTML = '';
                        if (certs.length === 0) {
                            const emptyP = document.createElement('p');
                            emptyP.className = 'text-muted mb-0 fst-italic';
                            emptyP.textContent = 'No certifications added yet. Click "Add Certification" to add one.';
                            certContainer.appendChild(emptyP);
                        } else {
                            const ul = document.createElement('div');
                            ul.className = 'd-flex flex-column gap-2';
                            certs.forEach(c => {
                                const itemRow = document.createElement('div');
                                itemRow.className = 'p-2.5 rounded-3 bg-light border d-flex justify-content-between align-items-start gap-2 flex-wrap';

                                const leftDiv = document.createElement('div');
                                const titleStrong = document.createElement('strong');
                                titleStrong.className = 'text-navy d-block';
                                titleStrong.textContent = c.title;
                                leftDiv.appendChild(titleStrong);

                                const metaParts = [];
                                if (c.issuing_organization) metaParts.push(c.issuing_organization);
                                if (c.issue_year) metaParts.push('Year: ' + c.issue_year);
                                if (c.credential_id) metaParts.push('ID: ' + c.credential_id);
                                if (metaParts.length > 0) {
                                    const metaSmall = document.createElement('small');
                                    metaSmall.className = 'text-muted d-block';
                                    metaSmall.textContent = metaParts.join(' • ');
                                    leftDiv.appendChild(metaSmall);
                                }
                                itemRow.appendChild(leftDiv);

                                const actionsDiv = document.createElement('div');
                                actionsDiv.className = 'd-flex align-items-center gap-2';

                                if (c.file_url) {
                                    const viewLink = document.createElement('a');
                                    viewLink.href = c.file_url;
                                    viewLink.target = '_blank';
                                    viewLink.rel = 'noopener noreferrer';
                                    viewLink.className = 'btn btn-sm btn-outline-success rounded-pill px-2-5 py-0';
                                    viewLink.innerHTML = '<i class="bi bi-file-earmark-check me-1"></i>View';
                                    actionsDiv.appendChild(viewLink);
                                }

                                const delBtn = document.createElement('button');
                                delBtn.type = 'button';
                                delBtn.className = 'btn btn-sm btn-outline-danger rounded-pill px-2 py-0';
                                delBtn.title = 'Remove Certification';
                                delBtn.innerHTML = '<i class="bi bi-trash"></i>';
                                delBtn.addEventListener('click', function () {
                                    if (confirm('Remove certification "' + c.title + '"?')) {
                                        const delForm = document.getElementById('deleteCertForm');
                                        delForm.action = c.delete_url;
                                        delForm.submit();
                                    }
                                });
                                actionsDiv.appendChild(delBtn);

                                itemRow.appendChild(actionsDiv);
                                ul.appendChild(itemRow);
                            });
                            certContainer.appendChild(ul);
                        }
                    }

                    bsModal.show();
                });
            });
        });
    </script>
</body>
</html>
