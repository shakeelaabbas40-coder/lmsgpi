<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LMS Tutorials &amp; Guides - GPI LMS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script>(function(){document.documentElement.setAttribute('data-bs-theme',localStorage.getItem('gpi-theme')||'light');})();</script>
    <link rel="stylesheet" href="{{ asset('css/gpi.css') }}?v={{ filemtime(public_path('css/gpi.css')) }}">
</head>
<body class="gpi-body d-flex flex-column min-vh-100">
    @include('sections.navbar')

    <main class="gpi-portal-canvas flex-grow-1 py-5">
        <div class="container-xl position-relative z-1">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div>
                    <h2 class="fw-bold text-navy mb-0">GPI LMS Tutorials &amp; User Guides</h2>
                    <small class="text-secondary">Step-by-step instructions for Students, Faculty, Parents, and Administrators.</small>
                </div>
                <a href="{{ url('/') }}" class="btn btn-outline-primary rounded-pill px-3 btn-sm fw-semibold"><i class="bi bi-arrow-left me-1"></i> Back to Home</a>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border rounded-4 p-4 bg-white shadow-sm h-100">
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 align-self-start mb-2">Student Guide</span>
                        <h5 class="fw-bold text-navy mb-2">1. How Students Sign In With Registration No</h5>
                        <p class="small text-secondary mb-0">Open <strong>Student Login</strong>, enter your department-issued Registration Number (e.g. <code>2023-gpi-IT0001</code>, <code>2023-gpi-CV0001</code>, or <code>2023-gpi-ET0001</code>) and password. Inside <code>/home</code>, submit assignments, view attendance %, and print examination transcripts.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border rounded-4 p-4 bg-white shadow-sm h-100">
                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 align-self-start mb-2">Faculty Guide</span>
                        <h5 class="fw-bold text-navy mb-2">2. Marking Attendance, Marks &amp; Certifications</h5>
                        <p class="small text-secondary mb-0">Teachers sign in with Employee ID or Email to mark attendance, record exam marks, publish/grade assignments, edit their public profile, and upload verified certifications visible on <a href="{{ route('faculty') }}">/faculty</a>.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border rounded-4 p-4 bg-white shadow-sm h-100">
                        <span class="badge bg-warning-subtle text-dark rounded-pill px-3 py-1 align-self-start mb-2">Online Services</span>
                        <h5 class="fw-bold text-navy mb-2">3. Generating Fee Challans &amp; Admit Cards</h5>
                        <p class="small text-secondary mb-0">Use <a href="{{ route('portal.challan') }}">Generate Fee Challan</a> to print admission, semester, or exam fee slips, and <a href="{{ route('portal.admit') }}">Print Admit Card</a> with your Registration Number prior to DAE board exams.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border rounded-4 p-4 bg-white shadow-sm h-100">
                        <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1 align-self-start mb-2">Admin Guide</span>
                        <h5 class="fw-bold text-navy mb-2">4. Managing Departments, Students &amp; Complaints</h5>
                        <p class="small text-secondary mb-0">Administrators sign in at <code>/login</code> to access <code>/admin</code> — create departments, generate student Registration Numbers automatically, manage teachers/timetables, and resolve student complaints.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('sections.footer')
    @include('sections.modals')
</body>
</html>
