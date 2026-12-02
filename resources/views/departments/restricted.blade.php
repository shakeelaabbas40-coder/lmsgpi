<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Department Access Restricted - GPI LMS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script>(function(){document.documentElement.setAttribute('data-bs-theme',localStorage.getItem('gpi-theme')||'light');})();</script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <link rel="stylesheet" href="{{ asset('css/gpi.css') }}?v={{ filemtime(public_path('css/gpi.css')) }}">
</head>
<body class="gpi-body d-flex flex-column min-vh-100">
    @include('sections.navbar')

    <main class="flex-grow-1 d-flex align-items-center py-5 bg-light-subtle">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="card border rounded-4 p-4 p-md-5 text-center shadow-sm">
                        <div class="bg-danger-subtle text-danger rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 72px; height: 72px;">
                            <i class="bi bi-shield-lock-fill fs-1"></i>
                        </div>
                        <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1 mx-auto mb-2 fw-semibold">
                            Department-Wise Isolation Active
                        </span>
                        <h3 class="fw-bold text-navy mb-2">Access Restricted</h3>
                        <p class="text-secondary mb-4">
                            {{ $reason }}
                        </p>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            @if($allowedDepartment && $allowedYear)
                                <a href="{{ route('departments.year', [$allowedDepartment->code, \Illuminate\Support\Str::slug($allowedYear)]) }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                                    <i class="bi bi-arrow-right-circle me-1"></i> Go to My {{ $allowedDepartment->code }} {{ $allowedYear }} Dashboard
                                </a>
                            @elseif($allowedDepartment)
                                <a href="{{ route('departments.show', $allowedDepartment->code) }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                                    <i class="bi bi-arrow-right-circle me-1"></i> Go to My {{ $allowedDepartment->code }} Department
                                </a>
                            @endif
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold">
                                <i class="bi bi-speedometer2 me-1"></i> My LMS Portal
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('sections.footer')
</body>
</html>
