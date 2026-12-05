<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact Us - GPI LMS | Government Polytechnic Institute, Gilgit</title>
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
                <h2 class="fw-bold text-navy mb-0">Contact Us</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                    </ol>
                </nav>
            </div>

            <div class="row g-4">
                <!-- Card 1: Contact Information -->
                <div class="col-lg-4">
                    <div class="card border rounded-4 p-4 bg-white shadow-sm h-100">
                        <h5 class="fw-bold text-navy mb-1"><i class="bi bi-headset text-primary me-2"></i>Contact Information</h5>
                        <small class="text-success fw-semibold d-block mb-3 pb-2 border-bottom">For inquiries contact concerned office</small>
                        <p class="small text-secondary mb-3">
                            <strong>Note:</strong> For registration, admission, or portal password reset, contact the GPI Admin Office or submit an online complaint using your Registration Number.
                        </p>
                        <h6 class="fw-bold text-navy small mb-2">Application Specific Support</h6>
                        <ul class="list-unstyled small text-secondary d-flex flex-column gap-1 mb-4">
                            <li><strong>Email:</strong> lms.support@gpi.edu.pk</li>
                            <li><strong>Phone:</strong> 05811-922317</li>
                            <li><strong>Campus:</strong> Government Polytechnic Institute, Gilgit</li>
                        </ul>
                        <div class="mt-auto">
                            <a href="{{ url('/') }}" class="btn btn-success rounded-pill px-4 fw-semibold">
                                <i class="bi bi-house-door me-1"></i> Back to home
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Students Access Guide -->
                <div class="col-lg-4">
                    <div class="card border rounded-4 p-4 bg-white shadow-sm h-100">
                        <h5 class="fw-bold text-navy mb-1"><i class="bi bi-mortarboard-fill text-primary me-2"></i>Students</h5>
                        <small class="text-success fw-semibold d-block mb-3 pb-2 border-bottom">System access guide</small>
                        <p class="small text-secondary mb-2">Follow these steps when accessing the student portal:</p>
                        <ol class="small text-secondary ps-3 d-flex flex-column gap-2 mb-4">
                            <li>Use your official Registration Number (e.g. <code>2023-gpi-IT0001</code> or <code>2023-gpi-CV0001</code>) and password to sign in.</li>
                            <li>Do not share your password or modify content belonging to other students.</li>
                            <li>On shared lab computers, always log out or use Private/Incognito browsing (<code>Ctrl+Shift+N</code>).</li>
                        </ol>
                        <div class="mt-auto">
                            <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-4 fw-semibold">
                                Login Now <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Faculty Access Guide -->
                <div class="col-lg-4">
                    <div class="card border rounded-4 p-4 bg-white shadow-sm h-100">
                        <h5 class="fw-bold text-navy mb-1"><i class="bi bi-person-workspace text-danger me-2"></i>Faculty</h5>
                        <small class="text-success fw-semibold d-block mb-3 pb-2 border-bottom">System access guide</small>
                        <p class="small text-secondary mb-2">Faculty &amp; Instructors can manage classes directly:</p>
                        <ol class="small text-secondary ps-3 d-flex flex-column gap-2 mb-4">
                            <li>Sign in with your GPI Employee ID (e.g. <code>GPI-ET-2</code>) or faculty email address.</li>
                            <li>Mark daily attendance, enter examination marks, publish assignments, and upload certifications.</li>
                            <li>Keep your public faculty profile and office hours updated for students.</li>
                        </ol>
                        <div class="mt-auto">
                            <a href="{{ route('login') }}" class="btn btn-primary rounded-pill px-4 fw-semibold">
                                Login Now <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('sections.footer')
    @include('sections.modals')
</body>
</html>
