<!-- ========================================================
     Main Learning Management System Portal Hub
     Refined Frosted-Glass Module Tiles over Real GPI Campus Aerial Photo
     ======================================================== -->
<section id="services" class="gpi-portal-canvas py-5 flex-grow-1 d-flex align-items-center">
    <div class="container-xl py-2 position-relative z-1">

        <!-- Centered Frosted Glass Header -->
        <div class="text-center mb-4 mb-lg-5">
            <div class="portal-hero-glass mx-auto">
                <h1 class="fw-bold text-navy h2 h1-lg mb-1">Learning Management System</h1>
                <p class="text-secondary small mb-3">
                    Access your academic portal, courses, and student services &mdash; <strong>Government Polytechnic Institute, Gilgit</strong>
                </p>
                <div class="d-flex justify-content-center flex-wrap gap-2">
                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold shadow-xs" data-bs-toggle="modal" data-bs-target="#videoModal">
                        <i class="bi bi-play-circle-fill me-1"></i> Campus Showcase Video
                    </button>
                    <a href="{{ route('portal.contact') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                        <i class="bi bi-info-circle me-1"></i> Access Guide &amp; Contact
                    </a>
                    @auth
                        <a href="{{ Auth::user()->isAdmin() ? route('admin.panel') : route('home') }}" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold shadow-xs">
                            <i class="bi bi-speedometer2 me-1"></i> Open My Portal
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- 12 GPI LMS Module Cards (3 Rows x 4 Columns) -->
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">

            <!-- 1. Faculty Login -->
            <div class="col">
                <a href="{{ Auth::check() && Auth::user()->isTeacher() ? route('home') : route('login') }}" class="portal-tile-card">
                    <div class="portal-tile-icon" style="background: linear-gradient(135deg, #2563eb, #1d4ed8);">
                        <i class="bi bi-person-badge-fill"></i>
                    </div>
                    <h5 class="portal-tile-title">Faculty Login</h5>
                    <p class="portal-tile-sub">Attendance, Marks &amp; Profile</p>
                </a>
            </div>

            <!-- 2. Student Login -->
            <div class="col">
                <a href="{{ Auth::check() && Auth::user()->isStudent() ? route('home') : route('login') }}" class="portal-tile-card">
                    <div class="portal-tile-icon" style="background: linear-gradient(135deg, #0284c7, #0369a1);">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <h5 class="portal-tile-title">Student Login</h5>
                    <p class="portal-tile-sub">Sign in with Reg No (2023-gpi-...)</p>
                </a>
            </div>

            <!-- 3. Print Admit Card -->
            <div class="col">
                <a href="{{ route('portal.admit') }}" class="portal-tile-card">
                    <div class="portal-tile-icon" style="background: linear-gradient(135deg, #6366f1, #4338ca);">
                        <i class="bi bi-card-heading"></i>
                    </div>
                    <h5 class="portal-tile-title">Print Admit Card</h5>
                    <p class="portal-tile-sub">Fetch Exam Slip by Reg No</p>
                </a>
            </div>

            <!-- 4. Admin Panel -->
            <div class="col">
                <a href="{{ Auth::check() && Auth::user()->isAdmin() ? route('admin.panel') : route('login') }}" class="portal-tile-card">
                    <div class="portal-tile-icon" style="background: linear-gradient(135deg, #0f172a, #1e3a8a);">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <h5 class="portal-tile-title">Admin Control Panel</h5>
                    <p class="portal-tile-sub">Depts, Students, Faculty &amp; Exams</p>
                </a>
            </div>

            <!-- 5. Generate Fee Challan -->
            <div class="col">
                <a href="{{ route('portal.challan') }}" class="portal-tile-card">
                    <div class="portal-tile-icon" style="background: linear-gradient(135deg, #d97706, #b45309);">
                        <i class="bi bi-receipt-cutoff"></i>
                    </div>
                    <h5 class="portal-tile-title">Generate Fee Challan</h5>
                    <p class="portal-tile-sub">Admission, Semester &amp; Exam Fees</p>
                </a>
            </div>

            <!-- 6. Parent Portal -->
            <div class="col">
                <a href="{{ Auth::check() && Auth::user()->isParent() ? route('home') : route('login') }}" class="portal-tile-card">
                    <div class="portal-tile-icon" style="background: linear-gradient(135deg, #0d9488, #0f766e);">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h5 class="portal-tile-title">Parent Portal</h5>
                    <p class="portal-tile-sub">Monitor Child Progress</p>
                </a>
            </div>

            <!-- 7. Student Complaint -->
            <div class="col">
                <a href="{{ route('portal.complaints') }}" class="portal-tile-card">
                    <div class="portal-tile-icon" style="background: linear-gradient(135deg, #e11d48, #be123c);">
                        <i class="bi bi-journal-text"></i>
                    </div>
                    <h5 class="portal-tile-title">Student Complaint</h5>
                    <p class="portal-tile-sub">Submit Academic / LMS Issue</p>
                </a>
            </div>

            <!-- 8. Track Complaint -->
            <div class="col">
                <a href="{{ route('portal.complaints') }}#track-complaint" class="portal-tile-card">
                    <div class="portal-tile-icon" style="background: linear-gradient(135deg, #0891b2, #0e7490);">
                        <i class="bi bi-search"></i>
                    </div>
                    <h5 class="portal-tile-title">Track Complaint</h5>
                    <p class="portal-tile-sub">Check Resolution via Code</p>
                </a>
            </div>

            <!-- 9. Departments (CIT, ET, CT) -->
            <div class="col">
                <a href="{{ route('departments.index') }}" class="portal-tile-card">
                    <div class="portal-tile-icon" style="background: linear-gradient(135deg, #059669, #047857);">
                        <i class="bi bi-building-fill"></i>
                    </div>
                    <h5 class="portal-tile-title">Departments &amp; Courses</h5>
                    <p class="portal-tile-sub">CIT, Electrical &amp; Civil (1st–3rd Yr)</p>
                </a>
            </div>

            <!-- 10. Faculty Directory -->
            <div class="col">
                <a href="{{ route('faculty') }}" class="portal-tile-card">
                    <div class="portal-tile-icon" style="background: linear-gradient(135deg, #4f46e5, #3730a3);">
                        <i class="bi bi-person-lines-fill"></i>
                    </div>
                    <h5 class="portal-tile-title">Faculty Directory</h5>
                    <p class="portal-tile-sub">Profiles, Subjects &amp; Credentials</p>
                </a>
            </div>

            <!-- 11. Timetable & Date Sheet -->
            <div class="col">
                <a href="#timetable" class="portal-tile-card" data-bs-toggle="modal" data-bs-target="#timetableModal">
                    <div class="portal-tile-icon" style="background: linear-gradient(135deg, #0284c7, #1d4ed8);">
                        <i class="bi bi-calendar3-week-fill"></i>
                    </div>
                    <h5 class="portal-tile-title">Class Timetable</h5>
                    <p class="portal-tile-sub">Weekly Class Schedules</p>
                </a>
            </div>

            <!-- 12. Official Notices -->
            <div class="col">
                <a href="#notices" class="portal-tile-card" data-bs-toggle="modal" data-bs-target="#noticesModal">
                    <div class="portal-tile-icon" style="background: linear-gradient(135deg, #ea580c, #c2410c);">
                        <i class="bi bi-bell-fill"></i>
                    </div>
                    <h5 class="portal-tile-title">College Notices</h5>
                    <p class="portal-tile-sub">Live Circulars &amp; Date Sheet</p>
                </a>
            </div>

        </div>
    </div>
</section>
