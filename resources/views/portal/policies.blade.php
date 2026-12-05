<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Academic Policies - GPI LMS</title>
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
                    <h2 class="fw-bold text-navy mb-0">GPI Academic &amp; Portal Policies</h2>
                    <small class="text-secondary">Official guidelines for Government Polytechnic Institute, Gilgit.</small>
                </div>
                <a href="{{ url('/') }}" class="btn btn-outline-primary rounded-pill px-3 btn-sm fw-semibold"><i class="bi bi-arrow-left me-1"></i> Back to Home</a>
            </div>

            <div class="card border rounded-4 p-4 bg-white shadow-sm d-flex flex-column gap-3">
                <div>
                    <h6 class="fw-bold text-navy">1. Minimum 75% Attendance Policy</h6>
                    <p class="small text-secondary mb-0">All DAE students across CIT, Electrical, and Civil Technologies must maintain at least 75% attendance in both theory and practical classes to sit in annual board examinations.</p>
                </div>
                <hr class="my-1">
                <div>
                    <h6 class="fw-bold text-navy">2. Department &amp; Year Access Isolation</h6>
                    <p class="small text-secondary mb-0">Student and Parent accounts are restricted strictly to their assigned technology and academic year (`1st Year`, `2nd Year`, `3rd Year`) to safeguard academic privacy.</p>
                </div>
                <hr class="my-1">
                <div>
                    <h6 class="fw-bold text-navy">3. Portal Account Security</h6>
                    <p class="small text-secondary mb-0">All portal logins are audited. Do not share your Registration Number password or attempt unauthorized modifications.</p>
                </div>
            </div>
        </div>
    </main>

    @include('sections.footer')
    @include('sections.modals')
</body>
</html>
