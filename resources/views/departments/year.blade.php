<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $department->name }} - {{ $academicYear->name }} Dashboard | GPI LMS">
    <title>{{ $department->code }} {{ $academicYear->name }} Dashboard - GPI LMS</title>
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
        $isStudent = Auth::check() && Auth::user()->isStudent();
    @endphp

    <main class="flex-grow-1 py-4 py-lg-5 bg-light-subtle">
        <div class="container-xl">

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-xs border-0 mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-xs border-0 mb-4" role="alert">
                    <ul class="mb-0 small">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Year Dashboard Header Banner -->
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden mb-4 bg-navy text-white">
                <div class="card-body p-4 p-md-5">
                    <nav aria-label="breadcrumb" class="mb-3">
                        <ol class="breadcrumb mb-0 small">
                            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white-50 text-decoration-none">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('departments.index') }}" class="text-white-50 text-decoration-none">Departments</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('departments.show', $department->code) }}" class="text-white-50 text-decoration-none">{{ $department->code }}</a></li>
                            <li class="breadcrumb-item text-white active">{{ $academicYear->name }}</li>
                        </ol>
                    </nav>

                    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                <span class="badge bg-{{ $theme }} {{ $btnTextClass }} rounded-pill px-3 py-1 fw-semibold">
                                    <i class="bi {{ $department->iconClass() }} me-1"></i> {{ $department->code }}
                                </span>
                                <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-1 fw-semibold">
                                    {{ $academicYear->name }} &bull; {{ $academicYear->stage_label }}
                                </span>
                            </div>
                            <h2 class="fw-bold text-white mb-1">{{ $department->name }} — {{ $academicYear->name }} Dashboard</h2>
                            <p class="text-white-50 mb-0 small">
                                {{ $academicYear->description ?: "Dedicated academic portal strictly scoped to {$department->name} ({$academicYear->name})." }}
                            </p>
                        </div>

                        <!-- Quick Switch Years (Hidden for students to preserve year isolation) -->
                        @if(!$isStudent)
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($allYearsInDept as $yr)
                                    <a href="{{ route('departments.year', [$department->code, $yr->slug]) }}"
                                       class="btn btn-sm rounded-pill px-3 fw-semibold {{ $yr->id === $academicYear->id ? 'btn-' . $theme . ' ' . $btnTextClass : 'btn-outline-light' }}">
                                        {{ $yr->name }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- 1. Overview Metric Cards -->
            <div class="row g-3 g-lg-4 mb-4">
                <div class="col-6 col-lg-3">
                    <div class="card border rounded-4 p-3 bg-white shadow-xs transition-hover">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary-subtle text-primary rounded-3 p-3 fs-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold text-navy mb-0 lh-1">{{ $totalStudents }}</h3>
                                <small class="text-secondary fw-medium">Total Students</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card border rounded-4 p-3 bg-white shadow-xs transition-hover">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-success-subtle text-success rounded-3 p-3 fs-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                <i class="bi bi-person-workspace"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold text-navy mb-0 lh-1">{{ $totalTeachers }}</h3>
                                <small class="text-secondary fw-medium">Total Teachers</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card border rounded-4 p-3 bg-white shadow-xs transition-hover">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-warning-subtle text-warning rounded-3 p-3 fs-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                <i class="bi bi-book-half"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold text-navy mb-0 lh-1">{{ $subjects->count() }}</h3>
                                <small class="text-secondary fw-medium">Subjects</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card border rounded-4 p-3 bg-white shadow-xs transition-hover">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-info-subtle text-info rounded-3 p-3 fs-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                <i class="bi bi-clipboard-check-fill"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold text-navy mb-0 lh-1">{{ $assignments->count() }}</h3>
                                <small class="text-secondary fw-medium">Assignments</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Academic Year Module Navigation Tabs -->
            <ul class="nav nav-pills custom-portal-tabs mb-4 gap-2 flex-nowrap overflow-x-auto pb-2" id="yearTabs" role="tablist">
                <li class="nav-item"><button class="nav-link active rounded-pill px-4 py-2 fw-semibold" data-bs-toggle="pill" data-bs-target="#tab-overview" type="button"><i class="bi bi-grid-fill me-1-5"></i> Overview</button></li>
                <li class="nav-item"><button class="nav-link rounded-pill px-4 py-2 fw-semibold" data-bs-toggle="pill" data-bs-target="#tab-subjects" type="button"><i class="bi bi-book me-1-5"></i> Subjects ({{ $subjects->count() }})</button></li>
                <li class="nav-item"><button class="nav-link rounded-pill px-4 py-2 fw-semibold" data-bs-toggle="pill" data-bs-target="#tab-teachers" type="button"><i class="bi bi-person-badge me-1-5"></i> Teachers ({{ $totalTeachers }})</button></li>
                <li class="nav-item"><button class="nav-link rounded-pill px-4 py-2 fw-semibold" data-bs-toggle="pill" data-bs-target="#tab-students" type="button"><i class="bi bi-people me-1-5"></i> Students ({{ $totalStudents }})</button></li>
                <li class="nav-item"><button class="nav-link rounded-pill px-4 py-2 fw-semibold" data-bs-toggle="pill" data-bs-target="#tab-attendance" type="button"><i class="bi bi-calendar-check me-1-5"></i> Attendance</button></li>
                <li class="nav-item"><button class="nav-link rounded-pill px-4 py-2 fw-semibold" data-bs-toggle="pill" data-bs-target="#tab-assignments" type="button"><i class="bi bi-clipboard-check me-1-5"></i> Assignments ({{ $assignments->count() }})</button></li>
                <li class="nav-item"><button class="nav-link rounded-pill px-4 py-2 fw-semibold" data-bs-toggle="pill" data-bs-target="#tab-results" type="button"><i class="bi bi-award me-1-5"></i> Results</button></li>
                <li class="nav-item"><button class="nav-link rounded-pill px-4 py-2 fw-semibold" data-bs-toggle="pill" data-bs-target="#tab-timetable" type="button"><i class="bi bi-clock-history me-1-5"></i> Timetable</button></li>
                <li class="nav-item"><button class="nav-link rounded-pill px-4 py-2 fw-semibold" data-bs-toggle="pill" data-bs-target="#tab-notices" type="button"><i class="bi bi-bell me-1-5"></i> Notices ({{ $notices->count() }})</button></li>
            </ul>

            <div class="tab-content" id="yearTabsContent">
                <!-- TAB 1: DASHBOARD OVERVIEW -->
                <div class="tab-pane fade show active" id="tab-overview" role="tabpanel">
                    <div class="row g-4">
                        <div class="col-lg-7">
                            <div class="card border rounded-4 p-4 bg-white shadow-xs h-100">
                                <h5 class="fw-bold text-navy mb-3"><i class="bi bi-journal-bookmark-fill text-primary me-2"></i>{{ $department->code }} {{ $academicYear->name }} — Curriculum Snapshot</h5>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0 small">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Code</th>
                                                <th>Subject Name</th>
                                                <th>Cr. Hrs</th>
                                                <th>Instructor</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($subjects as $sub)
                                                <tr>
                                                    <td><span class="badge bg-{{ $theme }}-subtle text-{{ $theme === 'warning' ? 'dark' : $theme }} fw-bold">{{ $sub->code }}</span></td>
                                                    <td class="fw-semibold text-navy">{{ $sub->name }}</td>
                                                    <td>{{ $sub->credit_hours }}</td>
                                                    <td class="text-secondary">{{ $sub->teachers->first()?->user?->name ?? 'Assigned Dept Faculty' }}</td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="4" class="text-center text-muted py-3">No subjects found for {{ $academicYear->name }}.</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="card border rounded-4 p-4 bg-white shadow-xs h-100">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="fw-bold text-navy mb-0"><i class="bi bi-bell-fill text-primary me-2"></i>Latest Notices</h5>
                                    <span class="badge bg-primary-subtle text-primary rounded-pill px-2-5 py-1">{{ $department->code }} &bull; {{ $academicYear->name }}</span>
                                </div>
                                <div class="d-flex flex-column gap-3">
                                    @forelse($notices->take(3) as $notice)
                                        <div class="p-3 rounded-3 bg-light border-start border-primary border-4">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <strong class="text-navy small">{{ $notice->title }}</strong>
                                                <small class="text-muted">{{ $notice->published_date?->format('M d') }}</small>
                                            </div>
                                            <p class="text-secondary small mb-0">{{ \Illuminate\Support\Str::limit($notice->content, 110) }}</p>
                                        </div>
                                    @empty
                                        <p class="text-muted small mb-0">No notices published for this class yet.</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: SUBJECTS -->
                <div class="tab-pane fade" id="tab-subjects" role="tabpanel">
                    <div class="card border rounded-4 p-4 bg-white shadow-xs">
                        <h5 class="fw-bold text-navy mb-3">{{ $department->code }} {{ $academicYear->name }} — Subjects &amp; Credit Hours</h5>
                        <div class="row g-3">
                            @forelse($subjects as $sub)
                                <div class="col-md-6 col-lg-4">
                                    <div class="card border rounded-4 p-3 bg-light h-100">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge bg-{{ $theme }} {{ $btnTextClass }} rounded-pill px-3 py-1">{{ $sub->code }}</span>
                                            <small class="text-muted fw-semibold">{{ $sub->credit_hours }} Cr. Hrs</small>
                                        </div>
                                        <h6 class="fw-bold text-navy mb-1">{{ $sub->name }}</h6>
                                        <p class="text-secondary small mb-2">{{ $sub->description ?: 'Core DAE theory & lab curriculum.' }}</p>
                                        <div class="mt-auto pt-2 border-top d-flex justify-content-between small text-muted">
                                            <span>Theory: {{ $sub->theory_marks }} | Lab: {{ $sub->practical_marks }}</span>
                                            <span class="text-primary fw-semibold">{{ $sub->teachers->first()?->user?->name ?? 'Faculty' }}</span>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-center py-4 text-muted">No subjects added yet.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- TAB 3: TEACHERS -->
                <div class="tab-pane fade" id="tab-teachers" role="tabpanel">
                    <div class="card border rounded-4 p-4 bg-white shadow-xs">
                        <h5 class="fw-bold text-navy mb-3">{{ $department->name }} — Faculty &amp; Instructors</h5>
                        <div class="row g-3">
                            @forelse($teachers as $teacher)
                                <div class="col-md-6 col-lg-4">
                                    <div class="card border rounded-4 p-3 bg-light h-100">
                                        <div class="d-flex align-items-center gap-3 mb-2">
                                            <div class="rounded-circle bg-{{ $theme }} {{ $btnTextClass }} d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 48px; height: 48px;">
                                                {{ strtoupper(substr($teacher->user->name ?? 'T', 0, 2)) }}
                                            </div>
                                            <div>
                                                <h6 class="fw-bold text-navy mb-0">{{ $teacher->user->name ?? 'Instructor' }}</h6>
                                                <small class="text-secondary d-block">{{ $teacher->designation }}</small>
                                            </div>
                                        </div>
                                        <small class="text-muted mb-1"><i class="bi bi-mortarboard me-1"></i>{{ $teacher->qualification }}</small>
                                        <small class="text-muted mb-2"><i class="bi bi-person-badge me-1"></i>{{ $teacher->employee_id }}</small>
                                        <div class="mt-auto pt-2 border-top d-flex flex-wrap gap-1">
                                            @forelse($teacher->subjects as $ts)
                                                <span class="badge bg-white text-dark border">{{ $ts->code }}</span>
                                            @empty
                                                <span class="badge bg-white text-secondary border">{{ $department->code }} Faculty</span>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-center py-4 text-muted">No teachers assigned to this department yet.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- TAB 4: STUDENTS -->
                <div class="tab-pane fade" id="tab-students" role="tabpanel">
                    <div class="card border rounded-4 p-4 bg-white shadow-xs">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold text-navy mb-0">{{ $department->code }} {{ $academicYear->name }} — Enrolled Students</h5>
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1">Total: {{ $totalStudents }}</span>
                        </div>
                        @if($visibleStudents->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Roll No</th>
                                            <th>Student Name</th>
                                            <th>Registration No</th>
                                            <th>Department &amp; Year</th>
                                            <th>Session</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($visibleStudents as $st)
                                            <tr>
                                                <td class="fw-bold text-primary">{{ $st->roll_number }}</td>
                                                <td class="fw-semibold text-navy">{{ $st->user->name ?? 'Student' }}</td>
                                                <td><code>{{ $st->registration_number }}</code></td>
                                                <td>{{ $department->code }} &bull; {{ $st->year }}</td>
                                                <td>{{ $st->session }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info rounded-4 mb-0">
                                <i class="bi bi-shield-lock me-2"></i>
                                Total enrolled students in <strong>{{ $department->code }} {{ $academicYear->name }}</strong>: <strong>{{ $totalStudents }}</strong>.
                                <a href="{{ route('login') }}" class="fw-bold ms-1">Sign in</a> as Admin, Department Teacher, or enrolled Student to view student records.
                            </div>
                        @endif
                    </div>
                </div>

                <!-- TAB 5: ATTENDANCE -->
                <div class="tab-pane fade" id="tab-attendance" role="tabpanel">
                    <div class="card border rounded-4 p-4 bg-white shadow-xs">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <div>
                                <h5 class="fw-bold text-navy mb-0">{{ $department->code }} {{ $academicYear->name }} — Attendance Logs</h5>
                                <small class="text-secondary">Overall Attendance Rate: <strong class="text-success">{{ $attendanceRate }}%</strong></small>
                            </div>
                        </div>

                        @if($canManage && $allYearStudents->isNotEmpty() && $subjects->isNotEmpty())
                            <form action="{{ route('departments.attendance.store', [$department->code, $academicYear->slug]) }}" method="POST" class="p-3 rounded-4 bg-light border mb-4">
                                @csrf
                                <h6 class="fw-bold text-navy mb-3"><i class="bi bi-plus-circle text-primary me-1"></i> Record Attendance ({{ $department->code }} {{ $academicYear->name }})</h6>
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-3">
                                        <label class="form-label small fw-semibold">Student</label>
                                        <select name="student_id" class="form-select form-select-sm" required>
                                            @foreach($allYearStudents as $st)
                                                <option value="{{ $st->id }}">{{ $st->roll_number }} - {{ $st->user->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small fw-semibold">Subject</label>
                                        <select name="subject_id" class="form-select form-select-sm" required>
                                            @foreach($subjects as $sub)
                                                <option value="{{ $sub->id }}">{{ $sub->code }} - {{ $sub->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small fw-semibold">Date</label>
                                        <input type="date" name="date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small fw-semibold">Status</label>
                                        <select name="status" class="form-select form-select-sm" required>
                                            <option value="present">Present</option>
                                            <option value="absent">Absent</option>
                                            <option value="leave">Leave</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill fw-semibold">Save Log</button>
                                    </div>
                                </div>
                            </form>
                        @endif

                        @if($attendances->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 small">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Date</th>
                                            @if($canManage)<th>Student</th>@endif
                                            <th>Subject</th>
                                            <th>Status</th>
                                            <th>Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($attendances as $att)
                                            <tr>
                                                <td>{{ $att->date?->format('M d, Y') }}</td>
                                                @if($canManage)<td class="fw-semibold text-navy">{{ $att->student?->user?->name ?? 'Student' }}</td>@endif
                                                <td><span class="badge bg-primary-subtle text-primary">{{ $att->subject?->code }}</span> {{ $att->subject?->name }}</td>
                                                <td>
                                                    @if($att->status === 'present')
                                                        <span class="badge bg-success">Present</span>
                                                    @elseif($att->status === 'leave')
                                                        <span class="badge bg-warning text-dark">Leave</span>
                                                    @else
                                                        <span class="badge bg-danger">Absent</span>
                                                    @endif
                                                </td>
                                                <td class="text-secondary">{{ $att->remarks ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted small mb-0">Sign in as a student, parent, department teacher, or admin to view attendance logs.</p>
                        @endif
                    </div>
                </div>

                <!-- TAB 6: ASSIGNMENTS -->
                <div class="tab-pane fade" id="tab-assignments" role="tabpanel">
                    <div class="card border rounded-4 p-4 bg-white shadow-xs">
                        <h5 class="fw-bold text-navy mb-3">{{ $department->code }} {{ $academicYear->name }} — Assignments</h5>

                        @if($canManage && $subjects->isNotEmpty())
                            <form action="{{ route('departments.assignments.store', [$department->code, $academicYear->slug]) }}" method="POST" class="p-3 rounded-4 bg-light border mb-4">
                                @csrf
                                <h6 class="fw-bold text-navy mb-3"><i class="bi bi-plus-circle text-primary me-1"></i> Publish New Assignment</h6>
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-3">
                                        <label class="form-label small fw-semibold">Subject</label>
                                        <select name="subject_id" class="form-select form-select-sm" required>
                                            @foreach($subjects as $sub)
                                                <option value="{{ $sub->id }}">{{ $sub->code }} - {{ $sub->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold">Title</label>
                                        <input type="text" name="title" class="form-control form-control-sm" placeholder="Assignment title" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small fw-semibold">Due Date</label>
                                        <input type="date" name="due_date" class="form-control form-control-sm" value="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
                                    </div>
                                    <div class="col-md-1">
                                        <label class="form-label small fw-semibold">Marks</label>
                                        <input type="number" name="total_marks" class="form-control form-control-sm" value="20" required>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill fw-semibold">Publish</button>
                                    </div>
                                </div>
                            </form>
                        @endif

                        <div class="row g-3">
                            @forelse($assignments as $asgn)
                                <div class="col-md-6">
                                    <div class="card border rounded-4 p-3 bg-light h-100">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge bg-{{ $theme }} {{ $btnTextClass }} rounded-pill px-3 py-1">{{ $asgn->subject?->code }}</span>
                                            <span class="badge bg-success-subtle text-success rounded-pill px-2 py-0-5 small">{{ ucfirst($asgn->status) }} &bull; {{ $asgn->total_marks }} Marks</span>
                                        </div>
                                        <h6 class="fw-bold text-navy mb-1">{{ $asgn->title }}</h6>
                                        <p class="text-secondary small mb-2">{{ $asgn->description }}</p>
                                        <div class="mt-auto pt-2 border-top d-flex justify-content-between small text-muted">
                                            <span><i class="bi bi-calendar-event me-1"></i>Due: {{ $asgn->due_date?->format('M d, Y') }}</span>
                                            <span>By: {{ $asgn->teacher?->user?->name ?? 'Dept Faculty' }}</span>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-center py-4 text-muted">No assignments posted for {{ $academicYear->name }} yet.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- TAB 7: RESULTS -->
                <div class="tab-pane fade" id="tab-results" role="tabpanel">
                    <div class="card border rounded-4 p-4 bg-white shadow-xs">
                        <h5 class="fw-bold text-navy mb-3">{{ $department->code }} {{ $academicYear->name }} — Examination Results</h5>
                        @if($marks->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 small">
                                    <thead class="table-light">
                                        <tr>
                                            @if($canManage)<th>Student</th>@endif
                                            <th>Exam</th>
                                            <th>Subject</th>
                                            <th>Total Marks</th>
                                            <th>Obtained</th>
                                            <th>Grade</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($marks as $m)
                                            <tr>
                                                @if($canManage)<td class="fw-semibold text-navy">{{ $m->student?->user?->name ?? 'Student' }}</td>@endif
                                                <td>{{ $m->exam?->title ?? 'Exam' }}</td>
                                                <td><span class="badge bg-primary-subtle text-primary">{{ $m->subject?->code }}</span> {{ $m->subject?->name }}</td>
                                                <td>{{ $m->total_marks }}</td>
                                                <td class="fw-bold text-navy">{{ $m->obtained_marks }}</td>
                                                <td><span class="badge bg-success rounded-pill px-2-5">{{ $m->grade }}</span></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted small mb-0">Sign in as a student, parent, department teacher, or admin to view exam results.</p>
                        @endif
                    </div>
                </div>

                <!-- TAB 8: CLASS TIMETABLE -->
                <div class="tab-pane fade" id="tab-timetable" role="tabpanel">
                    <div class="card border rounded-4 p-4 bg-white shadow-xs">
                        <h5 class="fw-bold text-navy mb-3">{{ $department->code }} {{ $academicYear->name }} — Weekly Class Timetable</h5>
                        <div class="row g-3">
                            @foreach($dayOrder as $day)
                                @php $slots = $timetables->get($day, collect()); @endphp
                                <div class="col-md-6 col-lg-4">
                                    <div class="card border rounded-4 p-3 bg-light h-100">
                                        <h6 class="fw-bold text-navy border-bottom pb-2 mb-2">
                                            <i class="bi bi-calendar-week text-{{ $theme }} me-1"></i> {{ $day }}
                                        </h6>
                                        @forelse($slots as $slot)
                                            <div class="p-2 rounded-3 bg-white border mb-2 small">
                                                <div class="d-flex justify-content-between">
                                                    <strong class="text-primary">{{ $slot->subject?->code ?? 'Class' }}</strong>
                                                    <span class="text-muted">Period {{ $slot->period_number }}</span>
                                                </div>
                                                <div class="text-navy fw-semibold">{{ $slot->subject?->name }}</div>
                                                <div class="text-secondary d-flex justify-content-between mt-1" style="font-size: 0.75rem;">
                                                    <span>{{ $slot->start_time }} - {{ $slot->end_time }}</span>
                                                    <span>{{ $slot->teacher?->user?->name ?? $slot->room }}</span>
                                                </div>
                                            </div>
                                        @empty
                                            <small class="text-muted">No scheduled classes.</small>
                                        @endforelse
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- TAB 9: NOTICES -->
                <div class="tab-pane fade" id="tab-notices" role="tabpanel">
                    <div class="card border rounded-4 p-4 bg-white shadow-xs">
                        <h5 class="fw-bold text-navy mb-3">{{ $department->code }} {{ $academicYear->name }} — Department Notices</h5>
                        <div class="d-flex flex-column gap-3">
                            @forelse($notices as $notice)
                                <div class="p-4 rounded-4 bg-light border-start border-{{ $theme }} border-4">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-{{ $theme }} {{ $btnTextClass }} rounded-pill px-3 py-1">
                                                {{ $notice->department ? "{$department->code}" . ($notice->year ? " • {$notice->year}" : '') : 'Institute Wide' }}
                                            </span>
                                            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2 py-0-5 small">{{ ucfirst($notice->target_audience) }}</span>
                                        </div>
                                        <small class="text-muted">{{ $notice->published_date?->format('M d, Y') }}</small>
                                    </div>
                                    <h6 class="fw-bold text-navy mb-1">{{ $notice->title }}</h6>
                                    <p class="text-secondary small mb-0">{{ $notice->content }}</p>
                                </div>
                            @empty
                                <p class="text-muted small mb-0">No notices found.</p>
                            @endforelse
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
