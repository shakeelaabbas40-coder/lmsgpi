@extends('layouts.app')

@section('content')
<div class="py-4 py-lg-5 bg-light-subtle flex-grow-1">
    <div class="container-xl">

        {{-- =========================================================
             1. STUDENT PORTAL (e.g. Shakeela - Roll No: 03, CIT 3rd Year)
             ========================================================= --}}
        @if (Auth::user()->isStudent())
            <!-- Student Header Banner -->
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden mb-4 bg-navy text-white position-relative">
                <div class="card-body p-4 p-md-5 position-relative z-1">
                    <div class="row align-items-center g-3">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="bg-primary text-white rounded-circle fs-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 60px; height: 60px;">
                                    <i class="bi bi-mortarboard-fill"></i>
                                </div>
                                <div>
                                    <span class="badge bg-primary rounded-pill px-3 py-1 small fw-semibold mb-1">Student Portal &bull; DAE Third Year</span>
                                    <h2 class="fw-bold mb-0 text-white">{{ Auth::user()->name }}</h2>
                                    <small class="text-white-50">Registration No: <strong>{{ $student->registration_number ?? 'GPI-CIT-2024-003' }}</strong></small>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-2 gap-md-4 text-white-50 small">
                                <div><i class="bi bi-person-badge text-primary me-1"></i> Roll No: <strong class="text-white">{{ $student->roll_number ?? '03' }}</strong></div>
                                <div><i class="bi bi-building text-primary me-1"></i> Department: <strong class="text-white">{{ $student->department->name ?? 'Computer Information Technology (CIT)' }}</strong></div>
                                <div><i class="bi bi-calendar3 text-primary me-1"></i> Session: <strong class="text-white">{{ $student->session ?? '2024-2026' }}</strong></div>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <div class="bg-white bg-opacity-10 rounded-3 p-3 text-center d-inline-block mb-2">
                                <small class="text-white-50 d-block mb-1">Project Supervisor</small>
                                <strong class="text-white d-block">Chand Safi</strong>
                                <small class="text-primary-light">Co-Supervisor: Inzamam</small>
                            </div>
                            @if($student && $student->department)
                                <div>
                                    <a href="{{ route('departments.year', [$student->department->code, \Illuminate\Support\Str::slug($student->year)]) }}" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold shadow-sm">
                                        <i class="bi bi-building me-1"></i> Open {{ $student->department->code }} {{ $student->year }} Portal
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Student Navigation Pills / Tabs -->
            <ul class="nav nav-pills custom-portal-tabs mb-4 gap-2 flex-nowrap overflow-x-auto pb-2" id="studentTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-pill px-4 py-2 fw-semibold" id="student-overview-tab" data-bs-toggle="pill" data-bs-target="#student-overview" type="button" role="tab">
                        <i class="bi bi-grid-fill me-1-5"></i> Dashboard Overview
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-4 py-2 fw-semibold" id="student-courses-tab" data-bs-toggle="pill" data-bs-target="#student-courses" type="button" role="tab">
                        <i class="bi bi-book-half me-1-5"></i> My Courses ({{ $subjects->count() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-4 py-2 fw-semibold" id="student-assignments-tab" data-bs-toggle="pill" data-bs-target="#student-assignments" type="button" role="tab">
                        <i class="bi bi-clipboard-check-fill me-1-5"></i> Assignments (3)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-4 py-2 fw-semibold" id="student-attendance-tab" data-bs-toggle="pill" data-bs-target="#student-attendance" type="button" role="tab">
                        <i class="bi bi-calendar-check-fill me-1-5"></i> Attendance Report
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-4 py-2 fw-semibold" id="student-results-tab" data-bs-toggle="pill" data-bs-target="#student-results" type="button" role="tab">
                        <i class="bi bi-award-fill me-1-5"></i> Examination Results
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-4 py-2 fw-semibold" id="student-notices-tab" data-bs-toggle="pill" data-bs-target="#student-notices" type="button" role="tab">
                        <i class="bi bi-bell-fill me-1-5"></i> College Notices ({{ $notices->count() }})
                    </button>
                </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content" id="studentTabsContent">
                <!-- TAB 1: OVERVIEW -->
                <div class="tab-pane fade show active" id="student-overview" role="tabpanel">
                    <!-- Key Metric Cards -->
                    <div class="row g-3 g-lg-4 mb-4">
                        <div class="col-6 col-lg-3">
                            <div class="card border rounded-4 p-3 bg-white shadow-xs transition-hover">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-success-subtle text-success rounded-3 p-3 fs-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                        <i class="bi bi-check2-circle"></i>
                                    </div>
                                    <div>
                                        <h3 class="fw-bold text-navy mb-0 lh-1">{{ $student ? $student->attendancePercentage() : 100 }}%</h3>
                                        <small class="text-secondary fw-medium">Attendance Rate</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-lg-3">
                            <div class="card border rounded-4 p-3 bg-white shadow-xs transition-hover">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-primary-subtle text-primary rounded-3 p-3 fs-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                        <i class="bi bi-book"></i>
                                    </div>
                                    <div>
                                        <h3 class="fw-bold text-navy mb-0 lh-1">{{ $subjects->count() }}</h3>
                                        <small class="text-secondary fw-medium">Enrolled Subjects</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-lg-3">
                            <div class="card border rounded-4 p-3 bg-white shadow-xs transition-hover">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-warning-subtle text-warning rounded-3 p-3 fs-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                        <i class="bi bi-trophy-fill"></i>
                                    </div>
                                    <div>
                                        <h3 class="fw-bold text-navy mb-0 lh-1">A+</h3>
                                        <small class="text-secondary fw-medium">Term Standing</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-lg-3">
                            <div class="card border rounded-4 p-3 bg-white shadow-xs transition-hover">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-info-subtle text-info rounded-3 p-3 fs-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                        <i class="bi bi-bell-fill"></i>
                                    </div>
                                    <div>
                                        <h3 class="fw-bold text-navy mb-0 lh-1">{{ $notices->count() }}</h3>
                                        <small class="text-secondary fw-medium">Active Notices</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Subjects Summary & Mid-Term Score Overview -->
                    <div class="row g-4 mb-4">
                        <div class="col-lg-7">
                            <div class="card border rounded-4 shadow-xs bg-white p-4 h-100">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="fw-bold text-navy mb-0">DAE Third Year Subjects</h5>
                                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="document.getElementById('student-courses-tab').click()">View Details</button>
                                </div>
                                <div class="list-group list-group-flush">
                                    @foreach($subjects as $sub)
                                        <div class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="badge bg-primary-subtle text-primary p-2 fs-6 rounded-3">{{ $sub->code }}</div>
                                                <div>
                                                    <h6 class="fw-bold text-navy mb-0">{{ $sub->name }}</h6>
                                                    <small class="text-muted">{{ $sub->credit_hours }} Credit Hours &bull; Theory: {{ $sub->theory_marks }} | Practical: {{ $sub->practical_marks }}</small>
                                                </div>
                                            </div>
                                            <span class="badge bg-light text-secondary border rounded-pill px-3 py-1-5">Enrolled</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="card border rounded-4 shadow-xs bg-white p-4 h-100">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="fw-bold text-navy mb-0">Attendance Status</h5>
                                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">Satisfactory</span>
                                </div>
                                <div class="text-center py-3">
                                    <div class="display-4 fw-bolder text-primary mb-1">{{ $student ? $student->attendancePercentage() : 100 }}%</div>
                                    <p class="text-secondary small mb-3">Attendance requirement is 75% for DAE Board Exams</p>
                                    <div class="progress rounded-pill mb-4" style="height: 10px;">
                                        <div class="progress-bar bg-success rounded-pill" role="progressbar" style="width: {{ $student ? $student->attendancePercentage() : 100 }}%"></div>
                                    </div>
                                    <button class="btn btn-primary rounded-pill w-100 py-2 fw-semibold" onclick="document.getElementById('student-attendance-tab').click()">
                                        <i class="bi bi-calendar3 me-1"></i> View Attendance Sheet
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: MY COURSES -->
                <div class="tab-pane fade" id="student-courses" role="tabpanel">
                    <div class="card border rounded-4 shadow-xs bg-white p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h5 class="fw-bold text-navy mb-1">Curriculum & Course Information</h5>
                                <p class="text-secondary small mb-0">Department of Information Technology &bull; DAE 3rd Year (Class 2024-2026)</p>
                            </div>
                            <span class="badge bg-primary rounded-pill px-3 py-2">4 Enrolled Subjects</span>
                        </div>

                        <div class="row g-4">
                            @foreach($subjects as $sub)
                                <div class="col-md-6">
                                    <div class="card border rounded-4 p-4 h-100 shadow-xs bg-light">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <span class="badge bg-primary text-white fw-bold px-3 py-1-5 rounded-pill">{{ $sub->code }}</span>
                                            <span class="badge bg-white text-secondary border rounded-pill">{{ $sub->credit_hours }} Cr. Hrs</span>
                                        </div>
                                        <h5 class="fw-bold text-navy mb-2">{{ $sub->name }}</h5>
                                        <p class="text-secondary small mb-3">{{ $sub->description }}</p>

                                        <div class="border-top pt-3 mt-auto d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="bi bi-file-earmark-text me-1"></i> Marks: {{ $sub->theory_marks }} Th + {{ $sub->practical_marks }} Pr
                                            </small>
                                            <button class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="alert('Course syllabus downloaded successfully.');">
                                                <i class="bi bi-download me-1"></i> Syllabus
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- TAB: ASSIGNMENTS (Task Submissions, Deadlines & Grades) -->
                <div class="tab-pane fade" id="student-assignments" role="tabpanel">
                    <div class="card border rounded-4 shadow-xs bg-white p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                            <div>
                                <h5 class="fw-bold text-navy mb-1">Academic Assignments &amp; Project Tasks</h5>
                                <p class="text-secondary small mb-0">DAE Session 2024-2026 &bull; Department of Information Technology</p>
                            </div>
                            <button class="btn btn-primary rounded-pill px-3 py-2 btn-sm fw-semibold shadow-xs" onclick="alert('Assignment Submission Portal: Choose your assignment row below to upload your file.')">
                                <i class="bi bi-cloud-arrow-up-fill me-1"></i> Submit New Assignment
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Course</th>
                                        <th>Assignment Title</th>
                                        <th>Supervisor / Faculty</th>
                                        <th>Due Date</th>
                                        <th class="text-center">Marks</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="badge bg-primary-subtle text-primary fw-bold">CIT-314</span></td>
                                        <td>
                                            <strong class="text-navy d-block">Web Application Prototype (LMS)</strong>
                                            <small class="text-muted">Develop responsive Blade templates &amp; student portal modules</small>
                                        </td>
                                        <td>Chand Safi</td>
                                        <td class="text-danger fw-semibold"><i class="bi bi-clock me-1"></i> 30 Nov, 2026</td>
                                        <td class="text-center fw-bold text-success">24 / 25</td>
                                        <td class="text-center"><span class="badge bg-success rounded-pill px-3 py-1">Submitted &amp; Graded</span></td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-outline-success rounded-pill px-3" onclick="alert('Grade: A+ (24/25) | Feedback: Excellent implementation of Student Portal & modern clean UI!')">
                                                <i class="bi bi-check2-circle me-1"></i> View Feedback
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-primary-subtle text-primary fw-bold">CIT-324</span></td>
                                        <td>
                                            <strong class="text-navy d-block">Database Normalization &amp; ERD</strong>
                                            <small class="text-muted">Submit 3NF schema design &amp; student table migration</small>
                                        </td>
                                        <td>Inzamam</td>
                                        <td class="text-warning-emphasis fw-semibold"><i class="bi bi-clock me-1"></i> 05 Dec, 2026</td>
                                        <td class="text-center text-muted">-- / 20</td>
                                        <td class="text-center"><span class="badge bg-warning text-dark rounded-pill px-3 py-1">Pending Submission</span></td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-primary rounded-pill px-3" onclick="alert('Upload Solution: Attach your .sql or .pdf file for Database Normalization.')">
                                                <i class="bi bi-upload me-1"></i> Upload File
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-primary-subtle text-primary fw-bold">CIT-334</span></td>
                                        <td>
                                            <strong class="text-navy d-block">Cisco Packet Tracer Subnetting</strong>
                                            <small class="text-muted">Configure RIPv2 &amp; OSPF across 4 campus subnets</small>
                                        </td>
                                        <td>Hardware Lab Engr.</td>
                                        <td class="text-secondary fw-semibold"><i class="bi bi-clock me-1"></i> 12 Dec, 2026</td>
                                        <td class="text-center text-muted">-- / 15</td>
                                        <td class="text-center"><span class="badge bg-info-subtle text-info rounded-pill px-3 py-1">In Progress</span></td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="alert('Network Packet Tracer template downloaded.')">
                                                <i class="bi bi-download me-1"></i> Download .pkt
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge bg-primary-subtle text-primary fw-bold">Gen-311</span></td>
                                        <td>
                                            <strong class="text-navy d-block">Technical Report on IT Infrastructure</strong>
                                            <small class="text-muted">Formal executive summary &amp; lab report presentation</small>
                                        </td>
                                        <td>General Dept</td>
                                        <td class="text-muted"><i class="bi bi-calendar-check me-1"></i> 15 Nov, 2026</td>
                                        <td class="text-center fw-bold text-success">18 / 20</td>
                                        <td class="text-center"><span class="badge bg-secondary rounded-pill px-3 py-1">Completed</span></td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="alert('Report verified and archived by department head.')">
                                                <i class="bi bi-file-earmark-check me-1"></i> Archived
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- TAB 3: ATTENDANCE -->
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

                <!-- TAB 4: RESULTS -->
                <div class="tab-pane fade" id="student-results" role="tabpanel">
                    <div class="card border rounded-4 shadow-xs bg-white p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                            <div>
                                <h5 class="fw-bold text-navy mb-1">DAE Mid-Term Examination 2026 Results</h5>
                                <p class="text-secondary small mb-0">Government Polytechnic Institute, Gilgit &bull; Official Transcript</p>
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
                                            $pct = round(($m->obtained_marks / $m->total_marks) * 100, 1);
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
                                            <td colspan="7" class="text-center py-4 text-muted">No examination results available.</td>
                                        </tr>
                                    @endforelse
                                    @if($marks->count() > 0)
                                        <tr class="table-light fw-bold">
                                            <td colspan="2" class="text-end text-navy">Total Aggregate:</td>
                                            <td class="text-center">{{ (int)$totMax }}</td>
                                            <td class="text-center text-primary">{{ $totObt }}</td>
                                            <td class="text-center">{{ round(($totObt / $totMax) * 100, 1) }}%</td>
                                            <td class="text-center"><span class="badge bg-primary rounded-pill px-3">Pass (A+)</span></td>
                                            <td>Qualified</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- TAB 5: NOTICES -->
                <div class="tab-pane fade" id="student-notices" role="tabpanel">
                    <div class="card border rounded-4 shadow-xs bg-white p-4 mb-4">
                        <h5 class="fw-bold text-navy mb-3">Academic Notices & Announcements</h5>
                        <div class="d-flex flex-column gap-3">
                            @foreach($notices as $n)
                                <div class="p-4 rounded-4 bg-light border-start border-primary border-4 shadow-2xs">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="fw-bold text-navy mb-0 fs-6">{{ $n->title }}</h6>
                                        <span class="badge bg-primary-subtle text-primary">{{ $n->published_date ? $n->published_date->format('M d, Y') : 'Recent' }}</span>
                                    </div>
                                    <p class="text-secondary small mb-0">{{ $n->content }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

        {{-- =========================================================
             2. TEACHER PORTAL (Chand Safi / Inzamam)
             ========================================================= --}}
        @elseif (Auth::user()->isTeacher())
            <!-- Teacher Header Banner -->
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden mb-4 bg-primary text-white position-relative">
                <div class="card-body p-4 p-md-5 position-relative z-1">
                    <div class="row align-items-center g-3">
                        <div class="col-md-8">
                            <span class="badge bg-white text-primary rounded-pill px-3 py-1 small fw-semibold mb-2">Teacher & Project Supervisor Portal</span>
                            <h2 class="fw-bold mb-1 text-white">{{ Auth::user()->name }}</h2>
                            <p class="text-white-50 mb-0">
                                {{ $teacher->designation ?? 'Senior Instructor' }} &bull; {{ $teacher->department->name ?? 'Department of Information Technology' }}
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-2">Employee ID: {{ $teacher->employee_id ?? 'GPI-T-101' }}</span>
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
                            @forelse($assignedSubjects as $sub)
                                <div class="col-md-6">
                                    <div class="p-3 border rounded-3 bg-light">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="badge bg-primary text-white">{{ $sub->code }}</span>
                                            <small class="text-muted">{{ $sub->credit_hours }} Cr. Hrs</small>
                                        </div>
                                        <h6 class="fw-bold text-navy mb-1">{{ $sub->name }}</h6>
                                        <small class="text-secondary d-block mb-3">DAE {{ $sub->year }}</small>
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-sm btn-outline-primary rounded-pill" onclick="alert('Opening attendance sheet for ' + '{{ $sub->name }}')">
                                                <i class="bi bi-calendar-check me-1"></i> Attendance
                                            </button>
                                            <button class="btn btn-sm btn-outline-success rounded-pill" onclick="alert('Opening marks entry for ' + '{{ $sub->name }}')">
                                                <i class="bi bi-award me-1"></i> Enter Marks
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted small">No subjects currently assigned.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Recent Attendance Marked by Teacher -->
                    <div class="card border rounded-4 shadow-xs bg-white p-4">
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
                </div>

                <div class="col-lg-4">
                    <!-- Faculty Quick Actions -->
                    <div class="card border rounded-4 shadow-xs bg-white p-4 mb-4">
                        <h5 class="fw-bold text-navy mb-3">Supervisor Actions</h5>
                        <div class="d-flex flex-column gap-2">
                            <button class="btn btn-outline-primary py-2-5 text-start rounded-3" onclick="alert('Attendance Sheet opened.')">
                                <i class="bi bi-calendar-check-fill text-primary me-2"></i> Mark Daily Attendance
                            </button>
                            <button class="btn btn-outline-success py-2-5 text-start rounded-3" onclick="alert('Exam Grading Sheet opened.')">
                                <i class="bi bi-file-earmark-bar-graph-fill text-success me-2"></i> Record Examination Marks
                            </button>
                            <button class="btn btn-outline-secondary py-2-5 text-start rounded-3" onclick="alert('Notice Composer opened.')">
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
                                <input type="text" name="specialization" class="form-control form-control-sm" value="{{ $teacher->specialization }}" placeholder="e.g. AI & Data Science">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Experience</label>
                                <input type="text" name="experience" class="form-control form-control-sm" value="{{ $teacher->experience }}" placeholder="e.g. 15 years teaching">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Office / Room</label>
                                <input type="text" name="office" class="form-control form-control-sm" value="{{ $teacher->office }}">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1"><i class="bi bi-linkedin text-primary me-1"></i>LinkedIn URL</label>
                                <input type="url" name="linkedin_url" class="form-control form-control-sm" value="{{ $teacher->linkedin_url }}" placeholder="https://www.linkedin.com/in/...">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1"><i class="bi bi-github me-1"></i>GitHub URL</label>
                                <input type="url" name="github_url" class="form-control form-control-sm" value="{{ $teacher->github_url }}" placeholder="https://github.com/...">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Bio / Objective</label>
                                <textarea name="bio" rows="2" class="form-control form-control-sm">{{ $teacher->bio }}</textarea>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Skills (Comma-separated)</label>
                                <input type="text" name="skills" class="form-control form-control-sm" value="{{ $teacher->skills }}">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Projects (Separate with | )</label>
                                <textarea name="projects" rows="2" class="form-control form-control-sm">{{ $teacher->projects }}</textarea>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Subjects</label>
                                <input type="text" name="subjects_text" class="form-control form-control-sm" value="{{ $teacher->subjects_text }}" placeholder="e.g. CIT-204, CIT-314">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Weekly Schedule</label>
                                <input type="text" name="schedule_text" class="form-control form-control-sm" value="{{ $teacher->schedule_text }}" placeholder="e.g. Mon-Sat (Periods 1-3)">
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
                                <input type="text" name="title" class="form-control form-control-sm" placeholder="Certification Title (e.g. CCNA)" required>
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
                        <h5 class="fw-bold text-navy mb-3">Supervised Students</h5>
                        <div class="list-group list-group-flush">
                            @foreach($studentsInDept as $st)
                                <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong class="text-navy d-block">{{ $st->user->name }}</strong>
                                        <small class="text-muted">Roll No: {{ $st->roll_number }} &bull; DAE 3rd Year</small>
                                    </div>
                                    <span class="badge bg-success-subtle text-success">{{ $st->attendancePercentage() }}%</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

        {{-- =========================================================
             3. PARENT PORTAL
             ========================================================= --}}
        @elseif (Auth::user()->isParent())
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden mb-4 bg-navy text-white position-relative">
                <div class="card-body p-4 p-md-5 position-relative z-1">
                    <span class="badge bg-warning text-dark rounded-pill px-3 py-1 small fw-semibold mb-2">Parent Portal &bull; Academic Progress Monitor</span>
                    <h2 class="fw-bold mb-1 text-white">Welcome, {{ Auth::user()->name }}</h2>
                    <p class="text-white-50 mb-0">Securely monitoring linked child's attendance, marks, and college announcements.</p>
                </div>
            </div>

            @if($child)
                <div class="row g-4 mb-4">
                    <!-- Child Profile -->
                    <div class="col-lg-4">
                        <div class="card border rounded-4 shadow-xs bg-white p-4 h-100">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="bg-primary text-white rounded-circle fs-2 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold text-navy mb-0">{{ $child->user->name }}</h5>
                                    <span class="badge bg-primary-subtle text-primary">Roll No: {{ $child->roll_number }}</span>
                                </div>
                            </div>

                            <ul class="list-unstyled small d-flex flex-column gap-2 text-secondary border-top pt-3 mb-3">
                                <li><strong>Institute:</strong> Govt Polytechnic Institute, Gilgit</li>
                                <li><strong>Department:</strong> {{ $child->department->name }}</li>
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

                    <!-- Child Examination Results Card -->
                    <div class="col-lg-8">
                        <div class="card border rounded-4 shadow-xs bg-white p-4 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold text-navy mb-0">Examination Performance & Marks</h5>
                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">Mid-Term Exam 2026</span>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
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
                                                <td class="fw-semibold text-navy">{{ $m->subject->name }}</td>
                                                <td class="text-center">{{ (int)$m->total_marks }}</td>
                                                <td class="text-center fw-bold text-primary">{{ $m->obtained_marks }}</td>
                                                <td class="text-center"><span class="badge bg-success rounded-pill px-2-5">{{ $m->grade }}</span></td>
                                                <td class="small text-muted">{{ $m->remarks }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5" class="text-center py-3 text-muted">No examination records.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

        {{-- =========================================================
             4. ADMIN PORTAL
             ========================================================= --}}
        @else
            <!-- Admin Top Welcome -->
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden mb-4 bg-navy text-white position-relative">
                <div class="card-body p-4 p-md-5 position-relative z-1 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                    <div>
                        <span class="badge bg-primary rounded-pill px-3 py-1-5 fw-semibold mb-2">Administrator Portal</span>
                        <h2 class="fw-bold mb-1">Government Polytechnic Institute, Gilgit</h2>
                        <p class="text-white-50 mb-0">Centralized Academic, Student, Faculty &amp; Department Administration</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.departments.index') }}" class="btn btn-warning text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                            <i class="bi bi-building-gear me-1"></i> Manage Departments &amp; Reports
                        </a>
                        <a href="{{ route('departments.index') }}" class="btn btn-outline-light rounded-pill px-3 py-2 fw-semibold">
                            <i class="bi bi-grid-fill me-1"></i> Browse Departments
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stats Overview Cards -->
            <div class="row g-3 g-lg-4 mb-4">
                <div class="col-6 col-lg-3">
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
                </div>

                <div class="col-6 col-lg-3">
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
                </div>

                <div class="col-6 col-lg-3">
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
                </div>

                <div class="col-6 col-lg-3">
                    <div class="card border rounded-4 p-3 bg-white shadow-xs transition-hover">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-info-subtle text-info rounded-3 p-3 fs-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                <i class="bi bi-journal-bookmark-fill"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold text-navy mb-0 lh-1">{{ $stats['subjects_count'] ?? 0 }}</h3>
                                <small class="text-secondary fw-medium">Courses / Subjects</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Departments Table -->
            <div class="card border rounded-4 shadow-xs bg-white mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                    <h5 class="fw-bold text-navy mb-0">Institute 3-Year DAE Programs</h5>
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
                                    <th>Duration</th>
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

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Automatic Tab Switcher via URL query (?tab=assignments, ?tab=attendance, etc.)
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
                'notices': 'student-notices-tab'
            };
            if (tabMap[tab]) {
                const targetBtn = document.getElementById(tabMap[tab]);
                if (targetBtn) {
                    targetBtn.click();
                    targetBtn.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        }
    });
</script>
@endsection
