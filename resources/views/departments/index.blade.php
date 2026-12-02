<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Departments - Government Polytechnic Institute, Gilgit LMS">
    <title>Departments - GPI LMS</title>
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

    <main class="flex-grow-1">
        <!-- Header Banner -->
        <section class="py-5 bg-navy text-white position-relative overflow-hidden">
            <div class="container-xl py-2 position-relative z-1">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white-50 text-decoration-none"><i class="bi bi-house-door me-1"></i> Home</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">Departments</li>
                    </ol>
                </nav>

                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                    <div>
                        <span class="badge bg-primary rounded-pill px-3 py-1-5 fw-semibold mb-2">
                            <i class="bi bi-mortarboard-fill me-1"></i> 3-Year Diploma of Associate Engineer (DAE)
                        </span>
                        <h1 class="fw-bold text-white mb-2">Academic Departments &amp; Technologies</h1>
                        <p class="text-white-50 mb-0" style="max-width: 650px;">
                            Select a department to explore its 1st Year, 2nd Year, and 3rd Year academic dashboards, subjects, attendance, assignments, timetables, and notices.
                        </p>
                    </div>

                    @auth
                        @if(Auth::user()->isAdmin())
                            <div>
                                <a href="{{ route('admin.departments.index') }}" class="btn btn-warning text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                                    <i class="bi bi-gear-fill me-1"></i> Manage Departments &amp; Reports
                                </a>
                            </div>
                        @elseif($userDepartmentId)
                            @php $myDept = $departments->firstWhere('id', $userDepartmentId); @endphp
                            @if($myDept)
                                <div>
                                    <a href="{{ route('departments.show', $myDept->code) }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm">
                                        <i class="bi bi-arrow-right-circle me-1"></i> Open My {{ $myDept->code }} Department
                                    </a>
                                </div>
                            @endif
                        @endif
                    @endauth
                </div>
            </div>
        </section>

        <!-- Dynamic Department Cards Grid -->
        <section class="py-5 bg-light-subtle">
            <div class="container-xl py-3">
                <div class="row g-4 justify-content-center">
                    @forelse($departments as $dept)
                        @php
                            $theme = $dept->colorTheme();
                            $isLockedForUser = $userDepartmentId && (int) $userDepartmentId !== (int) $dept->id;
                            $isUsersDept = $userDepartmentId && (int) $userDepartmentId === (int) $dept->id;
                            $btnTextClass = $theme === 'warning' ? 'text-dark' : 'text-white';
                        @endphp
                        <div class="col-md-6 col-lg-4">
                            <div class="card department-card h-100 border rounded-4 p-4 shadow-xs transition-hover d-flex flex-column {{ $isUsersDept ? 'border-' . $theme . ' border-2' : '' }}">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="dept-icon-box bg-{{ $theme }}-subtle text-{{ $theme }} rounded-4 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                                        <i class="bi {{ $dept->iconClass() }} fs-2"></i>
                                    </div>
                                    <div class="d-flex flex-column align-items-end gap-1">
                                        <span class="badge bg-{{ $theme }} {{ $btnTextClass }} rounded-pill px-3 py-1 small fw-semibold">
                                            {{ $dept->code }} &bull; {{ $dept->duration_years }} Years
                                        </span>
                                        @if($isUsersDept)
                                            <span class="badge bg-success-subtle text-success rounded-pill px-2 py-0-5 small fw-semibold">
                                                <i class="bi bi-check-circle-fill me-1"></i> Your Department
                                            </span>
                                        @elseif($isLockedForUser)
                                            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2 py-0-5 small">
                                                <i class="bi bi-lock-fill me-1"></i> Restricted
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <h4 class="fw-bold text-navy mb-2">{{ $dept->name }}</h4>
                                <p class="text-secondary small mb-4 leading-relaxed">
                                    {{ $dept->description ?: 'Comprehensive 3-year technical diploma curriculum with practical lab training.' }}
                                </p>

                                <!-- Live Database Stats -->
                                <div class="row g-2 mb-4 small">
                                    <div class="col-6">
                                        <div class="p-2 rounded-3 bg-light border text-center">
                                            <strong class="d-block text-navy fs-6">{{ $dept->academic_years_count }}</strong>
                                            <span class="text-muted">Academic Years</span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-2 rounded-3 bg-light border text-center">
                                            <strong class="d-block text-navy fs-6">{{ $dept->subjects_count }}</strong>
                                            <span class="text-muted">Subjects</span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-2 rounded-3 bg-light border text-center">
                                            <strong class="d-block text-navy fs-6">{{ $dept->students_count }}</strong>
                                            <span class="text-muted">Students</span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-2 rounded-3 bg-light border text-center">
                                            <strong class="d-block text-navy fs-6">{{ $dept->teachers_count }}</strong>
                                            <span class="text-muted">Teachers</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-auto pt-3 border-top">
                                    @if($isLockedForUser)
                                        <span class="btn btn-outline-secondary w-100 rounded-pill py-2 fw-semibold disabled" aria-disabled="true">
                                            <i class="bi bi-shield-lock me-1"></i> Department Isolated
                                        </span>
                                    @else
                                        <a href="{{ route('departments.show', $dept->code) }}" class="btn btn-{{ $theme }} {{ $btnTextClass }} w-100 rounded-pill py-2 fw-semibold d-flex align-items-center justify-content-center shadow-xs">
                                            <span>View Department</span>
                                            <i class="bi bi-arrow-right ms-2"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <p class="text-secondary">No active departments found in the database.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </main>

    @include('sections.footer')
    @include('sections.modals')
</body>
</html>
