@extends('layouts.app')

@section('content')
<div class="py-4 py-lg-5 gpi-portal-canvas flex-grow-1">
    <div class="container-xl">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-xs mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-xs mb-4" role="alert">
                <ul class="mb-0 small">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- =========================================================
             1. STUDENT PORTAL (GPI LMS + lms.docx Aligned)
             ========================================================= --}}
        @if (Auth::user()->isStudent())
            @php $stuAttPct = $student ? $student->attendancePercentage() : 100; @endphp
            <div class="row g-4 align-items-start">
                <!-- Left GPI Navy Sidebar -->
                <div class="col-lg-3">
                    <aside class="gpi-student-sidebar p-3 sticky-lg-top" style="top: 84px;">
                        <div class="d-flex align-items-center gap-3 p-2 pb-3 mb-3 border-bottom border-white border-opacity-10">
                            <div class="rounded-circle bg-white text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm" style="width: 46px; height: 46px;">
                                <i class="bi bi-mortarboard-fill fs-5"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="fw-bold text-white text-truncate">{{ Auth::user()->name }}</div>
                                <small class="text-white-50 d-block text-truncate">{{ $student->registration_number ?? 'DAE Student' }}</small>
                            </div>
                        </div>

                        <nav class="d-flex flex-column gap-1" id="studentSideNav" role="tablist">
                            <button type="button" class="student-side-link active" id="student-overview-tab" data-bs-toggle="pill" data-bs-target="#student-overview" role="tab">
                                <i class="bi bi-house-door-fill"></i> Dashboard
                            </button>
                            <button type="button" class="student-side-link" id="student-courses-tab" data-bs-toggle="pill" data-bs-target="#student-courses" role="tab">
                                <i class="bi bi-book-half"></i> Active Courses ({{ $subjects->count() }})
                            </button>
                            <button type="button" class="student-side-link" id="student-attendance-tab" data-bs-toggle="pill" data-bs-target="#student-attendance" role="tab">
                                <i class="bi bi-calendar-check-fill"></i> Attendance ({{ $stuAttPct }}%)
                            </button>
                            <button type="button" class="student-side-link" id="student-assignments-tab" data-bs-toggle="pill" data-bs-target="#student-assignments" role="tab">
                                <i class="bi bi-clipboard-check-fill"></i> Assignments ({{ $assignments->count() }})
                            </button>
                            <button type="button" class="student-side-link" id="student-timetable-tab" data-bs-toggle="pill" data-bs-target="#student-timetable" role="tab">
                                <i class="bi bi-calendar3-week-fill"></i> Timetable
                            </button>
                            <button type="button" class="student-side-link" id="student-results-tab" data-bs-toggle="pill" data-bs-target="#student-results" role="tab">
                                <i class="bi bi-award-fill"></i> Exam Results
                            </button>
                            <a href="{{ route('portal.admit') }}" class="student-side-link">
                                <i class="bi bi-person-vcard-fill"></i> Print Admit Card
                            </a>
                            <button type="button" class="student-side-link" id="student-notices-tab" data-bs-toggle="pill" data-bs-target="#student-notices" role="tab">
                                <i class="bi bi-megaphone-fill"></i> Noticeboard ({{ $notices->count() }})
                            </button>
                            <a href="{{ route('portal.challan') }}" class="student-side-link">
                                <i class="bi bi-receipt-cutoff"></i> Generate Fee Challan
                            </a>
                            <button type="button" class="student-side-link" id="student-profile-tab" data-bs-toggle="pill" data-bs-target="#student-profile" role="tab">
                                <i class="bi bi-person-circle"></i> Profile
                            </button>
                            <hr class="border-white border-opacity-10 my-2">
                            <a href="{{ route('logout') }}" class="student-side-link side-logout"
                               onclick="event.preventDefault(); document.getElementById('student-portal-logout-form').submit();">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                        </nav>
                        <form id="student-portal-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                    </aside>
                </div>

                <!-- Right Main Portal Area -->
                <div class="col-lg-9">
                    <!-- Compact Student Identity Header -->
                    <div class="card border-0 rounded-4 shadow-sm overflow-hidden mb-4 text-white" style="background: linear-gradient(135deg, #0b1f3a 0%, #10315c 60%, #15437c 100%);">
                        <div class="card-body p-4">
                            <div class="row align-items-center g-3">
                                <div class="col-md-8">
                                    <span class="badge bg-primary rounded-pill px-3 py-1 small fw-semibold mb-2">
                                        Learning Management System &bull; {{ $student->year ?? 'DAE Student' }}
                                    </span>
                                    <h3 class="fw-bold mb-1 text-white">{{ Auth::user()->name }}</h3>
                                    <div class="d-flex flex-wrap gap-2 gap-md-3 text-white-50 small">
                                        <span><i class="bi bi-upc-scan text-info me-1"></i> Reg No: <strong class="text-white">{{ $student->registration_number ?? 'Not Assigned' }}</strong></span>
                                        <span><i class="bi bi-person-badge text-info me-1"></i> Roll No: <strong class="text-white">{{ $student->roll_number ?? 'N/A' }}</strong></span>
                                        <span><i class="bi bi-building text-info me-1"></i> {{ $student->department->name ?? 'Unassigned' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4 text-md-end">
                                    @if($student && $student->department)
                                        <a href="{{ route('departments.year', [$student->department->code, \Illuminate\Support\Str::slug($student->year)]) }}" class="btn btn-light btn-sm text-primary rounded-pill px-3 fw-bold shadow-xs">
                                            <i class="bi bi-building me-1"></i> {{ $student->department->code }} {{ $student->year }} Portal
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-content" id="studentTabsContent">
                        <!-- TAB 1: DASHBOARD TILES (Clean GPI Color Grid matching lms.docx) -->
                        <div class="tab-pane fade show active" id="student-overview" role="tabpanel">
                            <div class="card border-0 rounded-4 shadow-sm bg-white p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                                    <div>
                                        <h5 class="fw-bold text-navy mb-0">Student Quick Access Portal</h5>
                                        <small class="text-secondary">Select any module below to manage your academics</small>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <span class="badge {{ $stuAttPct >= 75 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} rounded-pill px-3 py-2">
                                            Attendance: {{ $stuAttPct }}%
                                        </span>
                                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                                            Standing: {{ $termStanding }}
                                        </span>
                                    </div>
                                </div>

                                <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3">
                                    <div class="col">
                                        <button type="button" class="gpi-tile-btn gpi-tile-cobalt" onclick="openStudentTab('student-courses-tab')">
                                            <i class="bi bi-book-half gpi-tile-icon"></i>
                                            <span class="gpi-tile-label">Active Courses</span>
                                            <span class="gpi-tile-meta">{{ $subjects->count() }} Enrolled Subjects</span>
                                        </button>
                                    </div>
                                    <div class="col">
                                        <button type="button" class="gpi-tile-btn gpi-tile-emerald" onclick="openStudentTab('student-attendance-tab')">
                                            <i class="bi bi-calendar2-check-fill gpi-tile-icon"></i>
                                            <span class="gpi-tile-label">Attendance</span>
                                            <span class="gpi-tile-meta">{{ $stuAttPct }}% (75% Required)</span>
                                        </button>
                                    </div>
                                    <div class="col">
                                        <button type="button" class="gpi-tile-btn gpi-tile-sky" onclick="openStudentTab('student-assignments-tab')">
                                            <i class="bi bi-clipboard2-check-fill gpi-tile-icon"></i>
                                            <span class="gpi-tile-label">Assignments</span>
                                            <span class="gpi-tile-meta">{{ $assignments->count() }} Active Tasks</span>
                                        </button>
                                    </div>
                                    <div class="col">
                                        <button type="button" class="gpi-tile-btn gpi-tile-amber" onclick="openStudentTab('student-results-tab')">
                                            <i class="bi bi-award-fill gpi-tile-icon"></i>
                                            <span class="gpi-tile-label">Exam Results</span>
                                            <span class="gpi-tile-meta">{{ $marksPct > 0 ? "Grade {$termStanding} ({$marksPct}%)" : 'Transcript & Grades' }}</span>
                                        </button>
                                    </div>
                                    <div class="col">
                                        <button type="button" class="gpi-tile-btn gpi-tile-navy" onclick="openStudentTab('student-timetable-tab')">
                                            <i class="bi bi-calendar3-week-fill gpi-tile-icon"></i>
                                            <span class="gpi-tile-label">Timetable</span>
                                            <span class="gpi-tile-meta">Class Schedule</span>
                                        </button>
                                    </div>
                                    <div class="col">
                                        <a href="{{ route('portal.admit') }}" class="gpi-tile-btn gpi-tile-teal">
                                            <i class="bi bi-person-vcard-fill gpi-tile-icon"></i>
                                            <span class="gpi-tile-label">Print Admit Card</span>
                                            <span class="gpi-tile-meta">Exam Roll No Slip</span>
                                        </a>
                                    </div>
                                    <div class="col">
                                        <button type="button" class="gpi-tile-btn gpi-tile-indigo" onclick="openStudentTab('student-notices-tab')">
                                            <i class="bi bi-megaphone-fill gpi-tile-icon"></i>
                                            <span class="gpi-tile-label">Noticeboard</span>
                                            <span class="gpi-tile-meta">{{ $notices->count() }} Announcements</span>
                                        </button>
                                    </div>
                                    <div class="col">
                                        <a href="{{ route('portal.challan') }}" class="gpi-tile-btn gpi-tile-royal">
                                            <i class="bi bi-receipt-cutoff gpi-tile-icon"></i>
                                            <span class="gpi-tile-label">Generate Fee Challan</span>
                                            <span class="gpi-tile-meta">Online Fee Voucher</span>
                                        </a>
                                    </div>
                                    <div class="col">
                                        <button type="button" class="gpi-tile-btn gpi-tile-slate" onclick="openStudentTab('student-profile-tab')">
                                            <i class="bi bi-person-circle gpi-tile-icon"></i>
                                            <span class="gpi-tile-label">Profile</span>
                                            <span class="gpi-tile-meta">Student &amp; Mentor Info</span>
                                        </button>
                                    </div>
                                    <div class="col">
                                        <a href="{{ route('logout') }}" class="gpi-tile-btn gpi-tile-crimson"
                                           onclick="event.preventDefault(); document.getElementById('student-portal-logout-form').submit();">
                                            <i class="bi bi-box-arrow-right gpi-tile-icon"></i>
                                            <span class="gpi-tile-label">Logout</span>
                                            <span class="gpi-tile-meta">End Session</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                <!-- TAB 2: MY COURSES -->
                <div class="tab-pane fade" id="student-courses" role="tabpanel">
                    <div class="card border rounded-4 shadow-xs bg-white p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                            <div>
                                <h5 class="fw-bold text-navy mb-1">Curriculum &amp; Course Information</h5>
                                <p class="text-secondary small mb-0">{{ $student->department->name ?? 'Technology Department' }} &bull; DAE {{ $student->year ?? '' }} ({{ $student->session ?? '' }})</p>
                            </div>
                            <span class="badge bg-primary rounded-pill px-3 py-2">{{ $subjects->count() }} Enrolled Subjects</span>
                        </div>

                        <div class="row g-4">
                            @forelse($subjects as $sub)
                                <div class="col-md-6">
                                    <div class="card border rounded-4 p-4 h-100 shadow-xs bg-light">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <span class="badge bg-primary text-white fw-bold px-3 py-1-5 rounded-pill">{{ $sub->code }}</span>
                                            <span class="badge bg-white text-secondary border rounded-pill">{{ $sub->credit_hours }} Cr. Hrs</span>
                                        </div>
                                        <h5 class="fw-bold text-navy mb-2">{{ $sub->name }}</h5>
                                        <p class="text-secondary small mb-2">{{ $sub->description ?: 'Core DAE technical curriculum subject.' }}</p>
                                        <p class="small text-muted mb-3">
                                            <i class="bi bi-person-workspace text-primary me-1"></i>
                                            <strong>Instructor:</strong> {{ $sub->teachers->map(fn($t) => $t->user?->name)->filter()->implode(', ') ?: 'Assigned Faculty' }}
                                        </p>

                                        <div class="border-top pt-3 mt-auto d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="bi bi-file-earmark-text me-1"></i> Marks: {{ $sub->theory_marks }} Th + {{ $sub->practical_marks }} Pr
                                            </small>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-primary rounded-pill px-3 view-syllabus-btn"
                                                    data-code="{{ $sub->code }}"
                                                    data-name="{{ $sub->name }}"
                                                    data-desc="{{ $sub->description ?: 'Detailed DAE board syllabus covers theoretical foundations and hands-on laboratory practicals.' }}"
                                                    data-credits="{{ $sub->credit_hours }}"
                                                    data-marks="Theory: {{ $sub->theory_marks }} | Practical: {{ $sub->practical_marks }}"
                                                    data-teachers="{{ $sub->teachers->map(fn($t) => $t->user?->name)->filter()->implode(', ') ?: 'Department Faculty' }}">
                                                <i class="bi bi-journal-text me-1"></i> Course Outline
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12"><p class="text-muted small mb-0">No courses found for your current department and year.</p></div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- TAB 3: ASSIGNMENTS (100% Real DB + File Upload Submission) -->
                <div class="tab-pane fade" id="student-assignments" role="tabpanel">
                    <div class="card border rounded-4 shadow-xs bg-white p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                            <div>
                                <h5 class="fw-bold text-navy mb-1">Academic Assignments &amp; Project Tasks</h5>
                                <p class="text-secondary small mb-0">{{ $student->department->name ?? '' }} &bull; {{ $student->year ?? '' }} ({{ $student->session ?? '' }})</p>
                            </div>
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-semibold">{{ $assignments->count() }} Active Tasks</span>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Course</th>
                                        <th>Assignment Title</th>
                                        <th>Faculty</th>
                                        <th>Due Date</th>
                                        <th class="text-center">Marks</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($assignments as $as)
                                        @php $sub = $as->submissions->first(); @endphp
                                        <tr>
                                            <td><span class="badge bg-primary-subtle text-primary fw-bold">{{ $as->subject->code ?? 'SUB' }}</span></td>
                                            <td>
                                                <strong class="text-navy d-block">{{ $as->title }}</strong>
                                                @if($as->description)
                                                    <small class="text-muted">{{ $as->description }}</small>
                                                @endif
                                                @if($sub && $sub->feedback)
                                                    <small class="d-block text-success mt-1"><i class="bi bi-chat-left-quote me-1"></i>{{ $sub->feedback }}</small>
                                                @endif
                                            </td>
                                            <td>{{ $as->teacher?->user?->name ?? 'Faculty' }}</td>
                                            <td class="fw-semibold"><i class="bi bi-clock me-1 text-primary"></i> {{ $as->due_date ? $as->due_date->format('d M, Y') : 'TBA' }}</td>
                                            <td class="text-center fw-bold {{ $sub && $sub->obtained_marks !== null ? 'text-success' : 'text-muted' }}">
                                                {{ $sub && $sub->obtained_marks !== null ? $sub->obtained_marks : '--' }} / {{ $as->total_marks }}
                                            </td>
                                            <td class="text-center">
                                                @if($sub && $sub->status === 'graded')
                                                    <span class="badge bg-success rounded-pill px-3 py-1">Graded</span>
                                                @elseif($sub)
                                                    <span class="badge bg-info text-dark rounded-pill px-3 py-1">Submitted</span>
                                                @else
                                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-1">Pending Submission</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <button type="button"
                                                        class="btn btn-sm {{ $sub ? 'btn-outline-primary' : 'btn-primary' }} rounded-pill px-3 open-submit-modal-btn"
                                                        data-action="{{ route('dashboard.assignments.submit', $as->id) }}"
                                                        data-title="{{ $as->title }}"
                                                        data-subject="{{ $as->subject->code ?? '' }} - {{ $as->subject->name ?? '' }}"
                                                        data-notes="{{ $sub?->submission_notes ?? '' }}">
                                                    <i class="bi bi-upload me-1"></i> {{ $sub ? 'Update' : 'Submit' }}
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4 text-muted">No assignments have been published for your class yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- TAB 4: ATTENDANCE -->
                <div class="tab-pane fade" id="student-attendance" role="tabpanel">
                    <div class="card border rounded-4 shadow-xs bg-white p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                            <div>
                                <h5 class="fw-bold text-navy mb-1">Attendance Record Log</h5>
                                <p class="text-secondary small mb-0">Regular subject-wise attendance recorded by faculty members</p>
                            </div>
                            <div class="d-flex gap-2">
                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">Present</span>
                                <span class="badge bg-warning-subtle text-warning rounded-pill px-3 py-2 text-dark">Leave</span>
                                <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2">Absent</span>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Subject</th>
                                        <th>Instructor</th>
                                        <th>Status</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($attendances as $att)
                                        <tr>
                                            <td class="fw-semibold text-navy">{{ $att->date ? $att->date->format('d M, Y') : 'N/A' }}</td>
                                            <td>{{ $att->subject->name ?? 'Course' }} ({{ $att->subject->code ?? '' }})</td>
                                            <td>{{ $att->teacher->user->name ?? 'Faculty' }}</td>
                                            <td>
                                                @if($att->status === 'present')
                                                    <span class="badge bg-success rounded-pill px-3 py-1">Present</span>
                                                @elseif($att->status === 'leave')
                                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-1">Leave</span>
                                                @else
                                                    <span class="badge bg-danger rounded-pill px-3 py-1">Absent</span>
                                                @endif
                                            </td>
                                            <td class="text-muted small">{{ $att->remarks ?? 'Regular class' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">No attendance entries recorded yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- TAB 5: RESULTS -->
                <div class="tab-pane fade" id="student-results" role="tabpanel">
                    <div class="card border rounded-4 shadow-xs bg-white p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                            <div>
                                <h5 class="fw-bold text-navy mb-1">Examination Results &amp; Transcript</h5>
                                <p class="text-secondary small mb-0">Government Polytechnic Institute, Gilgit &bull; Official Record</p>
                            </div>
                            <button class="btn btn-outline-primary rounded-pill px-3 btn-sm" onclick="window.print()">
                                <i class="bi bi-printer me-1"></i> Print Result Card
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-4">
                                <thead class="table-light">
                                    <tr>
                                        <th>Course Code</th>
                                        <th>Subject Title</th>
                                        <th class="text-center">Total Marks</th>
                                        <th class="text-center">Marks Obtained</th>
                                        <th class="text-center">Percentage</th>
                                        <th class="text-center">Grade</th>
                                        <th>Faculty Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $totMax = 0; $totObt = 0; @endphp
                                    @forelse($marks as $m)
                                        @php
                                            $totMax += $m->total_marks;
                                            $totObt += $m->obtained_marks;
                                            $pct = $m->total_marks > 0 ? round(($m->obtained_marks / $m->total_marks) * 100, 1) : 0;
                                        @endphp
                                        <tr>
                                            <td><span class="badge bg-primary-subtle text-primary fw-bold">{{ $m->subject->code }}</span></td>
                                            <td class="fw-semibold text-navy">{{ $m->subject->name }}</td>
                                            <td class="text-center">{{ (int)$m->total_marks }}</td>
                                            <td class="text-center fw-bold text-primary">{{ $m->obtained_marks }}</td>
                                            <td class="text-center">{{ $pct }}%</td>
                                            <td class="text-center"><span class="badge bg-success rounded-pill px-3">{{ $m->grade }}</span></td>
                                            <td class="small text-muted">{{ $m->remarks }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4 text-muted">No examination results available yet.</td>
                                        </tr>
                                    @endforelse
                                    @if($marks->count() > 0 && $totMax > 0)
                                        <tr class="table-light fw-bold">
                                            <td colspan="2" class="text-end text-navy">Total Aggregate:</td>
                                            <td class="text-center">{{ (int)$totMax }}</td>
                                            <td class="text-center text-primary">{{ $totObt }}</td>
                                            <td class="text-center">{{ $marksPct }}%</td>
                                            <td class="text-center"><span class="badge bg-primary rounded-pill px-3">{{ $termStanding }}</span></td>
                                            <td>{{ $marksPct >= 40 ? 'Qualified' : 'Reappear' }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- TAB 6: NOTICES -->
                <div class="tab-pane fade" id="student-notices" role="tabpanel">
                    <div class="card border rounded-4 shadow-xs bg-white p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                            <h5 class="fw-bold text-navy mb-0">Academic Notices &amp; Announcements</h5>
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="openStudentTab('student-overview-tab')">
                                <i class="bi bi-grid-fill me-1"></i> Dashboard
                            </button>
                        </div>
                        <div class="d-flex flex-column gap-3">
                            @forelse($notices as $n)
                                <div class="p-4 rounded-4 bg-light border-start border-primary border-4 shadow-2xs">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="fw-bold text-navy mb-0 fs-6">{{ $n->title }}</h6>
                                        <span class="badge bg-primary-subtle text-primary">{{ $n->published_date ? $n->published_date->format('M d, Y') : 'Recent' }}</span>
                                    </div>
                                    <p class="text-secondary small mb-0">{{ $n->content }}</p>
                                </div>
                            @empty
                                <p class="text-muted small mb-0">No active notices right now.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- TAB 7: TIMETABLE (lms.docx Module 9) -->
                <div class="tab-pane fade" id="student-timetable" role="tabpanel">
                    <div class="card border rounded-4 shadow-xs bg-white p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                            <div>
                                <h5 class="fw-bold text-navy mb-0">Class-Wise Weekly Timetable</h5>
                                <small class="text-secondary">Government Polytechnic Institute, Gilgit &bull; Official Schedule</small>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="openStudentTab('student-overview-tab')">
                                <i class="bi bi-grid-fill me-1"></i> Dashboard
                            </button>
                        </div>
                        @include('sections.timetable-content')
                    </div>
                </div>

                <!-- TAB 8: STUDENT PROFILE (lms.docx Module 1 & 2) -->
                <div class="tab-pane fade" id="student-profile" role="tabpanel">
                    <div class="card border rounded-4 shadow-xs bg-white p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                            <div>
                                <h5 class="fw-bold text-navy mb-0">Student Profile &amp; Academic Record</h5>
                                <small class="text-secondary">Official GPI LMS Enrollment Information</small>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="openStudentTab('student-overview-tab')">
                                <i class="bi bi-grid-fill me-1"></i> Dashboard
                            </button>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="p-3 rounded-3 bg-light border h-100">
                                    <small class="text-muted d-block">Full Name</small>
                                    <strong class="text-navy fs-6">{{ Auth::user()->name }}</strong>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 rounded-3 bg-light border h-100">
                                    <small class="text-muted d-block">Registration Number</small>
                                    <strong class="text-primary fs-6">{{ $student->registration_number ?? 'Not Assigned' }}</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border h-100">
                                    <small class="text-muted d-block">Roll Number</small>
                                    <strong class="text-navy">{{ $student->roll_number ?? 'N/A' }}</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border h-100">
                                    <small class="text-muted d-block">Department / Technology</small>
                                    <strong class="text-navy">{{ $student->department->name ?? 'Unassigned' }}</strong>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border h-100">
                                    <small class="text-muted d-block">Academic Year &amp; Session</small>
                                    <strong class="text-navy">{{ $student->year ?? 'DAE' }} ({{ $student->session ?? date('Y') }})</strong>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 rounded-3 bg-light border h-100">
                                    <small class="text-muted d-block">Email &amp; Contact</small>
                                    <strong class="text-navy d-block">{{ Auth::user()->email }}</strong>
                                    <small class="text-secondary">{{ Auth::user()->phone ?? 'No phone on record' }}</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 rounded-3 bg-light border h-100">
                                    <small class="text-muted d-block">Department Faculty Mentor</small>
                                    <strong class="text-navy d-block">{{ $primaryMentor->user?->name ?? 'Department Faculty' }}</strong>
                                    @if($secondaryMentor)
                                        <small class="text-secondary">Co-Mentor: {{ $secondaryMentor->user?->name }}</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

        {{-- =========================================================
             2. TEACHER PORTAL (100% Dynamic Actions)
             ========================================================= --}}
        @elseif (Auth::user()->isTeacher())
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden mb-4 bg-primary text-white position-relative">
                <div class="card-body p-4 p-md-5 position-relative z-1">
                    <div class="row align-items-center g-3">
                        <div class="col-md-8">
                            <span class="badge bg-white text-primary rounded-pill px-3 py-1 small fw-semibold mb-2">Teacher &amp; Supervisor Portal</span>
                            <h2 class="fw-bold mb-1 text-white">{{ Auth::user()->name }}</h2>
                            <p class="text-white-50 mb-0">
                                {{ $teacher->designation ?? 'Faculty Instructor' }} &bull; {{ $teacher->department->name ?? 'GPI Gilgit' }}
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-2">Employee ID: {{ $teacher->employee_id ?? 'GPI-FAC' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-lg-8">
                    <!-- Assigned Subjects Card -->
                    <div class="card border rounded-4 shadow-xs bg-white p-4 mb-4">
                        <h5 class="fw-bold text-navy mb-3">Assigned Diploma Subjects</h5>
                        <div class="row g-3">
                            @forelse($actionSubjects as $sub)
                                <div class="col-md-6">
                                    <div class="p-3 border rounded-3 bg-light">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="badge bg-primary text-white">{{ $sub->code }}</span>
                                            <small class="text-muted">{{ $sub->credit_hours }} Cr. Hrs</small>
                                        </div>
                                        <h6 class="fw-bold text-navy mb-1">{{ $sub->name }}</h6>
                                        <small class="text-secondary d-block mb-3">DAE {{ $sub->year }}</small>
                                        <div class="d-flex flex-wrap gap-2">
                                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill teacher-quick-att" data-subject-id="{{ $sub->id }}">
                                                <i class="bi bi-calendar-check me-1"></i> Attendance
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-success rounded-pill teacher-quick-mark" data-subject-id="{{ $sub->id }}">
                                                <i class="bi bi-award me-1"></i> Enter Marks
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill teacher-quick-assign" data-subject-id="{{ $sub->id }}">
                                                <i class="bi bi-clipboard-plus me-1"></i> Assignment
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted small mb-0">No subjects currently assigned.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Assignments & Student Submissions -->
                    <div class="card border rounded-4 shadow-xs bg-white p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                            <h5 class="fw-bold text-navy mb-0">Published Assignments &amp; Student Submissions</h5>
                            <button type="button" class="btn btn-sm btn-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#teacherAssignmentModal">
                                <i class="bi bi-plus-circle me-1"></i> New Assignment
                            </button>
                        </div>
                        @forelse($teacherAssignments as $ta)
                            <div class="p-3 border rounded-3 bg-light mb-3">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                    <div>
                                        <span class="badge bg-primary-subtle text-primary me-1">{{ $ta->subject?->code }}</span>
                                        <strong class="text-navy">{{ $ta->title }}</strong>
                                    </div>
                                    <small class="text-muted">Due: {{ $ta->due_date?->format('M d, Y') }} &bull; {{ $ta->total_marks }} Marks</small>
                                </div>
                                @if($ta->submissions->isNotEmpty())
                                    <div class="table-responsive mt-2">
                                        <table class="table table-sm align-middle mb-0 small bg-white rounded">
                                            <thead>
                                                <tr>
                                                    <th>Student</th>
                                                    <th>Submission</th>
                                                    <th>Grade / Feedback</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($ta->submissions as $sub)
                                                    <tr>
                                                        <td class="fw-semibold">{{ $sub->student?->user?->name }}</td>
                                                        <td>
                                                            @if($sub->file_path)
                                                                <a href="{{ asset($sub->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-0">View File</a>
                                                            @endif
                                                            <small class="text-muted">{{ $sub->submission_notes }}</small>
                                                        </td>
                                                        <td>
                                                            <form action="{{ route('dashboard.submissions.grade', $sub->id) }}" method="POST" class="d-flex gap-1">
                                                                @csrf
                                                                <input type="number" name="obtained_marks" step="0.5" max="{{ $ta->total_marks }}" class="form-control form-control-sm" style="width: 70px;" value="{{ $sub->obtained_marks }}" placeholder="Marks" required>
                                                                <input type="text" name="feedback" class="form-control form-control-sm" value="{{ $sub->feedback }}" placeholder="Feedback">
                                                                <button type="submit" class="btn btn-sm btn-success rounded-pill px-2">Grade</button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <small class="text-muted fst-italic">No student submissions received yet.</small>
                                @endif
                            </div>
                        @empty
                            <p class="text-muted small mb-0">No assignments published yet.</p>
                        @endforelse
                    </div>

                    <!-- Recent Attendance & Recent Marks -->
                    <div class="card border rounded-4 shadow-xs bg-white p-4 mb-4">
                        <h5 class="fw-bold text-navy mb-3">Recent Class Attendance Records</h5>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Student</th>
                                        <th>Subject</th>
                                        <th>Status</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentAttendance as $ra)
                                        <tr>
                                            <td>{{ $ra->date ? $ra->date->format('M d, Y') : 'N/A' }}</td>
                                            <td class="fw-semibold text-navy">{{ $ra->student->user->name ?? 'Student' }}</td>
                                            <td>{{ $ra->subject->code ?? '' }}</td>
                                            <td>
                                                @if($ra->status === 'present')
                                                    <span class="badge bg-success rounded-pill px-2">Present</span>
                                                @elseif($ra->status === 'leave')
                                                    <span class="badge bg-warning text-dark rounded-pill px-2">Leave</span>
                                                @else
                                                    <span class="badge bg-danger rounded-pill px-2">Absent</span>
                                                @endif
                                            </td>
                                            <td class="small text-muted">{{ $ra->remarks ?? 'Regular' }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="text-center py-3 text-muted">No attendance records yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card border rounded-4 shadow-xs bg-white p-4">
                        <h5 class="fw-bold text-navy mb-3">Recent Recorded Examination Marks</h5>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Student</th>
                                        <th>Subject</th>
                                        <th>Marks</th>
                                        <th>Grade</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentMarks as $rm)
                                        <tr>
                                            <td class="fw-semibold text-navy">{{ $rm->student?->user?->name }}</td>
                                            <td>{{ $rm->subject?->code }}</td>
                                            <td>{{ $rm->obtained_marks }} / {{ (int)$rm->total_marks }}</td>
                                            <td><span class="badge bg-success rounded-pill px-2">{{ $rm->grade }}</span></td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center py-3 text-muted">No marks recorded yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Real Faculty Quick Actions -->
                    <div class="card border rounded-4 shadow-xs bg-white p-4 mb-4">
                        <h5 class="fw-bold text-navy mb-3">Faculty Live Actions</h5>
                        <div class="d-flex flex-column gap-2">
                            <button type="button" class="btn btn-outline-primary py-2-5 text-start rounded-3" data-bs-toggle="modal" data-bs-target="#teacherAttendanceModal">
                                <i class="bi bi-calendar-check-fill text-primary me-2"></i> Mark Daily Attendance
                            </button>
                            <button type="button" class="btn btn-outline-success py-2-5 text-start rounded-3" data-bs-toggle="modal" data-bs-target="#teacherMarksModal">
                                <i class="bi bi-file-earmark-bar-graph-fill text-success me-2"></i> Record Examination Marks
                            </button>
                            <button type="button" class="btn btn-outline-info py-2-5 text-start rounded-3" data-bs-toggle="modal" data-bs-target="#teacherAssignmentModal">
                                <i class="bi bi-clipboard-plus-fill text-info me-2"></i> Publish New Assignment
                            </button>
                            <button type="button" class="btn btn-outline-secondary py-2-5 text-start rounded-3" data-bs-toggle="modal" data-bs-target="#teacherNoticeModal">
                                <i class="bi bi-megaphone-fill text-secondary me-2"></i> Post Student Notice
                            </button>
                        </div>
                    </div>

                    @if($teacher)
                    <!-- Teacher Self-Editable Profile -->
                    <div class="card border rounded-4 shadow-xs bg-white p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold text-navy mb-0"><i class="bi bi-person-gear text-primary me-2"></i>Edit My Profile</h5>
                            <a href="{{ route('faculty') }}" class="small text-primary text-decoration-none fw-semibold">Public Card</a>
                        </div>
                        <form action="{{ route('faculty.profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="teacher_id" value="{{ $teacher->id }}">
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Full Name</label>
                                <input type="text" name="name" class="form-control form-control-sm" value="{{ Auth::user()->name }}" required>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-7">
                                    <label class="form-label small fw-semibold mb-1">Email</label>
                                    <input type="email" name="email" class="form-control form-control-sm" value="{{ Auth::user()->email }}">
                                </div>
                                <div class="col-5">
                                    <label class="form-label small fw-semibold mb-1">Phone</label>
                                    <input type="text" name="phone" class="form-control form-control-sm" value="{{ Auth::user()->phone }}">
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Designation</label>
                                <input type="text" name="designation" class="form-control form-control-sm" value="{{ $teacher->designation }}" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Qualification</label>
                                <input type="text" name="qualification" class="form-control form-control-sm" value="{{ $teacher->qualification }}">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Specialization</label>
                                <input type="text" name="specialization" class="form-control form-control-sm" value="{{ $teacher->specialization }}">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Experience</label>
                                <input type="text" name="experience" class="form-control form-control-sm" value="{{ $teacher->experience }}">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Office / Room</label>
                                <input type="text" name="office" class="form-control form-control-sm" value="{{ $teacher->office }}">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Bio / Objective</label>
                                <textarea name="bio" rows="2" class="form-control form-control-sm">{{ $teacher->bio }}</textarea>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Skills</label>
                                <input type="text" name="skills" class="form-control form-control-sm" value="{{ $teacher->skills }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold mb-1">Profile Photo</label>
                                <input type="file" name="photo_file" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
                            </div>
                            <button type="submit" class="btn btn-sm btn-success w-100 rounded-pill fw-semibold">
                                <i class="bi bi-check-circle me-1"></i> Save Profile Changes
                            </button>
                        </form>
                    </div>

                    <!-- Teacher Certifications -->
                    <div class="card border rounded-4 shadow-xs bg-white p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold text-navy mb-0"><i class="bi bi-award-fill text-success me-2"></i>My Certifications</h5>
                            <a href="{{ route('faculty') }}" class="small text-primary text-decoration-none fw-semibold">Directory</a>
                        </div>

                        @if($teacher->certifications && $teacher->certifications->isNotEmpty())
                            <div class="d-flex flex-column gap-2 mb-3">
                                @foreach($teacher->certifications as $cert)
                                    <div class="p-2.5 rounded-3 bg-light border d-flex justify-content-between align-items-start gap-2">
                                        <div>
                                            <strong class="text-navy small d-block">{{ $cert->title }}</strong>
                                            <small class="text-muted">
                                                {{ $cert->issuing_organization ?? 'Verified Credential' }}
                                                @if($cert->issue_year) &bull; {{ $cert->issue_year }} @endif
                                            </small>
                                        </div>
                                        <form action="{{ route('faculty.certifications.destroy', $cert->id) }}" method="POST" onsubmit="return confirm('Remove this certification?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-0"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted small fst-italic mb-3">No certifications added yet.</p>
                        @endif

                        <form action="{{ route('faculty.certifications.store') }}" method="POST" enctype="multipart/form-data" class="border-top pt-3">
                            @csrf
                            <input type="hidden" name="teacher_id" value="{{ $teacher->id }}">
                            <div class="mb-2">
                                <input type="text" name="title" class="form-control form-control-sm" placeholder="Certification Title" required>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-8">
                                    <input type="text" name="issuing_organization" class="form-control form-control-sm" placeholder="Issuing Body">
                                </div>
                                <div class="col-4">
                                    <input type="text" name="issue_year" class="form-control form-control-sm" placeholder="Year">
                                </div>
                            </div>
                            <div class="mb-2">
                                <input type="file" name="certificate_file" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png,.webp">
                            </div>
                            <button type="submit" class="btn btn-sm btn-primary w-100 rounded-pill fw-semibold">
                                <i class="bi bi-plus-circle me-1"></i> Add Certification
                            </button>
                        </form>
                    </div>
                    @endif

                    <!-- Enrolled Students in Department -->
                    <div class="card border rounded-4 shadow-xs bg-white p-4">
                        <h5 class="fw-bold text-navy mb-3">Department Students ({{ $studentsInDept->count() }})</h5>
                        <div class="list-group list-group-flush">
                            @forelse($studentsInDept as $st)
                                <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong class="text-navy d-block">{{ $st->user?->name }}</strong>
                                        <small class="text-muted">Roll No: {{ $st->roll_number }} &bull; {{ $st->year }}</small>
                                    </div>
                                    <span class="badge bg-success-subtle text-success">{{ $st->attendancePercentage() }}%</span>
                                </div>
                            @empty
                                <p class="text-muted small mb-0">No students enrolled in this department yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

        {{-- =========================================================
             3. PARENT PORTAL (100% Dynamic Multi-Child Support)
             ========================================================= --}}
        @elseif (Auth::user()->isParent())
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden mb-4 bg-navy text-white position-relative">
                <div class="card-body p-4 p-md-5 position-relative z-1 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-1 small fw-semibold mb-2">Parent Portal &bull; Academic Progress Monitor</span>
                        <h2 class="fw-bold mb-1 text-white">Welcome, {{ Auth::user()->name }}</h2>
                        <p class="text-white-50 mb-0">Live attendance, examination results, assignments, and official institute announcements.</p>
                    </div>
                    @if($children->count() > 1)
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($children as $c)
                                <a href="{{ route('home', ['child_id' => $c->id]) }}"
                                   class="btn btn-sm {{ $child && $child->id === $c->id ? 'btn-warning text-dark fw-bold' : 'btn-outline-light' }} rounded-pill px-3">
                                    {{ $c->user?->name }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            @if($child)
                <div class="row g-4 mb-4">
                    <div class="col-lg-4">
                        <div class="card border rounded-4 shadow-xs bg-white p-4 h-100">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="bg-primary text-white rounded-circle fs-2 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold text-navy mb-0">{{ $child->user?->name }}</h5>
                                    <span class="badge bg-primary-subtle text-primary">Roll No: {{ $child->roll_number }}</span>
                                </div>
                            </div>

                            <ul class="list-unstyled small d-flex flex-column gap-2 text-secondary border-top pt-3 mb-3">
                                <li><strong>Institute:</strong> Govt Polytechnic Institute, Gilgit</li>
                                <li><strong>Department:</strong> {{ $child->department?->name }}</li>
                                <li><strong>Class / Year:</strong> {{ $child->year }} (Session {{ $child->session }})</li>
                                <li><strong>Registration No:</strong> {{ $child->registration_number }}</li>
                            </ul>

                            <div class="border-top pt-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <small class="text-muted">Attendance Rate</small>
                                    <strong class="text-success">{{ $child->attendancePercentage() }}%</strong>
                                </div>
                                <div class="progress rounded-pill" style="height: 8px;">
                                    <div class="progress-bar bg-success rounded-pill" style="width: {{ $child->attendancePercentage() }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="card border rounded-4 shadow-xs bg-white p-4 mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold text-navy mb-0">Examination Performance &amp; Marks</h5>
                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">Official Record</span>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 small">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Subject</th>
                                            <th class="text-center">Total</th>
                                            <th class="text-center">Obtained</th>
                                            <th class="text-center">Grade</th>
                                            <th>Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($childMarks as $m)
                                            <tr>
                                                <td class="fw-semibold text-navy">{{ $m->subject?->name }}</td>
                                                <td class="text-center">{{ (int)$m->total_marks }}</td>
                                                <td class="text-center fw-bold text-primary">{{ $m->obtained_marks }}</td>
                                                <td class="text-center"><span class="badge bg-success rounded-pill px-2-5">{{ $m->grade }}</span></td>
                                                <td class="small text-muted">{{ $m->remarks }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5" class="text-center py-3 text-muted">No examination records yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="card border rounded-4 shadow-xs bg-white p-4 h-100">
                                    <h6 class="fw-bold text-navy mb-3"><i class="bi bi-calendar-check text-success me-2"></i>Recent Attendance</h6>
                                    <div class="table-responsive">
                                        <table class="table table-sm align-middle mb-0 small">
                                            <tbody>
                                                @forelse($childAttendances->take(6) as $ca)
                                                    <tr>
                                                        <td>{{ $ca->date?->format('M d') }}</td>
                                                        <td>{{ $ca->subject?->code }}</td>
                                                        <td class="text-end">
                                                            <span class="badge {{ $ca->status === 'present' ? 'bg-success' : ($ca->status === 'leave' ? 'bg-warning text-dark' : 'bg-danger') }} rounded-pill">{{ ucfirst($ca->status) }}</span>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr><td class="text-muted">No attendance records yet.</td></tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border rounded-4 shadow-xs bg-white p-4 h-100">
                                    <h6 class="fw-bold text-navy mb-3"><i class="bi bi-clipboard-check text-primary me-2"></i>Assignments Progress</h6>
                                    @forelse($childAssignments->take(5) as $cas)
                                        @php $csub = $cas->submissions->first(); @endphp
                                        <div class="d-flex justify-content-between align-items-center py-1 border-bottom small">
                                            <span class="text-navy fw-medium">{{ $cas->title }}</span>
                                            <span class="badge {{ $csub ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-dark' }} rounded-pill">
                                                {{ $csub ? ($csub->status === 'graded' ? "{$csub->obtained_marks}/{$cas->total_marks}" : 'Submitted') : 'Pending' }}
                                            </span>
                                        </div>
                                    @empty
                                        <p class="text-muted small mb-0">No assignments yet.</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-info rounded-4 border-0 shadow-xs">No student profile is currently linked to this parent account. Please ask Admin to link your student in the Admin Panel.</div>
            @endif

        {{-- =========================================================
             4. ADMIN PORTAL (/home Summary + Direct Link to /admin)
             ========================================================= --}}
        @else
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden mb-4 bg-navy text-white position-relative">
                <div class="card-body p-4 p-md-5 position-relative z-1 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                    <div>
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-1-5 fw-bold mb-2">Administrator Portal</span>
                        <h2 class="fw-bold mb-1">Government Polytechnic Institute, Gilgit</h2>
                        <p class="text-white-50 mb-0">Centralized Academic, User, Student, Faculty &amp; Department Control Center</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.panel') }}" class="btn btn-warning text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                            <i class="bi bi-shield-lock-fill me-1"></i> Open Full Admin Panel
                        </a>
                        <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-light rounded-pill px-3 py-2 fw-semibold">
                            <i class="bi bi-building-gear me-1"></i> Dept Reports
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stats Overview Cards -->
            <div class="row g-3 g-lg-4 mb-4">
                <div class="col-6 col-lg-3">
                    <a href="{{ route('admin.panel', ['tab' => 'students']) }}" class="text-decoration-none">
                        <div class="card border rounded-4 p-3 bg-white shadow-xs transition-hover">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary-subtle text-primary rounded-3 p-3 fs-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                    <i class="bi bi-people-fill"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold text-navy mb-0 lh-1">{{ $stats['students_count'] ?? 0 }}</h3>
                                    <small class="text-secondary fw-medium">Total Students</small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-6 col-lg-3">
                    <a href="{{ route('admin.panel', ['tab' => 'teachers']) }}" class="text-decoration-none">
                        <div class="card border rounded-4 p-3 bg-white shadow-xs transition-hover">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-success-subtle text-success rounded-3 p-3 fs-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                    <i class="bi bi-person-badge-fill"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold text-navy mb-0 lh-1">{{ $stats['teachers_count'] ?? 0 }}</h3>
                                    <small class="text-secondary fw-medium">Faculty Members</small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-6 col-lg-3">
                    <a href="{{ route('admin.panel', ['tab' => 'academics']) }}" class="text-decoration-none">
                        <div class="card border rounded-4 p-3 bg-white shadow-xs transition-hover">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-warning-subtle text-warning rounded-3 p-3 fs-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                    <i class="bi bi-building-fill"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold text-navy mb-0 lh-1">{{ $stats['departments_count'] ?? 0 }}</h3>
                                    <small class="text-secondary fw-medium">Departments</small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-6 col-lg-3">
                    <a href="{{ route('admin.panel', ['tab' => 'users']) }}" class="text-decoration-none">
                        <div class="card border rounded-4 p-3 bg-white shadow-xs transition-hover">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-info-subtle text-info rounded-3 p-3 fs-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                    <i class="bi bi-person-check-fill"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold text-navy mb-0 lh-1">{{ $stats['users_count'] ?? 0 }}</h3>
                                    <small class="text-secondary fw-medium">Active Users</small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Quick Admin Module Links -->
            <div class="card border rounded-4 shadow-xs bg-white p-4 mb-4">
                <h5 class="fw-bold text-navy mb-3"><i class="bi bi-sliders text-primary me-2"></i>Quick Admin Modules</h5>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.panel', ['tab' => 'users']) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3"><i class="bi bi-person-plus me-1"></i> Manage Users</a>
                    <a href="{{ route('admin.panel', ['tab' => 'students']) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3"><i class="bi bi-mortarboard me-1"></i> Manage Students</a>
                    <a href="{{ route('admin.panel', ['tab' => 'teachers']) }}" class="btn btn-sm btn-outline-success rounded-pill px-3"><i class="bi bi-person-workspace me-1"></i> Manage Teachers</a>
                    <a href="{{ route('admin.panel', ['tab' => 'academics']) }}" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3"><i class="bi bi-book me-1"></i> Depts &amp; Subjects</a>
                    <a href="{{ route('admin.panel', ['tab' => 'exams']) }}" class="btn btn-sm btn-outline-info text-dark rounded-pill px-3"><i class="bi bi-award me-1"></i> Exams &amp; Marks</a>
                    <a href="{{ route('admin.panel', ['tab' => 'attendance']) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3"><i class="bi bi-calendar-check me-1"></i> Attendance</a>
                    <a href="{{ route('admin.panel', ['tab' => 'assignments']) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3"><i class="bi bi-clipboard-check me-1"></i> Assignments ({{ $stats['assignments_count'] ?? 0 }})</a>
                    <a href="{{ route('admin.panel', ['tab' => 'schedule']) }}" class="btn btn-sm btn-outline-danger rounded-pill px-3"><i class="bi bi-megaphone me-1"></i> Timetable &amp; Notices</a>
                </div>
            </div>

            <!-- Departments Table -->
            <div class="card border rounded-4 shadow-xs bg-white mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-navy mb-0">Institute Technologies &amp; Programs</h5>
                    <a href="{{ route('admin.panel', ['tab' => 'academics']) }}" class="btn btn-sm btn-primary rounded-pill px-3">Edit Programs</a>
                </div>
                <div class="card-body px-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Code</th>
                                    <th>Department Name</th>
                                    <th>Enrolled Students</th>
                                    <th>Faculty</th>
                                    <th>Subjects</th>
                                    <th>Explore</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($departments as $dept)
                                    <tr>
                                        <td><span class="badge bg-primary-subtle text-primary fw-bold">{{ $dept->code }}</span></td>
                                        <td class="fw-semibold text-navy">{{ $dept->name }}</td>
                                        <td>{{ $dept->students_count }} enrolled</td>
                                        <td>{{ $dept->teachers_count }} teachers</td>
                                        <td>{{ $dept->subjects_count }} subjects</td>
                                        <td>
                                            <a href="{{ route('departments.show', $dept->code) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Open {{ $dept->code }}</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        {{-- =========================================================
             SHARED INSTITUTIONAL NOTICE BOARD
             ========================================================= --}}
        <div class="card border rounded-4 shadow-xs bg-white p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-navy mb-0">Official College Notice Board</h5>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1">GPI Gilgit</span>
            </div>

            <div class="d-flex flex-column gap-3">
                @forelse($notices ?? $recentNotices ?? [] as $notice)
                    <div class="p-3 rounded-3 bg-light border-start border-primary border-4 shadow-2xs">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <h6 class="fw-bold text-navy mb-0">{{ $notice->title }}</h6>
                            <small class="text-muted">{{ $notice->published_date ? $notice->published_date->format('M d, Y') : 'Recent' }}</small>
                        </div>
                        <p class="text-secondary small mb-0">{{ $notice->content }}</p>
                    </div>
                @empty
                    <p class="text-muted small mb-0">No active notices.</p>
                @endforelse
            </div>
        </div>

    </div>
</div>

{{-- ==================== STUDENT MODALS ==================== --}}
@if(Auth::user()->isStudent())
<div class="modal fade" id="courseOutlineModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 bg-navy text-white">
                <div>
                    <span class="badge bg-primary mb-1" id="coCode">CODE</span>
                    <h5 class="modal-title fw-bold" id="coName">Course Outline</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-secondary small mb-3" id="coDesc"></p>
                <div class="p-3 rounded-3 bg-light small">
                    <div class="mb-1"><strong>Credit Hours:</strong> <span id="coCredits"></span></div>
                    <div class="mb-1"><strong>Marks Distribution:</strong> <span id="coMarks"></span></div>
                    <div><strong>Instructor(s):</strong> <span id="coTeachers"></span></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="submitAssignmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 bg-navy text-white">
                <div>
                    <small class="text-white-50 d-block" id="saSubject"></small>
                    <h5 class="modal-title fw-bold" id="saTitle">Submit Assignment</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="submitAssignmentForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Upload Solution File (PDF, ZIP, SQL, DOCX, Image)</label>
                        <input type="file" name="submission_file" class="form-control form-control-sm">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Submission Notes / Summary</label>
                        <textarea name="submission_notes" id="saNotes" rows="3" class="form-control form-control-sm" placeholder="Describe your work or paste notes..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Submit Assignment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

{{-- ==================== TEACHER MODALS ==================== --}}
@if(Auth::user()->isTeacher())
<div class="modal fade" id="teacherAttendanceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 bg-navy text-white">
                <h5 class="modal-title fw-bold"><i class="bi bi-calendar-check me-2 text-warning"></i>Mark Daily Attendance</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('dashboard.attendance.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Subject *</label>
                        <select name="subject_id" id="taSubjectSelect" class="form-select form-select-sm" required>
                            @foreach($actionSubjects as $sub)
                                <option value="{{ $sub->id }}">{{ $sub->code }} - {{ $sub->name }} ({{ $sub->year }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Student *</label>
                        <select name="student_id" class="form-select form-select-sm" required>
                            @foreach($studentsInDept as $st)
                                <option value="{{ $st->id }}">{{ $st->user?->name }} (Roll {{ $st->roll_number }} - {{ $st->year }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Date *</label>
                            <input type="date" name="date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Status *</label>
                            <select name="status" class="form-select form-select-sm" required>
                                <option value="present">Present</option>
                                <option value="absent">Absent</option>
                                <option value="leave">Leave</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Remarks</label>
                        <input type="text" name="remarks" class="form-control form-control-sm" placeholder="Optional">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Save Attendance</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="teacherMarksModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 bg-navy text-white">
                <h5 class="modal-title fw-bold"><i class="bi bi-award me-2 text-warning"></i>Record Examination Marks</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('dashboard.marks.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    @if($exams->isNotEmpty())
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Exam</label>
                        <select name="exam_id" class="form-select form-select-sm">
                            @foreach($exams as $ex)
                                <option value="{{ $ex->id }}">{{ $ex->title }} ({{ $ex->year }})</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Subject *</label>
                        <select name="subject_id" id="tmSubjectSelect" class="form-select form-select-sm" required>
                            @foreach($actionSubjects as $sub)
                                <option value="{{ $sub->id }}">{{ $sub->code }} - {{ $sub->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Student *</label>
                        <select name="student_id" class="form-select form-select-sm" required>
                            @foreach($studentsInDept as $st)
                                <option value="{{ $st->id }}">{{ $st->user?->name }} (Roll {{ $st->roll_number }} - {{ $st->year }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Total Marks *</label>
                            <input type="number" name="total_marks" class="form-control form-control-sm" value="100" min="1" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Obtained Marks *</label>
                            <input type="number" name="obtained_marks" step="0.5" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Remarks</label>
                        <input type="text" name="remarks" class="form-control form-control-sm" placeholder="Optional">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold">Save Marks</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="teacherAssignmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 bg-navy text-white">
                <h5 class="modal-title fw-bold"><i class="bi bi-clipboard-plus me-2 text-warning"></i>Publish Assignment</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('dashboard.assignments.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Subject *</label>
                        <select name="subject_id" id="tasSubjectSelect" class="form-select form-select-sm" required>
                            @foreach($actionSubjects as $sub)
                                <option value="{{ $sub->id }}">{{ $sub->code }} - {{ $sub->name }} ({{ $sub->year }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Title *</label>
                        <input type="text" name="title" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Instructions</label>
                        <textarea name="description" rows="2" class="form-control form-control-sm"></textarea>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-7">
                            <label class="form-label small fw-semibold">Due Date *</label>
                            <input type="date" name="due_date" class="form-control form-control-sm" value="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
                        </div>
                        <div class="col-5">
                            <label class="form-label small fw-semibold">Total Marks *</label>
                            <input type="number" name="total_marks" class="form-control form-control-sm" value="25" min="1" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Publish</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="teacherNoticeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 bg-navy text-white">
                <h5 class="modal-title fw-bold"><i class="bi bi-megaphone me-2 text-warning"></i>Post Notice</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('dashboard.notices.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Audience *</label>
                        <select name="target_audience" class="form-select form-select-sm" required>
                            <option value="students">Students</option>
                            <option value="parents">Parents</option>
                            <option value="all">All</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Title *</label>
                        <input type="text" name="title" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Message *</label>
                        <textarea name="content" rows="3" class="form-control form-control-sm" required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Post Notice</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<script>
    function openStudentTab(tabId) {
        const btn = document.getElementById(tabId);
        if (btn && window.bootstrap && bootstrap.Tab) {
            bootstrap.Tab.getOrCreateInstance(btn).show();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } else if (btn) {
            btn.click();
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const urlParams = new URLSearchParams(window.location.search);
        const tab = urlParams.get('tab');
        if (tab) {
            const tabMap = {
                'courses': 'student-courses-tab',
                'subjects': 'student-courses-tab',
                'assignments': 'student-assignments-tab',
                'assignment': 'student-assignments-tab',
                'attendance': 'student-attendance-tab',
                'results': 'student-results-tab',
                'result': 'student-results-tab',
                'timetable': 'student-timetable-tab',
                'notices': 'student-notices-tab',
                'profile': 'student-profile-tab'
            };
            if (tabMap[tab]) {
                openStudentTab(tabMap[tab]);
            }
        }

        const coEl = document.getElementById('courseOutlineModal');
        const coModal = coEl ? new bootstrap.Modal(coEl) : null;
        document.querySelectorAll('.view-syllabus-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.getElementById('coCode').textContent = this.dataset.code || '';
                document.getElementById('coName').textContent = this.dataset.name || '';
                document.getElementById('coDesc').textContent = this.dataset.desc || '';
                document.getElementById('coCredits').textContent = (this.dataset.credits || '') + ' Credit Hours';
                document.getElementById('coMarks').textContent = this.dataset.marks || '';
                document.getElementById('coTeachers').textContent = this.dataset.teachers || '';
                coModal?.show();
            });
        });

        const saEl = document.getElementById('submitAssignmentModal');
        const saModal = saEl ? new bootstrap.Modal(saEl) : null;
        document.querySelectorAll('.open-submit-modal-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.getElementById('submitAssignmentForm').action = this.dataset.action;
                document.getElementById('saTitle').textContent = this.dataset.title || 'Submit Assignment';
                document.getElementById('saSubject').textContent = this.dataset.subject || '';
                document.getElementById('saNotes').value = this.dataset.notes || '';
                saModal?.show();
            });
        });

        const attModalEl = document.getElementById('teacherAttendanceModal');
        const attModal = attModalEl ? new bootstrap.Modal(attModalEl) : null;
        document.querySelectorAll('.teacher-quick-att').forEach(btn => {
            btn.addEventListener('click', function () {
                const sel = document.getElementById('taSubjectSelect');
                if (sel) sel.value = this.dataset.subjectId;
                attModal?.show();
            });
        });

        const markModalEl = document.getElementById('teacherMarksModal');
        const markModal = markModalEl ? new bootstrap.Modal(markModalEl) : null;
        document.querySelectorAll('.teacher-quick-mark').forEach(btn => {
            btn.addEventListener('click', function () {
                const sel = document.getElementById('tmSubjectSelect');
                if (sel) sel.value = this.dataset.subjectId;
                markModal?.show();
            });
        });

        const assignModalEl = document.getElementById('teacherAssignmentModal');
        const assignModal = assignModalEl ? new bootstrap.Modal(assignModalEl) : null;
        document.querySelectorAll('.teacher-quick-assign').forEach(btn => {
            btn.addEventListener('click', function () {
                const sel = document.getElementById('tasSubjectSelect');
                if (sel) sel.value = this.dataset.subjectId;
                assignModal?.show();
            });
        });
    });
</script>
@endsection
