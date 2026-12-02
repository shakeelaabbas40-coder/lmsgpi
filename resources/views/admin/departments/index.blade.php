@extends('layouts.app')

@section('content')
<div class="py-4 py-lg-5 bg-light-subtle flex-grow-1">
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

        <!-- Admin Header -->
        <div class="card border-0 rounded-4 shadow-sm overflow-hidden mb-4 bg-navy text-white">
            <div class="card-body p-4 p-md-5 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div>
                    <span class="badge bg-primary rounded-pill px-3 py-1-5 fw-semibold mb-2">Admin Department Management</span>
                    <h2 class="fw-bold text-white mb-1">Departments, Academic Years &amp; Analytics</h2>
                    <p class="text-white-50 mb-0 small">Create or edit departments, manage academic years, enroll students, assign faculty, add subjects, and inspect department-wise reports.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('departments.index') }}" class="btn btn-outline-light rounded-pill px-4 py-2 fw-semibold">
                        <i class="bi bi-grid-fill me-1"></i> Public Departments View
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-light rounded-pill px-4 py-2 fw-semibold text-primary">
                        <i class="bi bi-speedometer2 me-1"></i> Admin Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <ul class="nav nav-pills custom-portal-tabs mb-4 gap-2 flex-nowrap overflow-x-auto pb-2" role="tablist">
            <li class="nav-item"><button class="nav-link active rounded-pill px-4 py-2 fw-semibold" data-bs-toggle="pill" data-bs-target="#admin-reports" type="button"><i class="bi bi-bar-chart-fill me-1-5"></i> Reports &amp; Overview</button></li>
            <li class="nav-item"><button class="nav-link rounded-pill px-4 py-2 fw-semibold" data-bs-toggle="pill" data-bs-target="#admin-depts" type="button"><i class="bi bi-building-add me-1-5"></i> Departments &amp; Years</button></li>
            <li class="nav-item"><button class="nav-link rounded-pill px-4 py-2 fw-semibold" data-bs-toggle="pill" data-bs-target="#admin-students" type="button"><i class="bi bi-person-plus-fill me-1-5"></i> Enroll Student</button></li>
            <li class="nav-item"><button class="nav-link rounded-pill px-4 py-2 fw-semibold" data-bs-toggle="pill" data-bs-target="#admin-faculty" type="button"><i class="bi bi-person-workspace me-1-5"></i> Teachers &amp; Subjects</button></li>
            <li class="nav-item"><button class="nav-link rounded-pill px-4 py-2 fw-semibold" data-bs-toggle="pill" data-bs-target="#admin-schedule" type="button"><i class="bi bi-calendar-plus me-1-5"></i> Timetable &amp; Notices</button></li>
        </ul>

        <div class="tab-content">
            <!-- TAB 1: REPORTS & OVERVIEW -->
            <div class="tab-pane fade show active" id="admin-reports" role="tabpanel">
                <div class="card border rounded-4 shadow-xs bg-white p-4 mb-4">
                    <h5 class="fw-bold text-navy mb-3"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Department-Wise Academic Reports</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Code</th>
                                    <th>Department Name</th>
                                    <th>Students</th>
                                    <th>Teachers</th>
                                    <th>Subjects</th>
                                    <th>Assignments</th>
                                    <th>Avg Attendance</th>
                                    <th>Avg Marks</th>
                                    <th>Explore</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reports as $row)
                                    @php $d = $row['department']; @endphp
                                    <tr>
                                        <td><span class="badge bg-{{ $d->colorTheme() }} {{ $d->colorTheme() === 'warning' ? 'text-dark' : 'text-white' }} fw-bold">{{ $d->code }}</span></td>
                                        <td class="fw-semibold text-navy">{{ $d->name }}</td>
                                        <td>{{ $row['students_count'] }}</td>
                                        <td>{{ $row['teachers_count'] }}</td>
                                        <td>{{ $row['subjects_count'] }}</td>
                                        <td>{{ $row['assignments_count'] }}</td>
                                        <td><span class="badge bg-success-subtle text-success">{{ $row['attendance_rate'] }}%</span></td>
                                        <td><span class="badge bg-primary-subtle text-primary">{{ $row['avg_marks'] }}%</span></td>
                                        <td>
                                            <a href="{{ route('departments.show', $d->code) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Open</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 2: ADD / EDIT DEPARTMENTS & ACADEMIC YEARS -->
            <div class="tab-pane fade" id="admin-depts" role="tabpanel">
                <div class="row g-4">
                    <div class="col-lg-5">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs">
                            <h5 class="fw-bold text-navy mb-3"><i class="bi bi-plus-circle text-primary me-2"></i>Add New Department</h5>
                            <form action="{{ route('admin.departments.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Department Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="e.g. Mechanical Technology" required>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Code</label>
                                        <input type="text" name="code" class="form-control" placeholder="e.g. MT" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Duration (Years)</label>
                                        <input type="number" name="duration_years" class="form-control" value="3" min="1" max="5" required>
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Color Theme</label>
                                        <select name="color_theme" class="form-select">
                                            <option value="primary">Primary Blue</option>
                                            <option value="warning">Amber / Gold</option>
                                            <option value="success">Emerald Green</option>
                                            <option value="info">Cyan Info</option>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Bootstrap Icon</label>
                                        <input type="text" name="icon" class="form-control" value="bi-gear-fill" placeholder="bi-laptop">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Short Description</label>
                                    <textarea name="description" class="form-control" rows="2" placeholder="Describe the department program..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 rounded-pill fw-semibold">Create Department</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs">
                            <h5 class="fw-bold text-navy mb-3"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Existing Departments</h5>
                            <div class="d-flex flex-column gap-3">
                                @foreach($departments as $dept)
                                    <form action="{{ route('admin.departments.update', $dept) }}" method="POST" class="p-3 rounded-4 bg-light border">
                                        @csrf
                                        @method('PUT')
                                        <div class="row g-2 align-items-center mb-2">
                                            <div class="col-md-5">
                                                <input type="text" name="name" class="form-control form-control-sm fw-semibold" value="{{ $dept->name }}" required>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" name="code" class="form-control form-control-sm" value="{{ $dept->code }}" required>
                                            </div>
                                            <div class="col-md-3">
                                                <select name="color_theme" class="form-select form-select-sm">
                                                    @foreach(['primary','warning','success','info','danger'] as $c)
                                                        <option value="{{ $c }}" @selected($dept->colorTheme() === $c)>{{ ucfirst($c) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="number" name="duration_years" class="form-control form-control-sm" value="{{ $dept->duration_years }}" min="1" max="5">
                                            </div>
                                        </div>
                                        <div class="row g-2 align-items-center">
                                            <div class="col-md-7">
                                                <input type="text" name="description" class="form-control form-control-sm" value="{{ $dept->description }}">
                                            </div>
                                            <div class="col-md-2 form-check ms-2">
                                                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="active_{{ $dept->id }}" @checked($dept->is_active)>
                                                <label class="form-check-label small" for="active_{{ $dept->id }}">Active</label>
                                            </div>
                                            <div class="col-md-2 ms-auto">
                                                <button type="submit" class="btn btn-sm btn-outline-primary w-100 rounded-pill">Save</button>
                                            </div>
                                        </div>
                                    </form>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 3: ENROLL STUDENT TO DEPARTMENT & YEAR -->
            <div class="tab-pane fade" id="admin-students" role="tabpanel">
                <div class="card border rounded-4 p-4 bg-white shadow-xs">
                    <h5 class="fw-bold text-navy mb-3"><i class="bi bi-person-plus-fill text-primary me-2"></i>Add Student to Specific Department &amp; Academic Year</h5>
                    <form action="{{ route('admin.departments.students.store') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Department</label>
                            <select name="department_id" class="form-select" required>
                                @foreach($departments->where('is_active', true) as $d)
                                    <option value="{{ $d->id }}">{{ $d->name }} ({{ $d->code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Academic Year</label>
                            <select name="year" class="form-select" required>
                                <option value="1st Year">1st Year</option>
                                <option value="2nd Year">2nd Year</option>
                                <option value="3rd Year">3rd Year</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Roll Number</label>
                            <input type="text" name="roll_number" class="form-control" placeholder="e.g. 15" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Full Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Student Full Name" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="student@gpi.edu.pk" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Session</label>
                            <input type="text" name="session" class="form-control" value="2024-2026">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Enroll Student</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- TAB 4: ASSIGN TEACHER & ADD SUBJECT -->
            <div class="tab-pane fade" id="admin-faculty" role="tabpanel">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs h-100">
                            <h5 class="fw-bold text-navy mb-3"><i class="bi bi-person-check-fill text-primary me-2"></i>Assign Teacher to Department &amp; Subject</h5>
                            <form action="{{ route('admin.departments.teachers.assign') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Select Teacher</label>
                                    <select name="teacher_id" class="form-select" required>
                                        @foreach($allTeachers as $t)
                                            <option value="{{ $t->id }}">{{ $t->user?->name }} ({{ $t->department?->code ?? 'Unassigned' }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Target Department</label>
                                    <select name="department_id" class="form-select" required>
                                        @foreach($departments as $d)
                                            <option value="{{ $d->id }}">{{ $d->name }} ({{ $d->code }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Assign Subject (Optional)</label>
                                    <select name="subject_id" class="form-select">
                                        <option value="">-- Department Assignment Only --</option>
                                        @foreach($departments as $d)
                                            @foreach($d->subjects as $s)
                                                <option value="{{ $s->id }}">[{{ $d->code }} {{ $s->year }}] {{ $s->code }} - {{ $s->name }}</option>
                                            @endforeach
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 rounded-pill fw-semibold">Assign Teacher</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs h-100">
                            <h5 class="fw-bold text-navy mb-3"><i class="bi bi-journal-plus text-primary me-2"></i>Add New Subject</h5>
                            <form action="{{ route('admin.departments.subjects.store') }}" method="POST">
                                @csrf
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Department</label>
                                        <select name="department_id" class="form-select" required>
                                            @foreach($departments->where('is_active', true) as $d)
                                                <option value="{{ $d->id }}">{{ $d->code }} - {{ $d->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Academic Year</label>
                                        <select name="year" class="form-select" required>
                                            <option value="1st Year">1st Year</option>
                                            <option value="2nd Year">2nd Year</option>
                                            <option value="3rd Year">3rd Year</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-4">
                                        <label class="form-label small fw-semibold">Subject Code</label>
                                        <input type="text" name="code" class="form-control" placeholder="CIT-105" required>
                                    </div>
                                    <div class="col-8">
                                        <label class="form-label small fw-semibold">Subject Title</label>
                                        <input type="text" name="name" class="form-control" placeholder="Introduction to AI" required>
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-4">
                                        <label class="form-label small fw-semibold">Credit Hrs</label>
                                        <input type="number" name="credit_hours" class="form-control" value="3" min="1" max="10" required>
                                    </div>
                                    <div class="col-8">
                                        <label class="form-label small fw-semibold">Assign Teacher (Optional)</label>
                                        <select name="teacher_id" class="form-select">
                                            <option value="">-- Select Later --</option>
                                            @foreach($allTeachers as $t)
                                                <option value="{{ $t->id }}">{{ $t->user?->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 rounded-pill fw-semibold">Add Subject</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 5: TIMETABLE & NOTICES -->
            <div class="tab-pane fade" id="admin-schedule" role="tabpanel">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs h-100">
                            <h5 class="fw-bold text-navy mb-3"><i class="bi bi-clock-history text-primary me-2"></i>Add Class Timetable Slot</h5>
                            <form action="{{ route('admin.departments.timetables.store') }}" method="POST">
                                @csrf
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Department</label>
                                        <select name="department_id" class="form-select" required>
                                            @foreach($departments->where('is_active', true) as $d)
                                                <option value="{{ $d->id }}">{{ $d->code }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Academic Year</label>
                                        <select name="year" class="form-select" required>
                                            <option value="1st Year">1st Year</option>
                                            <option value="2nd Year">2nd Year</option>
                                            <option value="3rd Year">3rd Year</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Subject</label>
                                    <select name="subject_id" class="form-select" required>
                                        @foreach($departments as $d)
                                            @foreach($d->subjects as $s)
                                                <option value="{{ $s->id }}">[{{ $d->code }} {{ $s->year }}] {{ $s->code }} - {{ $s->name }}</option>
                                            @endforeach
                                        @endforeach
                                    </select>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Day</label>
                                        <select name="day_of_week" class="form-select" required>
                                            @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day)
                                                <option value="{{ $day }}">{{ $day }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Period (1-8)</label>
                                        <input type="number" name="period_number" class="form-control" value="1" min="1" max="8" required>
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Start Time</label>
                                        <input type="text" name="start_time" class="form-control" value="09:20 AM" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">End Time</label>
                                        <input type="text" name="end_time" class="form-control" value="10:05 AM" required>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 rounded-pill fw-semibold">Save Timetable Slot</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs h-100">
                            <h5 class="fw-bold text-navy mb-3"><i class="bi bi-megaphone-fill text-primary me-2"></i>Publish Department Notice</h5>
                            <form action="{{ route('admin.departments.notices.store') }}" method="POST">
                                @csrf
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Department</label>
                                        <select name="department_id" class="form-select">
                                            <option value="">All Departments (Global)</option>
                                            @foreach($departments->where('is_active', true) as $d)
                                                <option value="{{ $d->id }}">{{ $d->code }} - {{ $d->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Year (Optional)</label>
                                        <select name="year" class="form-select">
                                            <option value="">All Years</option>
                                            <option value="1st Year">1st Year</option>
                                            <option value="2nd Year">2nd Year</option>
                                            <option value="3rd Year">3rd Year</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Audience</label>
                                    <select name="target_audience" class="form-select" required>
                                        <option value="all">All</option>
                                        <option value="students">Students</option>
                                        <option value="teachers">Teachers</option>
                                        <option value="parents">Parents</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Title</label>
                                    <input type="text" name="title" class="form-control" placeholder="Notice heading" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Content</label>
                                    <textarea name="content" class="form-control" rows="3" placeholder="Notice message..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 rounded-pill fw-semibold">Publish Notice</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
