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

    <!-- GPI LMS Custom Theme Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/gpi.css') }}">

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
             1. Faculty Hero & Header Banner
             ======================================================== --}}
        <section class="faculty-hero-section py-5 position-relative">
            <div class="container-xl py-3 position-relative z-1">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white-50 text-decoration-none"><i class="bi bi-house-door me-1"></i> Home</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">Faculty &amp; Teachers</li>
                    </ol>
                </nav>

                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1-5 rounded-pill bg-white bg-opacity-15 text-white small fw-bold mb-3">
                            <i class="bi bi-person-workspace text-warning"></i> Faculty Directory &bull; Session 2024–2026
                        </div>
                        <h1 class="display-5 fw-extrabold text-white mb-3">
                            Distinguished Faculty &amp; Teacher Profiles
                        </h1>
                        <p class="lead text-white-50 mb-0" style="max-width: 700px;">
                            Meet our certified engineers, instructors, and mentors across <strong>Computer Information Technology</strong>, <strong>Electrical Technology</strong>, <strong>Civil Technology</strong>, and <strong>Applied Sciences</strong>.
                        </p>
                    </div>
                    <div class="col-lg-4 text-center text-lg-end">
                        <a href="{{ route('login') }}" class="btn btn-warning btn-lg rounded-pill px-4 py-2-5 fw-bold shadow-sm d-inline-flex align-items-center text-dark">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Teacher Portal Login
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- ========================================================
             2. Faculty Filter Pills & Search Bar
             ======================================================== --}}
        <section class="py-4 bg-white border-bottom shadow-2xs sticky-top" style="top: 70px; z-index: 10;">
            <div class="container-xl">
                <div class="row align-items-center g-3">
                    <!-- Department Filter Pills -->
                    <div class="col-lg-8">
                        <div class="d-flex flex-wrap gap-2" id="facultyFilters">
                            <button class="btn btn-sm rounded-pill px-3 py-1-5 fw-semibold filter-btn active" data-filter="all">
                                <i class="bi bi-grid-fill me-1 text-primary"></i> All Faculty (23)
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
             3. Teachers Grid (All 22 Teachers from Timetable)
             ======================================================== --}}
        <section class="py-5 bg-light-subtle">
            <div class="container-xl">
                <div class="row g-4" id="facultyGrid">

                    {{-- ----------------------------------------------------
                         EXECUTIVE LEADERSHIP & PRINCIPAL
                         ---------------------------------------------------- --}}
                    <!-- Principal: Engr. Syed Shabi ull Hassan -->
                    <div class="col-12 faculty-item" data-dept="leadership" data-name="Engr. Syed shabi ull Hassan Principal Head of Institute" data-subject="Institutional Leadership Governance Quality DAE Academic Head">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden position-relative" style="background: linear-gradient(135deg, #0b1a30 0%, #172554 100%);">
                            <div class="card-body p-4 p-md-5 text-white position-relative">
                                <div class="row align-items-center g-4">
                                    <div class="col-md-auto text-center text-md-start">
                                        <div class="position-relative d-inline-block">
                                            <div class="rounded-4 p-1 bg-white bg-opacity-20 shadow-lg border border-2 border-warning overflow-hidden" style="width: 140px; height: 140px;">
                                                <img src="{{ asset('images/faculty/principal.jpg') }}?v=2" alt="Engr. Syed Shabiaull Hassan" class="w-100 h-100 object-fit-cover rounded-3" style="object-position: center top;">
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
                                        <h3 class="fw-extrabold text-white mb-1">Engr. Syed Shabiaull Hassan</h3>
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
                                                    data-name="Engr. Syed Shabiaull Hassan"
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
                    
                    <!-- 1. Ms. Chand Safi -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="cit" data-name="Ms. Chand Safi" data-subject="CIT-344 CIT-314 Web Dev FYP Project">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-cit">
                                    CS
                                </div>
                                <div>
                                    <span class="badge bg-primary text-white rounded-pill px-2.5 py-0.5 small fw-semibold">CIT Dept</span>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Ms. Chand Safi</h5>
                                    <small class="text-secondary d-block">Senior Instructor / FYP Supervisor</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-primary me-1"></i> <strong>Qualification:</strong> MS Computer Science</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-primary me-1"></i> <strong>Employee ID:</strong> GPI-CIT-101</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-primary me-1"></i> <strong>Office:</strong> Software Center &amp; Lab 1</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">CIT-344: Project Lab</span>
                                    <span class="badge-subject">CIT-314: Web Dev</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Ms. Chand Safi"
                                        data-dept="Computer Information Technology (CIT)"
                                        data-role="Senior Instructor / Final Year Project Supervisor"
                                        data-qual="MS Computer Science (FAST-NUCES)"
                                        data-emp="GPI-CIT-101"
                                        data-email="chand.safi@gpi.edu.pk"
                                        data-office="Lab 1 Software Center, 1st Floor"
                                        data-subjects="CIT-344 (FYP Project Lab - 4 Cr. Hrs), CIT-314 (Web Development - 4 Cr. Hrs)"
                                        data-schedule="CIT 3rd Year: Wednesday (Per 3), Friday Prototype Lab (Per 1-3), Thursday Project Review"
                                        data-initials="CS"
                                        data-color="avatar-cit">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Hasan Dar -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="cit" data-name="Hasan Dar" data-subject="CIT-324 DBMS Database SQL">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-cit">
                                    HD
                                </div>
                                <div>
                                    <span class="badge bg-primary text-white rounded-pill px-2.5 py-0.5 small fw-semibold">CIT Dept</span>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Hasan Dar</h5>
                                    <small class="text-secondary d-block">Instructor / Co-Supervisor</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-primary me-1"></i> <strong>Qualification:</strong> BS Information Technology</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-primary me-1"></i> <strong>Employee ID:</strong> GPI-CIT-102</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-primary me-1"></i> <strong>Office:</strong> Database Lab 2</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">CIT-324: DBMS &amp; SQL</span>
                                    <span class="badge-subject">Capstone Supervision</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Hasan Dar"
                                        data-dept="Computer Information Technology (CIT)"
                                        data-role="Instructor &amp; Co-Supervisor"
                                        data-qual="BS Information Technology (KIU)"
                                        data-emp="GPI-CIT-102"
                                        data-email="hasan.dar@gpi.edu.pk"
                                        data-office="Computer Lab 2, Main Academic Block"
                                        data-subjects="CIT-324 (Relational Database Management Systems - 4 Cr. Hrs)"
                                        data-schedule="CIT 3rd Year: Monday (Per 2), Tuesday SQL Lab (Per 1), Thursday (Per 2)"
                                        data-initials="HD"
                                        data-color="avatar-cit">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Maam Tasnia -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="cit" data-name="Maam Tasnia" data-subject="Comp-122 CIT-212 Computer Programming Applications BS Information Technology">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-cit overflow-hidden p-0 border border-2 border-primary shadow-sm">
                                    <img src="{{ asset('images/faculty/tasnia_avatar.jpg') }}?v=1" alt="Maam Tasnia" class="w-100 h-100 object-fit-cover" style="object-position: center top;">
                                </div>
                                <div>
                                    <span class="badge bg-primary text-white rounded-pill px-2.5 py-0.5 small fw-semibold">CIT Dept</span>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Maam Tasnia</h5>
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
                                    <span class="badge-subject">Comp-122: Computer Apps</span>
                                    <span class="badge-subject">CIT-212: Programming</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Maam Tasnia"
                                        data-dept="Computer Information Technology (CIT)"
                                        data-role="Instructor in Computing &amp; Programming"
                                        data-qual="BS Information Technology"
                                        data-emp="GPI-CIT-103"
                                        data-email="tasnia@gpi.edu.pk"
                                        data-office="Lab 1, Ground Floor"
                                        data-subjects="Comp-122 (Computer Applications - 1st Year), CIT-212 (Computer Programming - 2nd Year)"
                                        data-schedule="Computer-1st: Mon, Tue, Wed, Thu, Fri (Period 1, 9:20 - 10:05 AM) &bull; Computer-2nd: Mon-Sat (Period 1)"
                                        data-photo="{{ asset('images/faculty/tasnia.jpg') }}?v=1"
                                        data-initials="MT"
                                        data-color="avatar-cit">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Sir Inzamam -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="cit" data-name="Sir Inzamam Sir Inzimam Inzamam" data-subject="CIT-141 CIT-203 CIT-283 CIT-313 Computer Applications Data Structures Network Web Development">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-cit overflow-hidden p-0 border border-2 border-primary shadow-sm">
                                    <img src="{{ asset('images/faculty/inzamam_avatar.jpg') }}?v=1" alt="Sir Inzamam" class="w-100 h-100 object-fit-cover" style="object-position: center top;">
                                </div>
                                <div>
                                    <span class="badge bg-primary text-white rounded-pill px-2.5 py-0.5 small fw-semibold">CIT Dept</span>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Sir Inzamam</h5>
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
                                        data-name="Sir Inzamam"
                                        data-dept="Computer Information Technology (CIT)"
                                        data-role="Instructor in CIT"
                                        data-qual="BS Information Technology"
                                        data-emp="GPI-CIT-107"
                                        data-email="inzamam@gpi.edu.pk"
                                        data-office="CIT Computer Lab &amp; Faculty Room, Academic Block"
                                        data-subjects="CIT-141 (Computer Applications), CIT-203 (Data Structures), CIT-283 (Network &amp; DB Apps), CIT-313 (Web Development)"
                                        data-schedule="CIT-1st Year: CIT-141 &bull; CIT-2nd Year: CIT-203 &amp; CIT-283 &bull; CIT-3rd Year: CIT-313"
                                        data-photo="{{ asset('images/faculty/inzamam.jpg') }}?v=1"
                                        data-initials="SI"
                                        data-color="avatar-cit">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 5. Sir Hassaan -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="cit" data-name="Sir Hassaan" data-subject="CIT-324 DBMS Database SQL Systems">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-cit">
                                    SH
                                </div>
                                <div>
                                    <span class="badge bg-primary text-white rounded-pill px-2.5 py-0.5 small fw-semibold">CIT Dept</span>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Sir Hassaan</h5>
                                    <small class="text-secondary d-block">Instructor in Database Systems</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-primary me-1"></i> <strong>Qualification:</strong> MS Database &amp; Information Systems</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-primary me-1"></i> <strong>Employee ID:</strong> GPI-CIT-108</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-primary me-1"></i> <strong>Office:</strong> Database Center</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">CIT-324: DBMS Theory</span>
                                    <span class="badge-subject">SQL Architecture</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Sir Hassaan"
                                        data-dept="Computer Information Technology (CIT)"
                                        data-role="Instructor in Database Management Systems"
                                        data-qual="MS Database &amp; Information Systems"
                                        data-emp="GPI-CIT-108"
                                        data-email="hassaan@gpi.edu.pk"
                                        data-office="Database Center, Room 4"
                                        data-subjects="CIT-324 (Relational Database Management Systems - 3rd Year)"
                                        data-schedule="Computer-3rd: Mon-Sat (Period 3, 10:50 - 11:35 AM)"
                                        data-initials="SH"
                                        data-color="avatar-cit">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>


                    {{-- ----------------------------------------------------
                         B. ELECTRICAL TECHNOLOGY (ET) DEPARTMENT TEACHERS
                         ---------------------------------------------------- --}}

                    <!-- 10. Engr. Tariq Mehmood -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="et" data-name="Engr. Tariq Mehmood" data-subject="ET-316 ET-324 Power Plant PLC Automation">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-et">
                                    TM
                                </div>
                                <div>
                                    <span class="badge bg-warning text-dark rounded-pill px-2.5 py-0.5 small fw-semibold">Electrical Dept</span>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Engr. Tariq Mehmood</h5>
                                    <small class="text-secondary d-block">Senior Instructor / HOD Electrical</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-warning me-1"></i> <strong>Qualification:</strong> B.Sc Electrical Engineering</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-warning me-1"></i> <strong>Employee ID:</strong> GPI-ET-201</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-warning me-1"></i> <strong>Office:</strong> HOD Electrical Office</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">ET-316: Power Transmission</span>
                                    <span class="badge-subject">ET-324: Industrial PLC</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Engr. Tariq Mehmood"
                                        data-dept="Electrical Technology (ET)"
                                        data-role="Senior Instructor / Head of Electrical Department"
                                        data-qual="B.Sc Electrical Engineering (UET Peshawar)"
                                        data-emp="GPI-ET-201"
                                        data-email="tariq.et@gpi.edu.pk"
                                        data-office="HOD Office, Electrical Block"
                                        data-subjects="ET-316 (Power Plant, Transmission &amp; Distribution), ET-324 (Industrial Automation &amp; PLC)"
                                        data-schedule="Electrical-3rd Year: Power Lab &amp; Industrial SCADA Supervision"
                                        data-initials="TM"
                                        data-color="avatar-et">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 11. Sir Qurban -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="et" data-name="Sir Qurban" data-subject="ET-115 ET-242 ET-364 Principles Machines Electronics">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-et">
                                    SQ
                                </div>
                                <div>
                                    <span class="badge bg-warning text-dark rounded-pill px-2.5 py-0.5 small fw-semibold">Electrical Dept</span>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Sir Qurban</h5>
                                    <small class="text-secondary d-block">Senior Instructor (Power Machines)</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-warning me-1"></i> <strong>Qualification:</strong> B.Sc Electrical Engineering</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-warning me-1"></i> <strong>Employee ID:</strong> GPI-ET-202</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-warning me-1"></i> <strong>Office:</strong> Electrical Workshop Hall 1</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">ET-115: Principles of Elect</span>
                                    <span class="badge-subject">ET-242: Instruments</span>
                                    <span class="badge-subject">ET-364: Electronics</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Sir Qurban"
                                        data-dept="Electrical Technology (ET)"
                                        data-role="Senior Instructor (Power Systems &amp; Instruments)"
                                        data-qual="B.Sc Electrical Engineering"
                                        data-emp="GPI-ET-202"
                                        data-email="qurban@gpi.edu.pk"
                                        data-office="Electrical Workshop Hall 1"
                                        data-subjects="ET-115 (Principles of Electrical Engineering), ET-242 (Electrical Instruments &amp; Measurements), ET-364 (Digital &amp; Industrial Electronics)"
                                        data-schedule="Electrical-1st: Mon-Sat (Per 1) &bull; Electrical-2nd: Mon-Sat (Per 1) &bull; Electrical-3rd: Mon-Sat (Per 4)"
                                        data-initials="SQ"
                                        data-color="avatar-et">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 12. Sir Hadi -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="et" data-name="Sir Hadi" data-subject="ET-121 ET-263 ET-353 Drawing Utilization Telecom">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-et">
                                    SH
                                </div>
                                <div>
                                    <span class="badge bg-warning text-dark rounded-pill px-2.5 py-0.5 small fw-semibold">Electrical Dept</span>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Sir Hadi</h5>
                                    <small class="text-secondary d-block">Instructor (Circuits &amp; Wiring)</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-warning me-1"></i> <strong>Qualification:</strong> B.Tech Electrical Technology</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-warning me-1"></i> <strong>Employee ID:</strong> GPI-ET-203</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-warning me-1"></i> <strong>Office:</strong> Electrical Drawing Hall</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">ET-121: Basic Wiring</span>
                                    <span class="badge-subject">ET-263: Utilization</span>
                                    <span class="badge-subject">ET-353: Telecom &amp; HV</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Sir Hadi"
                                        data-dept="Electrical Technology (ET)"
                                        data-role="Instructor in Electrical Circuits, Wiring &amp; Utilization"
                                        data-qual="B.Tech Electrical / Electronics"
                                        data-emp="GPI-ET-203"
                                        data-email="hadi@gpi.edu.pk"
                                        data-office="Wiring Lab &amp; Drafting Hall"
                                        data-subjects="ET-121 (Basic Electrical Drawing &amp; Wiring), ET-263 (Utilization of Electrical Energy), ET-353 (Telecommunication &amp; High Voltage)"
                                        data-schedule="Electrical-1st: Mon-Sat (Per 2) &bull; Electrical-2nd: Mon-Sat (Per 5) &bull; Electrical-3rd: Mon-Sat (Per 3)"
                                        data-initials="SH"
                                        data-color="avatar-et">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 16. Sir Adnan -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="et" data-name="Sir Adnan" data-subject="Comp-122 Computer Applications Electrical Civil">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-et">
                                    SA
                                </div>
                                <div>
                                    <span class="badge bg-warning text-dark rounded-pill px-2.5 py-0.5 small fw-semibold">Electrical &amp; Civil</span>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Sir Adnan</h5>
                                    <small class="text-secondary d-block">Instructor in Computer Applications</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-warning me-1"></i> <strong>Qualification:</strong> BS Computer Science</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-warning me-1"></i> <strong>Employee ID:</strong> GPI-ET-207</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-warning me-1"></i> <strong>Office:</strong> IT Center Room 2</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">Comp-122 (Electrical 1st)</span>
                                    <span class="badge-subject">Comp-122 (Civil 1st)</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Sir Adnan"
                                        data-dept="Electrical &amp; Civil IT Studies"
                                        data-role="Instructor in Applied Computer Systems"
                                        data-qual="BS Computer Science"
                                        data-emp="GPI-ET-207"
                                        data-email="adnan@gpi.edu.pk"
                                        data-office="Computer Lab 3"
                                        data-subjects="Comp-122 (Computer Applications Software for 1st Year Engineers)"
                                        data-schedule="Electrical-1st: Mon-Sat (Period 5, 12:45 - 1:30 PM) &bull; Civil-1st: Mon-Sat (Period 5)"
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

                    <!-- 18. Jamil Hussain -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="ct" data-name="Jamil Hussain Sir Jamil" data-subject="CT-103 CT-131 CT-273 CT-203 CT-292 Civil Engineering Drawing Wood work shop Advance Construction Technique Public Health Engineering AutoCAD">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-ct overflow-hidden p-0 border border-2 border-success shadow-sm">
                                    <img src="{{ asset('images/faculty/jamil_avatar.jpg') }}?v=2" alt="Jamil Hussain" class="w-100 h-100 object-fit-cover" style="object-position: center top;">
                                </div>
                                <div>
                                    <span class="badge bg-success text-white rounded-pill px-2.5 py-0.5 small fw-semibold">Civil Dept</span>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Jamil Hussain</h5>
                                    <small class="text-secondary d-block">Instructor in Civil Engineering Technology</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-success me-1"></i> <strong>Qualification:</strong> B.Tech Civil Engineering Technology</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-success me-1"></i> <strong>Employee ID:</strong> GPI-CT-106</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-success me-1"></i> <strong>Office:</strong> Civil Engineering Technology Lab</div>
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
                                        data-dept="Civil Engineering Technology (CT)"
                                        data-role="Instructor in Civil Engineering Technology"
                                        data-qual="B.Tech Civil Engineering Technology"
                                        data-emp="GPI-CT-106"
                                        data-email="jamil.ct@gpi.edu.pk"
                                        data-office="Civil Engineering Technology Lab"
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

                    <!-- 19. Tahir Abbas (Sir Tahir) -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="ct" data-name="Tahir Abbas Sir Tahir" data-subject="CT-263 CT-313 CT-374 Engineer mechanic Advance Quantity Surveyor Concrete technology and RCC Design">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-ct overflow-hidden p-0 border border-2 border-success shadow-sm">
                                    <img src="{{ asset('images/faculty/tahir_avatar.jpg') }}?v=1" alt="Tahir Abbas" class="w-100 h-100 object-fit-cover" style="object-position: center top;">
                                </div>
                                <div>
                                    <span class="badge bg-success text-white rounded-pill px-2.5 py-0.5 small fw-semibold">Civil Dept</span>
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
                                        data-name="Tahir Abbas (Sir Tahir)"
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

                    <!-- 15. Mujahid Ali -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="ct" data-name="Mujahid Ali Sir Mujahid" data-subject="CT-124 CT-204 CT-333 Civil engineering surveying Advance surveying Transportation">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-ct overflow-hidden p-0 border border-2 border-success shadow-sm">
                                    <img src="{{ asset('images/faculty/mujahid_avatar.jpg') }}?v=2" alt="Mujahid Ali" class="w-100 h-100 object-fit-cover" style="object-position: center top;">
                                </div>
                                <div>
                                    <span class="badge bg-success text-white rounded-pill px-2.5 py-0.5 small fw-semibold">Civil Dept</span>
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

                    <!-- 20. Manzar Hussain Changezi -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="ct" data-name="Manzar Hussain Changezi Sir Manzar" data-subject="CT-324 CT-393 CT-212 Hydraulics Irrigation Soil Mechanics Foundation Engineering Health Safety Environment">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-ct overflow-hidden p-0 border border-2 border-success shadow-sm">
                                    <img src="{{ asset('images/faculty/manzar_avatar.jpg') }}?v=2" alt="Manzar Hussain Changezi" class="w-100 h-100 object-fit-cover" style="object-position: center top;">
                                </div>
                                <div>
                                    <span class="badge bg-success text-white rounded-pill px-2.5 py-0.5 small fw-semibold">Civil Dept</span>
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

                    <!-- 21. Khawaja Muhammad Aman -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="ct" data-name="Khawaja Muhammad Aman Sir Khawaja" data-subject="Civil-153 Civil-283 Civil-304 Civil Engineering Materials Building Construction Quantity Survey Construction Project Planning Management">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-ct overflow-hidden p-0 border border-2 border-success shadow-sm">
                                    <img src="{{ asset('images/faculty/khawaja_avatar.jpg') }}?v=3" alt="Khawaja Muhammad Aman" class="w-100 h-100 object-fit-cover" style="object-position: center top;">
                                </div>
                                <div>
                                    <span class="badge bg-success text-white rounded-pill px-2.5 py-0.5 small fw-semibold">Civil Dept</span>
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


                    {{-- ----------------------------------------------------
                         D. GENERAL TEACHERS & APPLIED SCIENCES
                         ---------------------------------------------------- --}}

                    <!-- 16. Mam Khanum -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="gen" data-name="Mam Khanum Miss Khanum" data-subject="Eng-112 English Technical Report Writing Communication Humanities">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-gen">
                                    MK
                                </div>
                                <div>
                                    <span class="badge bg-indigo text-white rounded-pill px-2.5 py-0.5 small fw-semibold" style="background-color: #6366f1;">General Dept</span>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Mam Khanum</h5>
                                    <small class="text-secondary d-block">Senior Instructor (English &amp; Comm)</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-indigo me-1"></i> <strong>Qualification:</strong> MA English Linguistics</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-indigo me-1"></i> <strong>Employee ID:</strong> GPI-GEN-403</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-indigo me-1"></i> <strong>Office:</strong> Language Lab, 1st Floor</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">Eng-112: Technical English</span>
                                    <span class="badge-subject">Communication Skills</span>
                                    <span class="badge-subject">CIT-101 / Phy-132</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Mam Khanum"
                                        data-dept="General Department (English &amp; Humanities)"
                                        data-role="Senior Instructor in English &amp; Technical Report Writing"
                                        data-qual="MA English Linguistics &amp; Literature"
                                        data-emp="GPI-GEN-403"
                                        data-email="khanum@gpi.edu.pk"
                                        data-office="Language Lab, 1st Floor"
                                        data-subjects="Eng-112 (English &amp; Technical Report Writing for 1st Year DAE CIT, ET &amp; CT)"
                                        data-schedule="Computer-1st: Mon-Sat (Per 4) &bull; Electrical-1st: Mon-Sat (Per 4) &bull; Civil-1st: Mon-Sat (Per 4)"
                                        data-initials="MK"
                                        data-color="avatar-gen">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 17. Sir Riaz -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="gen" data-name="Sir Riaz" data-subject="CIT-235 TTQ-111 GEN-111 GEN-301 Hardware Microprocessor General Computing">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-gen">
                                    SR
                                </div>
                                <div>
                                    <span class="badge bg-indigo text-white rounded-pill px-2.5 py-0.5 small fw-semibold" style="background-color: #6366f1;">General Dept</span>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Sir Riaz</h5>
                                    <small class="text-secondary d-block">Instructor in Hardware &amp; General Computing</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-indigo me-1"></i> <strong>Qualification:</strong> BS Computer Engineering</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-indigo me-1"></i> <strong>Employee ID:</strong> GPI-GEN-408</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-indigo me-1"></i> <strong>Office:</strong> Hardware &amp; Maintenance Lab</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">CIT-235: Hardware Arch</span>
                                    <span class="badge-subject">TTQ-111 / GEN-111</span>
                                    <span class="badge-subject">GEN-301 (Civil 3rd)</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Sir Riaz"
                                        data-dept="General Department (Computer Hardware &amp; General Computing)"
                                        data-role="Instructor in Computer Hardware &amp; Applied Technologies"
                                        data-qual="BS Computer Engineering"
                                        data-emp="GPI-GEN-408"
                                        data-email="riaz@gpi.edu.pk"
                                        data-office="Hardware &amp; Repair Lab, Ground Floor"
                                        data-subjects="CIT-235 (Computer Architecture &amp; Hardware Interfacing), TTQ-111, GEN-111, GEN-301"
                                        data-schedule="Computer-1st: Wed (Per 4), Thu (Per 5) &bull; Computer-2nd: Mon-Sat (Per 2) &bull; Civil-3rd: Tue (Per 4)"
                                        data-initials="SR"
                                        data-color="avatar-gen">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 18. Mam Arifa -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="gen" data-name="Mam Arifa" data-subject="CIT-244 CIT-334 Math-123 Graphic Design Networks Office Automation">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-gen">
                                    MA
                                </div>
                                <div>
                                    <span class="badge bg-indigo text-white rounded-pill px-2.5 py-0.5 small fw-semibold" style="background-color: #6366f1;">General Dept</span>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Mam Arifa</h5>
                                    <small class="text-secondary d-block">Instructor in Graphic Design &amp; Networks</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-indigo me-1"></i> <strong>Qualification:</strong> MS Information Security</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-indigo me-1"></i> <strong>Employee ID:</strong> GPI-GEN-407</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-indigo me-1"></i> <strong>Office:</strong> Cisco Networking Center &amp; Lab 1</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">CIT-244: Graphic Design</span>
                                    <span class="badge-subject">CIT-334: Networks</span>
                                    <span class="badge-subject">Math-123: Applied Math</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Mam Arifa"
                                        data-dept="General Department (Graphic Design &amp; Networks)"
                                        data-role="Instructor in Graphic Design, Office Automation &amp; Networks"
                                        data-qual="MS Information Security"
                                        data-emp="GPI-GEN-407"
                                        data-email="arifa@gpi.edu.pk"
                                        data-office="Cisco Networking Center, 1st Floor"
                                        data-subjects="CIT-244 (Graphic Design &amp; Office Automation), CIT-334 (Data Comm &amp; Networks), Math-123"
                                        data-schedule="Computer-1st: Wed (Per 5), Thu (Per 2), Sat (Per 2) &bull; Computer-2nd: Mon-Sat (Per 3) &bull; Computer-3rd: Mon-Sat (Per 1)"
                                        data-initials="MA"
                                        data-color="avatar-gen">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 19. Sir Zameer -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="gen" data-name="Sir Zameer Sir Zamir" data-subject="Ch-132 Applied Chemistry Material Sciences Engineering Materials">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-gen">
                                    SZ
                                </div>
                                <div>
                                    <span class="badge bg-indigo text-white rounded-pill px-2.5 py-0.5 small fw-semibold" style="background-color: #6366f1;">General Dept</span>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Sir Zameer</h5>
                                    <small class="text-secondary d-block">Instructor (Applied Chemistry &amp; Materials)</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-indigo me-1"></i> <strong>Qualification:</strong> M.Sc Chemistry</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-indigo me-1"></i> <strong>Employee ID:</strong> GPI-GEN-402</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-indigo me-1"></i> <strong>Office:</strong> Chemistry Testing Lab</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">Ch-132: Applied Chemistry</span>
                                    <span class="badge-subject">Engineering Material Science</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Sir Zameer"
                                        data-dept="General Department (Applied Chemistry &amp; Materials)"
                                        data-role="Instructor in Applied Chemistry &amp; Engineering Materials"
                                        data-qual="M.Sc Chemistry"
                                        data-emp="GPI-GEN-402"
                                        data-email="zamir@gpi.edu.pk"
                                        data-office="Chemistry Testing Lab, Science Block"
                                        data-subjects="Ch-132 (Applied Chemistry &amp; Engineering Materials for 1st Year DAE CIT, ET &amp; CT)"
                                        data-schedule="Computer-1st: Mon, Thu, Sat (Per 4) &bull; Electrical-1st: Mon-Sat (Per 4) &bull; Civil-1st: Mon-Sat (Per 4)"
                                        data-initials="SZ"
                                        data-color="avatar-gen">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 20. Sir Iqbal -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="gen" data-name="Sir Iqbal" data-subject="Math-123 Math-233 CIT-124 Applied Mathematics Calculus Algebra">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-gen">
                                    SI
                                </div>
                                <div>
                                    <span class="badge bg-indigo text-white rounded-pill px-2.5 py-0.5 small fw-semibold" style="background-color: #6366f1;">General Dept</span>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Sir Iqbal</h5>
                                    <small class="text-secondary d-block">Senior Instructor (Mathematics)</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-indigo me-1"></i> <strong>Qualification:</strong> M.Phil Applied Mathematics</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-indigo me-1"></i> <strong>Employee ID:</strong> GPI-GEN-401</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-indigo me-1"></i> <strong>Office:</strong> Science Block Room 1</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">Math-123 (Applied Math I)</span>
                                    <span class="badge-subject">Math-233 (Applied Math II)</span>
                                    <span class="badge-subject">CIT-124: Computing</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Sir Iqbal"
                                        data-dept="General Department (Applied Mathematics &amp; Sciences)"
                                        data-role="Senior Instructor in Applied Mathematics &amp; Calculus"
                                        data-qual="M.Phil Applied Mathematics (KIU)"
                                        data-emp="GPI-GEN-401"
                                        data-email="iqbal@gpi.edu.pk"
                                        data-office="Mathematics Center, Science Block"
                                        data-subjects="Math-123 (Calculus &amp; Analytical Geometry - 1st Year), Math-233 (Differential Equations - 2nd Year), CIT-124"
                                        data-schedule="Computer-1st: Tue (Per 3), Wed (Per 3), Fri (Per 1) &bull; Computer-2nd: Mon-Sat (Per 4) &bull; Electrical &amp; Civil Classes"
                                        data-initials="SI"
                                        data-color="avatar-gen">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 21. Sir Khurram -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="gen" data-name="Sir Khurram" data-subject="Gen-111 Mgt-211 Gen-311 Mgt-331 Eng-112 Islamiat Management">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-gen">
                                    SK
                                </div>
                                <div>
                                    <span class="badge bg-indigo text-white rounded-pill px-2.5 py-0.5 small fw-semibold" style="background-color: #6366f1;">General Dept</span>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Sir Khurram</h5>
                                    <small class="text-secondary d-block">Senior Instructor (General Studies &amp; Mgt)</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-indigo me-1"></i> <strong>Qualification:</strong> MBA / M.Sc Management</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-indigo me-1"></i> <strong>Employee ID:</strong> GPI-GEN-405</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-indigo me-1"></i> <strong>Office:</strong> Management Block Room 4</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">ENG-112 (CIT 1st)</span>
                                    <span class="badge-subject">Mgt-211 / MGM-221</span>
                                    <span class="badge-subject">Gen-311 / Mgt-331</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Sir Khurram"
                                        data-dept="General Department (General Studies &amp; Management)"
                                        data-role="Senior Instructor (General Studies &amp; Industrial Management)"
                                        data-qual="MBA / M.Sc Management Sciences"
                                        data-emp="GPI-GEN-405"
                                        data-email="khurram@gpi.edu.pk"
                                        data-office="Management Block Room 4, 1st Floor"
                                        data-subjects="ENG-112 (Technical English), Gen-111 (Islamiat &amp; Pak Studies), Mgt-211 (Industrial Management), Gen-311 (Human Relations)"
                                        data-schedule="Computer-1st: Mon, Tue, Wed, Thu &bull; Computer-2nd: Mon-Sat (Per 5) &bull; Computer-3rd: Mon-Sat (Per 4) &bull; Electrical &amp; Civil Classes"
                                        data-initials="SK"
                                        data-color="avatar-gen">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 22. Sir Saqlain -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="gen" data-name="Sir Saqlain" data-subject="Phy-122 Physics Applied Science Electrical Civil Engineering Mechanics">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-gen">
                                    SS
                                </div>
                                <div>
                                    <span class="badge bg-indigo text-white rounded-pill px-2.5 py-0.5 small fw-semibold" style="background-color: #6366f1;">General Dept</span>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Sir Saqlain</h5>
                                    <small class="text-secondary d-block">Instructor (Applied Physics)</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-indigo me-1"></i> <strong>Qualification:</strong> M.Sc Applied Physics</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-indigo me-1"></i> <strong>Employee ID:</strong> GPI-GEN-404</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-indigo me-1"></i> <strong>Office:</strong> Physics Lab, Science Block</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">Phy-122: Applied Physics</span>
                                    <span class="badge-subject">Engineering Mechanics</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Sir Saqlain"
                                        data-dept="General Department (Applied Physics &amp; Sciences)"
                                        data-role="Instructor in Applied Physics for Engineers"
                                        data-qual="M.Sc Applied Physics"
                                        data-emp="GPI-GEN-404"
                                        data-email="saqlain@gpi.edu.pk"
                                        data-office="Physics Lab, Science Block"
                                        data-subjects="Phy-122 (Applied Physics for Electrical &amp; Civil 1st Year)"
                                        data-schedule="Electrical-1st: Mon-Sat (Per 3) &bull; Civil-1st: Mon-Sat (Per 3, 10:50 - 11:35 AM)"
                                        data-initials="SS"
                                        data-color="avatar-gen">
                                    View Profile <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 23. Miss Batool -->
                    <div class="col-md-6 col-lg-4 faculty-item" data-dept="gen" data-name="Miss Batool" data-subject="CIT-103 Phy-132 CIT-314 Physics Web Development Computing">
                        <div class="faculty-card p-4 shadow-xs">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="teacher-avatar-box avatar-gen">
                                    MB
                                </div>
                                <div>
                                    <span class="badge bg-indigo text-white rounded-pill px-2.5 py-0.5 small fw-semibold" style="background-color: #6366f1;">General Dept</span>
                                    <h5 class="fw-bold text-navy mb-0 mt-1">Miss Batool</h5>
                                    <small class="text-secondary d-block">Instructor in Computing &amp; Physics</small>
                                </div>
                            </div>
                            <div class="mb-3 small">
                                <div class="text-muted mb-1"><i class="bi bi-mortarboard text-indigo me-1"></i> <strong>Qualification:</strong> M.Sc Physics / BS CS</div>
                                <div class="text-muted mb-1"><i class="bi bi-person-badge text-indigo me-1"></i> <strong>Employee ID:</strong> GPI-GEN-406</div>
                                <div class="text-muted"><i class="bi bi-geo-alt text-indigo me-1"></i> <strong>Office:</strong> Science Lab &amp; Room 3</div>
                            </div>
                            <div class="mb-3">
                                <small class="fw-bold text-navy d-block mb-1">Assigned Subjects (Timetable):</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge-subject">CIT-103: Computing</span>
                                    <span class="badge-subject">Phy-132: Applied Physics</span>
                                    <span class="badge-subject">CIT-314: Web Dev</span>
                                </div>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold"><i class="bi bi-circle-fill fs-6 me-1"></i> Active Faculty</small>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold view-profile-btn"
                                        data-name="Miss Batool"
                                        data-dept="General Department (Computing &amp; Applied Physics)"
                                        data-role="Instructor in Applied Physics &amp; Web Technologies"
                                        data-qual="M.Sc Applied Physics / BS CS"
                                        data-emp="GPI-GEN-406"
                                        data-email="batool@gpi.edu.pk"
                                        data-office="Science Lab, Ground Floor"
                                        data-subjects="CIT-103 (Basic Electronics/Computing - 1st Year), Phy-132, CIT-314 (Web Development - 3rd Year)"
                                        data-schedule="Computer-1st: Mon (Per 3), Tue (Per 4), Fri (Per 3) &bull; Computer-3rd: Mon-Sat (Period 2, 10:05 - 10:50 AM)"
                                        data-initials="MB"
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
                            <div class="p-3 bg-white rounded-3 border">
                                <small class="text-muted d-block mb-1"><i class="bi bi-mortarboard text-primary me-1"></i> Academic Qualification</small>
                                <strong class="text-navy" id="modalTeacherQual">-</strong>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-white rounded-3 border">
                                <small class="text-muted d-block mb-1"><i class="bi bi-person-badge text-primary me-1"></i> Employee ID</small>
                                <strong class="text-navy" id="modalTeacherEmp">-</strong>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-white rounded-3 border">
                                <small class="text-muted d-block mb-1"><i class="bi bi-envelope text-primary me-1"></i> Official Email</small>
                                <strong class="text-navy" id="modalTeacherEmail">-</strong>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-white rounded-3 border">
                                <small class="text-muted d-block mb-1"><i class="bi bi-geo-alt text-primary me-1"></i> Office / Faculty Room</small>
                                <strong class="text-navy" id="modalTeacherOffice">-</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Assigned Courses & Syllabus -->
                    <div class="card border rounded-4 p-3 bg-white mb-3 shadow-2xs">
                        <h6 class="fw-bold text-navy mb-2"><i class="bi bi-journal-check text-primary me-2"></i>Assigned Subjects &amp; Curriculum</h6>
                        <p class="text-secondary small mb-0" id="modalTeacherSubjects">-</p>
                    </div>

                    <!-- Weekly Timetable Schedule -->
                    <div class="card border rounded-4 p-3 bg-white shadow-2xs">
                        <h6 class="fw-bold text-navy mb-2"><i class="bi bi-clock-history text-primary me-2"></i>Weekly Teaching Schedule (Days &amp; Periods)</h6>
                        <p class="text-secondary small mb-0" id="modalTeacherSchedule">-</p>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer border-0 bg-white p-3 d-flex justify-content-between">
                    <small class="text-muted"><i class="bi bi-shield-check text-success me-1"></i> Verified GPI Gilgit Faculty</small>
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer Section --}}
    @include('sections.footer')

    {{-- Interactive Modals (Timetable, Date Sheet, Events, Support, Video, Notices, FAQs) --}}
    @include('sections.modals')

    <!-- Interactive Filtering & Profile Modal Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Department Filter Buttons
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

            // 2. Real-Time Search Bar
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

            // 3. View Full Profile Modal Populate
            const viewProfileBtns = document.querySelectorAll('.view-profile-btn');
            const modalEl = document.getElementById('teacherProfileModal');
            const bsModal = new bootstrap.Modal(modalEl);

            viewProfileBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    document.getElementById('modalTeacherName').textContent = this.getAttribute('data-name');
                    document.getElementById('modalTeacherBadge').textContent = this.getAttribute('data-dept');
                    document.getElementById('modalTeacherRole').textContent = this.getAttribute('data-role');
                    document.getElementById('modalTeacherQual').textContent = this.getAttribute('data-qual');
                    document.getElementById('modalTeacherEmp').textContent = this.getAttribute('data-emp');
                    document.getElementById('modalTeacherEmail').textContent = this.getAttribute('data-email');
                    document.getElementById('modalTeacherOffice').textContent = this.getAttribute('data-office');
                    document.getElementById('modalTeacherSubjects').textContent = this.getAttribute('data-subjects');
                    document.getElementById('modalTeacherSchedule').textContent = this.getAttribute('data-schedule');

                    const photo = this.getAttribute('data-photo');
                    const avatarBox = document.getElementById('modalTeacherAvatar');
                    const noticeEl = document.getElementById('modalPhotoNotice');
                    if (photo) {
                        avatarBox.className = 'teacher-avatar-box border-2 border-white overflow-hidden p-0';
                        avatarBox.innerHTML = '<img src="' + photo + '" alt="Teacher Photo" class="w-100 h-100 object-fit-cover" style="object-position: center top;">';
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

                    bsModal.show();
                });
            });
        });
    </script>
</body>
</html>
