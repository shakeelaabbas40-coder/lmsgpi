<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $department->name }} - Government Polytechnic Institute, Gilgit">
    <title>{{ $department->name }} - GPI LMS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script>(function(){document.documentElement.setAttribute('data-bs-theme',localStorage.getItem('gpi-theme')||'light');})();</script>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    @endif
    <link rel="stylesheet" href="{{ asset('css/gpi.css') }}?v={{ filemtime(public_path('css/gpi.css')) }}">
</head>
<body class="gpi-body d-flex flex-column min-vh-100">
    @include('sections.navbar')

    @php
        $theme = $department->colorTheme();
        $btnTextClass = $theme === 'warning' ? 'text-dark' : 'text-white';
    @endphp

    <main class="flex-grow-1">
        <!-- Department Hero Banner -->
        <section class="py-5 bg-navy text-white position-relative overflow-hidden">
            <div class="container-xl py-2">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white-50 text-decoration-none"><i class="bi bi-house-door me-1"></i> Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('departments.index') }}" class="text-white-50 text-decoration-none">Departments</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">{{ $department->code }}</li>
                    </ol>
                </nav>

                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <span class="badge bg-{{ $theme }} {{ $btnTextClass }} rounded-pill px-3 py-1-5 fw-semibold mb-3">
                            <i class="bi {{ $department->iconClass() }} me-1"></i> {{ $department->code }} Department &bull; {{ $department->duration_years }}-Year DAE
                        </span>
                        <h1 class="display-5 fw-bold text-white mb-3">{{ $department->name }}</h1>
                        <p class="lead text-white-50 mb-4">
                            {{ $department->description }}
                        </p>

                        <div class="row g-3 mb-4">
                            <div class="col-4">
                                <div class="p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-10">
                                    <h3 class="fw-bold text-white mb-0">{{ $totalStudents }}</h3>
                                    <small class="text-white-50">Students</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-10">
                                    <h3 class="fw-bold text-white mb-0">{{ $totalTeachers }}</h3>
                                    <small class="text-white-50">Faculty</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-10">
                                    <h3 class="fw-bold text-white mb-0">{{ $totalSubjects }}</h3>
                                    <small class="text-white-50">Subjects</small>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="#academic-years" class="btn btn-{{ $theme }} {{ $btnTextClass }} rounded-pill px-4 py-2 fw-semibold shadow-sm">
                                <i class="bi bi-calendar3-week me-1"></i> Select Academic Year
                            </a>
                            <a href="{{ route('departments.index') }}" class="btn btn-outline-light rounded-pill px-4 py-2 fw-semibold">
                                <i class="bi bi-arrow-left me-1"></i> All Departments
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="rounded-4 overflow-hidden shadow-lg border border-white border-opacity-10 bg-white bg-opacity-10 p-2">
                            <img src="{{ asset($department->heroVisualPath()) }}" alt="{{ $department->name }}" class="img-fluid w-100 rounded-3 object-fit-cover" style="max-height: 310px;">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3 Academic Year Cards Section -->
        <section id="academic-years" class="py-5 bg-light-subtle">
            <div class="container-xl py-3">
                <div class="text-center mb-5">
                    <span class="badge bg-{{ $theme }}-subtle text-{{ $theme === 'warning' ? 'dark' : $theme }} rounded-pill px-3 py-1-5 fw-semibold mb-2">
                        Step 2: Select Academic Year
                    </span>
                    <h2 class="fw-bold text-navy section-title mb-2">{{ $department->name }} — Academic Years</h2>
                    <p class="text-secondary mb-0" style="max-width: 620px; margin: 0 auto;">
                        Choose an academic year below to open its dedicated dashboard containing Students, Teachers, Subjects, Attendance, Assignments, Results, Timetable, and Notices.
                    </p>
                </div>

                <div class="row g-4 justify-content-center">
                    @foreach($yearsWithStats as $item)
                        @php
                            $yearModel = $item['model'];
                            $isLockedYear = $studentYear && $studentYear !== $yearModel->name;
                            $isStudentOwnYear = $studentYear && $studentYear === $yearModel->name;
                        @endphp
                        <div class="col-md-6 col-lg-4">
                            <div class="card department-card h-100 border rounded-4 p-4 shadow-xs transition-hover d-flex flex-column {{ $isStudentOwnYear ? 'border-' . $theme . ' border-2' : '' }}">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="badge bg-{{ $theme }} {{ $btnTextClass }} rounded-pill px-3 py-1 fw-semibold">
                                        {{ $yearModel->name }}
                                    </span>
                                    @if($isStudentOwnYear)
                                        <span class="badge bg-success-subtle text-success rounded-pill px-2 py-0-5 small fw-semibold">
                                            <i class="bi bi-check-circle-fill me-1"></i> Your Class
                                        </span>
                                    @elseif($isLockedYear)
                                        <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2 py-0-5 small">
                                            <i class="bi bi-lock-fill me-1"></i> Locked
                                        </span>
                                    @else
                                        <span class="text-muted small fw-medium">{{ $yearModel->stage_label }}</span>
                                    @endif
                                </div>

                                <h3 class="fw-bold text-navy mb-2">{{ $department->code }} {{ $yearModel->name }}</h3>
                                <p class="text-secondary small mb-3 leading-relaxed">
                                    {{ $yearModel->description ?: "Curriculum, attendance, assignments, timetable, and exam results for {$department->code} {$yearModel->name}." }}
                                </p>

                                <!-- Year Stats -->
                                <div class="row g-2 mb-3 small text-center">
                                    <div class="col-4">
                                        <div class="p-2 rounded-3 bg-light border">
                                            <strong class="d-block text-navy">{{ $item['students_count'] }}</strong>
                                            <span class="text-muted" style="font-size: 0.72rem;">Students</span>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="p-2 rounded-3 bg-light border">
                                            <strong class="d-block text-navy">{{ $item['subjects_count'] }}</strong>
                                            <span class="text-muted" style="font-size: 0.72rem;">Subjects</span>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="p-2 rounded-3 bg-light border">
                                            <strong class="d-block text-navy">{{ $item['assignments_count'] }}</strong>
                                            <span class="text-muted" style="font-size: 0.72rem;">Tasks</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Core Subjects Preview from DB -->
                                <div class="mb-4">
                                    <small class="fw-bold text-navy d-block mb-2">
                                        <i class="bi bi-book text-{{ $theme }} me-1"></i> Subjects ({{ $item['subjects_count'] }}):
                                    </small>
                                    <ul class="list-unstyled small text-secondary mb-0">
                                        @forelse($item['subjects']->take(4) as $subj)
                                            <li class="mb-1 d-flex align-items-start gap-1">
                                                <i class="bi bi-check2 text-{{ $theme }} mt-1"></i>
                                                <span><strong>{{ $subj->code }}:</strong> {{ $subj->name }}</span>
                                            </li>
                                        @empty
                                            <li class="text-muted">Subjects will appear here once added by Admin.</li>
                                        @endforelse
                                    </ul>
                                </div>

                                <div class="mt-auto pt-3 border-top">
                                    @if($isLockedYear)
                                        <span class="btn btn-outline-secondary w-100 rounded-pill py-2 fw-semibold disabled">
                                            <i class="bi bi-shield-lock me-1"></i> Restricted to {{ $studentYear }}
                                        </span>
                                    @else
                                        <a href="{{ route('departments.year', [$department->code, $yearModel->slug]) }}" class="btn btn-{{ $theme }} {{ $btnTextClass }} w-100 rounded-pill py-2 fw-semibold d-flex align-items-center justify-content-center shadow-xs">
                                            <span>Open {{ $yearModel->name }} Dashboard</span>
                                            <i class="bi bi-arrow-right ms-2"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    @include('sections.footer')
    @include('sections.modals')
</body>
</html>
