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

        @if(session('student_credentials'))
            @php $sc = session('student_credentials'); @endphp
            <div class="alert alert-info border-2 border-primary rounded-4 shadow-sm mb-4 p-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <span class="badge bg-primary text-white rounded-pill px-3 py-1 mb-2"><i class="bi bi-key-fill me-1"></i> Student Portal Login Ready</span>
                        <h5 class="fw-bold text-navy mb-1">{{ $sc['name'] }} &bull; {{ $sc['department'] }} ({{ $sc['year'] }})</h5>
                        <p class="mb-0 small text-dark">
                            Give these credentials to the student to sign in at <strong>/login</strong>:
                            <span class="d-inline-block ms-2 badge bg-dark text-white fs-6 px-3 py-1">Reg No: {{ $sc['reg_no'] }}</span>
                            <span class="d-inline-block ms-1 badge bg-warning text-dark fs-6 px-3 py-1">Password: {{ $sc['password'] }}</span>
                        </p>
                    </div>
                    <a href="{{ route('login') }}" target="_blank" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold text-nowrap">
                        Open Login Page <i class="bi bi-box-arrow-up-right ms-1"></i>
                    </a>
                </div>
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

        <!-- Top Admin Panel Hero -->
        <div class="card border-0 rounded-4 shadow-sm overflow-hidden mb-4 bg-navy text-white">
            <div class="card-body p-4 p-md-5 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold">
                            <i class="bi bi-shield-lock-fill me-1"></i> Full Admin Control Panel
                        </span>
                        <span class="badge bg-white bg-opacity-10 text-white rounded-pill px-3 py-1 small">
                            Signed in as: {{ Auth::user()->name }}
                        </span>
                    </div>
                    <h2 class="fw-bold text-white mb-1">GPI Gilgit — Dynamic LMS Administration</h2>
                    <p class="text-white-50 mb-0 small">Manage all users, students, faculty, departments, subjects, exams, marks, attendance, assignments, timetables, and notices from one place.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-light rounded-pill px-3 py-2 fw-semibold">
                        <i class="bi bi-bar-chart-line me-1"></i> Dept Reports
                    </a>
                    <a href="{{ route('faculty') }}" class="btn btn-outline-light rounded-pill px-3 py-2 fw-semibold">
                        <i class="bi bi-people me-1"></i> Faculty Directory
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-light rounded-pill px-3 py-2 fw-semibold text-primary">
                        <i class="bi bi-speedometer2 me-1"></i> Overview
                    </a>
                </div>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <ul class="nav nav-pills custom-portal-tabs mb-4 gap-2 flex-nowrap overflow-x-auto pb-2" id="adminPanelTabs" role="tablist">
            @php
                $tabs = [
                    ['id' => 'overview', 'icon' => 'bi-grid-1x2-fill', 'label' => 'Overview'],
                    ['id' => 'users', 'icon' => 'bi-person-badge-fill', 'label' => 'Users (' . $stats['users_count'] . ')'],
                    ['id' => 'students', 'icon' => 'bi-mortarboard-fill', 'label' => 'Students (' . $stats['students_count'] . ')'],
                    ['id' => 'teachers', 'icon' => 'bi-person-workspace', 'label' => 'Teachers (' . $stats['teachers_count'] . ')'],
                    ['id' => 'academics', 'icon' => 'bi-building-fill', 'label' => 'Depts & Subjects'],
                    ['id' => 'exams', 'icon' => 'bi-award-fill', 'label' => 'Exams & Marks'],
                    ['id' => 'attendance', 'icon' => 'bi-calendar-check-fill', 'label' => 'Attendance'],
                    ['id' => 'assignments', 'icon' => 'bi-clipboard-check-fill', 'label' => 'Assignments'],
                    ['id' => 'schedule', 'icon' => 'bi-megaphone-fill', 'label' => 'Timetable & Notices'],
                    ['id' => 'complaints', 'icon' => 'bi-chat-square-text-fill', 'label' => 'Complaints (' . ($stats['complaints_count'] ?? 0) . ')'],
                ];
            @endphp
            @foreach($tabs as $t)
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $activeTab === $t['id'] ? 'active' : '' }} rounded-pill px-3 py-2 fw-semibold text-nowrap"
                            id="tab-{{ $t['id'] }}"
                            data-bs-toggle="pill"
                            data-bs-target="#pane-{{ $t['id'] }}"
                            type="button"
                            role="tab">
                        <i class="bi {{ $t['icon'] }} me-1"></i> {{ $t['label'] }}
                    </button>
                </li>
            @endforeach
        </ul>

        <div class="tab-content">

            {{-- ==================== 1. OVERVIEW ==================== --}}
            <div class="tab-pane fade {{ $activeTab === 'overview' ? 'show active' : '' }}" id="pane-overview" role="tabpanel">
                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="card border rounded-4 p-3 bg-white shadow-xs h-100">
                            <small class="text-secondary fw-semibold">Users</small>
                            <h3 class="fw-bold text-navy mb-0 mt-1">{{ $stats['users_count'] }}</h3>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="card border rounded-4 p-3 bg-white shadow-xs h-100">
                            <small class="text-secondary fw-semibold">Students</small>
                            <h3 class="fw-bold text-primary mb-0 mt-1">{{ $stats['students_count'] }}</h3>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="card border rounded-4 p-3 bg-white shadow-xs h-100">
                            <small class="text-secondary fw-semibold">Teachers</small>
                            <h3 class="fw-bold text-success mb-0 mt-1">{{ $stats['teachers_count'] }}</h3>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="card border rounded-4 p-3 bg-white shadow-xs h-100">
                            <small class="text-secondary fw-semibold">Departments</small>
                            <h3 class="fw-bold text-warning mb-0 mt-1">{{ $stats['departments_count'] }}</h3>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="card border rounded-4 p-3 bg-white shadow-xs h-100">
                            <small class="text-secondary fw-semibold">Subjects</small>
                            <h3 class="fw-bold text-info mb-0 mt-1">{{ $stats['subjects_count'] }}</h3>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="card border rounded-4 p-3 bg-white shadow-xs h-100">
                            <small class="text-secondary fw-semibold">Attendance</small>
                            <h3 class="fw-bold text-success mb-0 mt-1">{{ $stats['attendance_rate'] }}%</h3>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs h-100">
                            <h5 class="fw-bold text-navy mb-3"><i class="bi bi-building text-primary me-2"></i>Departments Summary</h5>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 small">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Code</th>
                                            <th>Department</th>
                                            <th>Students</th>
                                            <th>Teachers</th>
                                            <th>Subjects</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($departments as $d)
                                            <tr>
                                                <td><span class="badge bg-{{ $d->colorTheme() }} {{ $d->colorTheme() === 'warning' ? 'text-dark' : 'text-white' }} fw-bold">{{ $d->code }}</span></td>
                                                <td class="fw-semibold text-navy">{{ $d->name }}</td>
                                                <td>{{ $d->students_count }}</td>
                                                <td>{{ $d->teachers_count }}</td>
                                                <td>{{ $d->subjects_count }}</td>
                                                <td class="text-end">
                                                    <a href="{{ route('departments.show', $d->code) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Open</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs h-100">
                            <h5 class="fw-bold text-navy mb-3"><i class="bi bi-bell-fill text-warning me-2"></i>Recent Institutional Notices</h5>
                            <div class="d-flex flex-column gap-2">
                                @forelse($notices->take(5) as $n)
                                    <div class="p-3 rounded-3 bg-light border-start border-primary border-3">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <strong class="text-navy small">{{ $n->title }}</strong>
                                            <span class="badge bg-primary-subtle text-primary small">{{ ucfirst($n->target_audience) }}</span>
                                        </div>
                                        <p class="text-secondary small mb-0">{{ \Illuminate\Support\Str::limit($n->content, 90) }}</p>
                                    </div>
                                @empty
                                    <p class="text-muted small mb-0">No notices published yet.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ==================== 2. USERS CRUD ==================== --}}
            <div class="tab-pane fade {{ $activeTab === 'users' ? 'show active' : '' }}" id="pane-users" role="tabpanel">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs">
                            <h5 class="fw-bold text-navy mb-3"><i class="bi bi-person-plus-fill text-primary me-2"></i>Create User Account</h5>
                            <form action="{{ route('admin.users.store') }}" method="POST">
                                @csrf
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Full Name / Username *</label>
                                    <input type="text" name="name" class="form-control form-control-sm" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Email *</label>
                                    <input type="email" name="email" class="form-control form-control-sm" required>
                                </div>
                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Role *</label>
                                        <select name="role" class="form-select form-select-sm" required>
                                            <option value="student">Student</option>
                                            <option value="teacher">Teacher</option>
                                            <option value="parent">Parent</option>
                                            <option value="admin">Admin</option>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Status *</label>
                                        <select name="status" class="form-select form-select-sm" required>
                                            <option value="active">Active</option>
                                            <option value="inactive">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Phone</label>
                                    <input type="text" name="phone" class="form-control form-control-sm">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Password *</label>
                                    <input type="password" name="password" class="form-control form-control-sm" minlength="6" required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill fw-semibold">Create User</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs">
                            <div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
                                <h5 class="fw-bold text-navy mb-0">All System Users ({{ $users->count() }})</h5>
                                <input type="text" id="adminUserSearch" class="form-control form-control-sm w-auto" placeholder="Filter users...">
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 small" id="adminUsersTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Status</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($users as $u)
                                            <tr class="searchable-row">
                                                <td class="fw-semibold text-navy">{{ $u->name }}</td>
                                                <td>{{ $u->email }}</td>
                                                <td><span class="badge bg-primary-subtle text-primary">{{ ucfirst($u->role) }}</span></td>
                                                <td>
                                                    <span class="badge {{ $u->status === 'active' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                                        {{ ucfirst($u->status) }}
                                                    </span>
                                                </td>
                                                <td class="text-end text-nowrap">
                                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2 edit-user-btn"
                                                            data-action="{{ route('admin.users.update', $u->id) }}"
                                                            data-name="{{ $u->name }}"
                                                            data-email="{{ $u->email }}"
                                                            data-role="{{ $u->role }}"
                                                            data-phone="{{ $u->phone }}"
                                                            data-status="{{ $u->status }}">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    @if((int)$u->id !== (int)Auth::id())
                                                        <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete user {{ $u->name }}?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2"><i class="bi bi-trash"></i></button>
                                                        </form>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ==================== 3. STUDENTS CRUD ==================== --}}
            <div class="tab-pane fade {{ $activeTab === 'students' ? 'show active' : '' }}" id="pane-students" role="tabpanel">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs">
                            <h5 class="fw-bold text-navy mb-1"><i class="bi bi-person-plus-fill text-primary me-2"></i>Create Student Profile</h5>
                            <p class="text-muted small mb-3">Generates department Reg No (e.g. <code>2023-gpi-IT0001</code>, <code>2023-gpi-CV0001</code>) for student login.</p>
                            <form action="{{ route('admin.students.store') }}" method="POST">
                                @csrf
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Full Name *</label>
                                    <input type="text" name="name" class="form-control form-control-sm" placeholder="e.g. Ali Raza" required>
                                </div>
                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Department *</label>
                                        <select name="department_id" id="createStuDept" class="form-select form-select-sm" required>
                                            @foreach($departments->where('is_active', true) as $d)
                                                <option value="{{ $d->id }}">{{ $d->code }} (Reg: {{ \App\Models\Student::departmentTag($d) }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Admission Year *</label>
                                        <select name="admission_year" id="createStuAdmYear" class="form-select form-select-sm" required>
                                            @foreach(['2023','2024','2025','2026','2027'] as $yr)
                                                <option value="{{ $yr }}" {{ $yr === '2023' ? 'selected' : '' }}>{{ $yr }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Registration No (Login ID)</label>
                                    <input type="text" name="registration_number" id="createStuRegNo" class="form-control form-control-sm fw-bold text-primary" placeholder="Auto: 2023-gpi-IT0001">
                                    <small class="text-muted" style="font-size: 0.7rem;">Auto-updates by department &amp; year (you can also customize).</small>
                                </div>
                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Class / Year *</label>
                                        <select name="year" class="form-select form-select-sm" required>
                                            <option value="1st Year">1st Year</option>
                                            <option value="2nd Year">2nd Year</option>
                                            <option value="3rd Year">3rd Year</option>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Roll No</label>
                                        <input type="text" name="roll_number" class="form-control form-control-sm" placeholder="Auto">
                                    </div>
                                </div>
                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Session</label>
                                        <input type="text" name="session" id="createStuSession" class="form-control form-control-sm" value="2023-2026">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Phone</label>
                                        <input type="text" name="phone" class="form-control form-control-sm" placeholder="03xx-xxxxxxx">
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Email (Optional)</label>
                                    <input type="email" name="email" class="form-control form-control-sm" placeholder="Auto-generated if blank">
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Parent (Optional)</label>
                                        <select name="parent_id" class="form-select form-select-sm">
                                            <option value="">None</option>
                                            @foreach($parents as $p)
                                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Login Password</label>
                                        <input type="text" name="password" class="form-control form-control-sm" value="password" minlength="6">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill fw-semibold">Create Student Profile</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs">
                            <div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
                                <h5 class="fw-bold text-navy mb-0">Enrolled Students ({{ $students->count() }})</h5>
                                <input type="text" id="adminStudentSearch" class="form-control form-control-sm w-auto" placeholder="Filter by name, reg no, dept...">
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 small" id="adminStudentsTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Roll</th>
                                            <th>Student &amp; Reg No (Login ID)</th>
                                            <th>Dept / Year</th>
                                            <th>Parent</th>
                                            <th>Attendance</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($students as $st)
                                            <tr class="searchable-student-row">
                                                <td class="fw-bold text-primary">{{ $st->roll_number }}</td>
                                                <td>
                                                    <strong class="text-navy d-block">{{ $st->user?->name }}</strong>
                                                    <span class="badge bg-primary-subtle text-primary fw-semibold">{{ $st->registration_number }}</span>
                                                </td>
                                                <td>{{ $st->department?->code }} &bull; {{ $st->year }}</td>
                                                <td>{{ $st->parent?->name ?? 'Unlinked' }}</td>
                                                <td><span class="badge bg-success-subtle text-success">{{ $st->attendancePercentage() }}%</span></td>
                                                <td class="text-end text-nowrap">
                                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2 edit-student-btn"
                                                            data-action="{{ route('admin.students.update', $st->id) }}"
                                                            data-name="{{ $st->user?->name }}"
                                                            data-email="{{ $st->user?->email }}"
                                                            data-phone="{{ $st->user?->phone }}"
                                                            data-department-id="{{ $st->department_id }}"
                                                            data-parent-id="{{ $st->parent_id }}"
                                                            data-year="{{ $st->year }}"
                                                            data-roll="{{ $st->roll_number }}"
                                                            data-reg="{{ $st->registration_number }}"
                                                            data-session="{{ $st->session }}">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <form action="{{ route('admin.students.destroy', $st->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove student {{ $st->user?->name }}?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="6" class="text-center text-muted py-3">No students found.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ==================== 4. TEACHERS CRUD ==================== --}}
            <div class="tab-pane fade {{ $activeTab === 'teachers' ? 'show active' : '' }}" id="pane-teachers" role="tabpanel">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs">
                            <h5 class="fw-bold text-navy mb-3"><i class="bi bi-person-plus text-success me-2"></i>Add New Teacher Profile</h5>
                            <form action="{{ route('admin.teachers.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Full Name *</label>
                                    <input type="text" name="name" class="form-control form-control-sm" required>
                                </div>
                                <div class="row g-2 mb-2">
                                    <div class="col-7">
                                        <label class="form-label small fw-semibold">Email *</label>
                                        <input type="email" name="email" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="col-5">
                                        <label class="form-label small fw-semibold">Phone</label>
                                        <input type="text" name="phone" class="form-control form-control-sm">
                                    </div>
                                </div>
                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Employee ID *</label>
                                        <input type="text" name="employee_id" class="form-control form-control-sm" placeholder="GPI-CIT-108" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Department</label>
                                        <select name="department_id" class="form-select form-select-sm">
                                            <option value="">General / All</option>
                                            @foreach($departments as $d)
                                                <option value="{{ $d->id }}">{{ $d->code }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Designation *</label>
                                    <input type="text" name="designation" class="form-control form-control-sm" value="Instructor" required>
                                </div>
                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Qualification</label>
                                        <input type="text" name="qualification" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Office</label>
                                        <input type="text" name="office" class="form-control form-control-sm">
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Profile Photo (Optional)</label>
                                    <input type="file" name="photo_file" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Password</label>
                                    <input type="password" name="password" class="form-control form-control-sm" placeholder="Default: password">
                                </div>
                                <button type="submit" class="btn btn-success btn-sm w-100 rounded-pill fw-semibold">Add Teacher Profile</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs">
                            <h5 class="fw-bold text-navy mb-3">Faculty &amp; Teachers ({{ $teachers->count() }})</h5>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 small">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Emp ID</th>
                                            <th>Teacher</th>
                                            <th>Dept</th>
                                            <th>Subjects</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($teachers as $t)
                                            <tr>
                                                <td class="fw-bold text-primary">{{ $t->employee_id }}</td>
                                                <td>
                                                    <strong class="text-navy d-block">{{ $t->user?->name }}</strong>
                                                    <small class="text-muted">{{ $t->designation }}</small>
                                                </td>
                                                <td>{{ $t->department?->code ?? 'All' }}</td>
                                                <td>
                                                    @forelse($t->subjects as $sub)
                                                        <span class="badge bg-primary-subtle text-primary">{{ $sub->code }}</span>
                                                    @empty
                                                        <span class="text-muted">-</span>
                                                    @endforelse
                                                </td>
                                                <td class="text-end text-nowrap">
                                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2 edit-teacher-btn"
                                                            data-action="{{ route('admin.teachers.update', $t->id) }}"
                                                            data-name="{{ $t->user?->name }}"
                                                            data-email="{{ $t->user?->email }}"
                                                            data-phone="{{ $t->user?->phone }}"
                                                            data-emp="{{ $t->employee_id }}"
                                                            data-department-id="{{ $t->department_id }}"
                                                            data-designation="{{ $t->designation }}"
                                                            data-qualification="{{ $t->qualification }}"
                                                            data-specialization="{{ $t->specialization }}"
                                                            data-experience="{{ $t->experience }}"
                                                            data-office="{{ $t->office }}"
                                                            data-bio="{{ $t->bio }}"
                                                            data-skills="{{ $t->skills }}"
                                                            data-subjects="{{ $t->subjects->pluck('id')->implode(',') }}">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <form action="{{ route('admin.teachers.destroy', $t->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove teacher {{ $t->user?->name }}?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ==================== 5. DEPARTMENTS & SUBJECTS ==================== --}}
            <div class="tab-pane fade {{ $activeTab === 'academics' ? 'show active' : '' }}" id="pane-academics" role="tabpanel">
                <div class="row g-4">
                    <div class="col-lg-5">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs mb-4">
                            <h5 class="fw-bold text-navy mb-3"><i class="bi bi-plus-circle text-primary me-2"></i>Add Department</h5>
                            <form action="{{ route('admin.departments.store') }}" method="POST">
                                @csrf
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Name *</label>
                                    <input type="text" name="name" class="form-control form-control-sm" required>
                                </div>
                                <div class="row g-2 mb-2">
                                    <div class="col-4">
                                        <label class="form-label small fw-semibold">Code *</label>
                                        <input type="text" name="code" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="col-4">
                                        <label class="form-label small fw-semibold">Years *</label>
                                        <input type="number" name="duration_years" class="form-control form-control-sm" value="3" min="1" max="5" required>
                                    </div>
                                    <div class="col-4">
                                        <label class="form-label small fw-semibold">Theme *</label>
                                        <select name="color_theme" class="form-select form-select-sm" required>
                                            <option value="primary">Blue</option>
                                            <option value="warning">Amber</option>
                                            <option value="success">Green</option>
                                            <option value="info">Cyan</option>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill fw-semibold">Create Department</button>
                            </form>
                        </div>

                        <div class="card border rounded-4 p-4 bg-white shadow-xs">
                            <h5 class="fw-bold text-navy mb-3"><i class="bi bi-journal-plus text-success me-2"></i>Add Subject</h5>
                            <form action="{{ route('admin.departments.subjects.store') }}" method="POST">
                                @csrf
                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Department *</label>
                                        <select name="department_id" class="form-select form-select-sm" required>
                                            @foreach($departments as $d)
                                                <option value="{{ $d->id }}">{{ $d->code }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Year *</label>
                                        <select name="year" class="form-select form-select-sm" required>
                                            <option value="1st Year">1st Year</option>
                                            <option value="2nd Year">2nd Year</option>
                                            <option value="3rd Year">3rd Year</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row g-2 mb-2">
                                    <div class="col-4">
                                        <label class="form-label small fw-semibold">Code *</label>
                                        <input type="text" name="code" class="form-control form-control-sm" placeholder="CIT-350" required>
                                    </div>
                                    <div class="col-8">
                                        <label class="form-label small fw-semibold">Subject Name *</label>
                                        <input type="text" name="name" class="form-control form-control-sm" required>
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-4">
                                        <label class="form-label small fw-semibold">Cr. Hrs</label>
                                        <input type="number" name="credit_hours" class="form-control form-control-sm" value="3" min="1" max="10" required>
                                    </div>
                                    <div class="col-8">
                                        <label class="form-label small fw-semibold">Assign Teacher</label>
                                        <select name="teacher_id" class="form-select form-select-sm">
                                            <option value="">Optional</option>
                                            @foreach($teachers as $t)
                                                <option value="{{ $t->id }}">{{ $t->user?->name }} ({{ $t->department?->code }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-success btn-sm w-100 rounded-pill fw-semibold">Add Subject</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs mb-4">
                            <h5 class="fw-bold text-navy mb-3">All Departments ({{ $departments->count() }})</h5>
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0 small">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Code</th>
                                            <th>Reg Tag</th>
                                            <th>Department Name</th>
                                            <th>Years</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($departments as $d)
                                            <tr>
                                                <td><span class="badge bg-{{ $d->colorTheme() }} {{ $d->colorTheme() === 'warning' ? 'text-dark' : 'text-white' }} fw-bold">{{ $d->code }}</span></td>
                                                <td><code>{{ \App\Models\Student::departmentTag($d) }}</code></td>
                                                <td class="fw-semibold text-navy">{{ $d->name }}</td>
                                                <td>{{ $d->duration_years }} yrs</td>
                                                <td class="text-end text-nowrap">
                                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2 edit-dept-btn"
                                                            data-action="{{ route('admin.departments.update', $d->id) }}"
                                                            data-name="{{ $d->name }}"
                                                            data-code="{{ $d->code }}"
                                                            data-years="{{ $d->duration_years }}"
                                                            data-theme="{{ $d->color_theme ?? $d->colorTheme() }}"
                                                            data-desc="{{ $d->description }}">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <form action="{{ route('admin.departments.destroy', $d->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete department {{ $d->name }}?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="card border rounded-4 p-4 bg-white shadow-xs">
                            <h5 class="fw-bold text-navy mb-3">All Subjects ({{ $subjects->count() }})</h5>
                            <div class="table-responsive" style="max-height: 520px;">
                                <table class="table table-hover align-middle mb-0 small">
                                    <thead class="table-light sticky-top">
                                        <tr>
                                            <th>Code</th>
                                            <th>Title</th>
                                            <th>Dept / Year</th>
                                            <th class="text-end">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($subjects as $sub)
                                            <tr>
                                                <td class="fw-bold text-primary">{{ $sub->code }}</td>
                                                <td class="fw-semibold text-navy">{{ $sub->name }}</td>
                                                <td>{{ $sub->department?->code }} &bull; {{ $sub->year }}</td>
                                                <td class="text-end">
                                                    <form action="{{ route('admin.subjects.destroy', $sub->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete subject {{ $sub->code }}?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ==================== 6. EXAMS & MARKS ==================== --}}
            <div class="tab-pane fade {{ $activeTab === 'exams' ? 'show active' : '' }}" id="pane-exams" role="tabpanel">
                <div class="row g-4">
                    <div class="col-lg-5">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs mb-4">
                            <h5 class="fw-bold text-navy mb-3"><i class="bi bi-file-earmark-plus text-primary me-2"></i>Create Exam</h5>
                            <form action="{{ route('admin.exams.store') }}" method="POST">
                                @csrf
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Exam Title *</label>
                                    <input type="text" name="title" class="form-control form-control-sm" placeholder="Annual DAE Exam 2026" required>
                                </div>
                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Term *</label>
                                        <input type="text" name="term" class="form-control form-control-sm" value="Mid Term" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Year *</label>
                                        <select name="year" class="form-select form-select-sm" required>
                                            <option value="1st Year">1st Year</option>
                                            <option value="2nd Year">2nd Year</option>
                                            <option value="3rd Year" selected>3rd Year</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Start Date</label>
                                        <input type="date" name="start_date" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">End Date</label>
                                        <input type="date" name="end_date" class="form-control form-control-sm">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill fw-semibold">Create Exam</button>
                            </form>
                        </div>

                        <div class="card border rounded-4 p-4 bg-white shadow-xs">
                            <h5 class="fw-bold text-navy mb-3"><i class="bi bi-award text-success me-2"></i>Enter / Update Student Marks</h5>
                            <form action="{{ route('admin.marks.store') }}" method="POST">
                                @csrf
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Exam *</label>
                                    <select name="exam_id" class="form-select form-select-sm" required>
                                        @foreach($exams as $ex)
                                            <option value="{{ $ex->id }}">{{ $ex->title }} ({{ $ex->year }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Student *</label>
                                    <select name="student_id" class="form-select form-select-sm" required>
                                        @foreach($students as $st)
                                            <option value="{{ $st->id }}">[{{ $st->department?->code }} {{ $st->year }}] {{ $st->user?->name }} (Roll {{ $st->roll_number }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Subject *</label>
                                    <select name="subject_id" class="form-select form-select-sm" required>
                                        @foreach($subjects as $sub)
                                            <option value="{{ $sub->id }}">[{{ $sub->department?->code }}] {{ $sub->code }} - {{ $sub->name }}</option>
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
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Remarks</label>
                                    <input type="text" name="remarks" class="form-control form-control-sm" placeholder="Optional remarks">
                                </div>
                                <button type="submit" class="btn btn-success btn-sm w-100 rounded-pill fw-semibold">Save Marks</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs mb-4">
                            <h5 class="fw-bold text-navy mb-3">Exams List ({{ $exams->count() }})</h5>
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0 small">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Title</th>
                                            <th>Term / Year</th>
                                            <th>Status</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($exams as $ex)
                                            <tr>
                                                <td class="fw-semibold text-navy">{{ $ex->title }}</td>
                                                <td>{{ $ex->term }} &bull; {{ $ex->year }}</td>
                                                <td><span class="badge {{ $ex->is_published ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">{{ $ex->is_published ? 'Published' : 'Hidden' }}</span></td>
                                                <td class="text-end text-nowrap">
                                                    <form action="{{ route('admin.exams.toggle', $ex->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-2">{{ $ex->is_published ? 'Hide' : 'Publish' }}</button>
                                                    </form>
                                                    <form action="{{ route('admin.exams.destroy', $ex->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete exam?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="4" class="text-center text-muted py-3">No exams created yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="card border rounded-4 p-4 bg-white shadow-xs">
                            <h5 class="fw-bold text-navy mb-3">Recorded Student Marks</h5>
                            <div class="table-responsive" style="max-height: 320px;">
                                <table class="table table-sm align-middle mb-0 small">
                                    <thead class="table-light sticky-top">
                                        <tr>
                                            <th>Student</th>
                                            <th>Subject</th>
                                            <th>Score</th>
                                            <th>Grade</th>
                                            <th class="text-end"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($marks as $m)
                                            <tr>
                                                <td class="fw-semibold text-navy">{{ $m->student?->user?->name }}</td>
                                                <td>{{ $m->subject?->code }}</td>
                                                <td>{{ $m->obtained_marks }} / {{ (int)$m->total_marks }}</td>
                                                <td><span class="badge bg-success rounded-pill px-2">{{ $m->grade }}</span></td>
                                                <td class="text-end">
                                                    <form action="{{ route('admin.marks.destroy', $m->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete mark?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5" class="text-center text-muted py-3">No marks recorded yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ==================== 7. ATTENDANCE ==================== --}}
            <div class="tab-pane fade {{ $activeTab === 'attendance' ? 'show active' : '' }}" id="pane-attendance" role="tabpanel">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs">
                            <h5 class="fw-bold text-navy mb-3"><i class="bi bi-calendar-check text-primary me-2"></i>Mark Student Attendance</h5>
                            <form action="{{ route('admin.attendance.store') }}" method="POST">
                                @csrf
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Student *</label>
                                    <select name="student_id" class="form-select form-select-sm" required>
                                        @foreach($students as $st)
                                            <option value="{{ $st->id }}">[{{ $st->department?->code }}] {{ $st->user?->name }} (Roll {{ $st->roll_number }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Subject *</label>
                                    <select name="subject_id" class="form-select form-select-sm" required>
                                        @foreach($subjects as $sub)
                                            <option value="{{ $sub->id }}">[{{ $sub->department?->code }}] {{ $sub->code }} - {{ $sub->name }}</option>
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
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Remarks</label>
                                    <input type="text" name="remarks" class="form-control form-control-sm" placeholder="Optional">
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill fw-semibold">Save Attendance</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs">
                            <h5 class="fw-bold text-navy mb-3">Recent Attendance Records</h5>
                            <div class="table-responsive" style="max-height: 460px;">
                                <table class="table table-hover align-middle mb-0 small">
                                    <thead class="table-light sticky-top">
                                        <tr>
                                            <th>Date</th>
                                            <th>Student</th>
                                            <th>Subject</th>
                                            <th>Status</th>
                                            <th class="text-end"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($attendances as $att)
                                            <tr>
                                                <td>{{ $att->date?->format('M d, Y') }}</td>
                                                <td class="fw-semibold text-navy">{{ $att->student?->user?->name }}</td>
                                                <td>{{ $att->subject?->code }}</td>
                                                <td><span class="badge {{ $att->status === 'present' ? 'bg-success' : ($att->status === 'leave' ? 'bg-warning text-dark' : 'bg-danger') }} rounded-pill px-2">{{ ucfirst($att->status) }}</span></td>
                                                <td class="text-end">
                                                    <form action="{{ route('admin.attendance.destroy', $att->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete entry?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5" class="text-center text-muted py-3">No attendance logs yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ==================== 8. ASSIGNMENTS & SUBMISSIONS ==================== --}}
            <div class="tab-pane fade {{ $activeTab === 'assignments' ? 'show active' : '' }}" id="pane-assignments" role="tabpanel">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs">
                            <h5 class="fw-bold text-navy mb-3"><i class="bi bi-clipboard-plus text-primary me-2"></i>Publish Assignment</h5>
                            <form action="{{ route('admin.assignments.store') }}" method="POST">
                                @csrf
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Subject *</label>
                                    <select name="subject_id" class="form-select form-select-sm" required>
                                        @foreach($subjects as $sub)
                                            <option value="{{ $sub->id }}">[{{ $sub->department?->code }} {{ $sub->year }}] {{ $sub->code }} - {{ $sub->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Teacher</label>
                                    <select name="teacher_id" class="form-select form-select-sm">
                                        <option value="">Optional</option>
                                        @foreach($teachers as $t)
                                            <option value="{{ $t->id }}">{{ $t->user?->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Title *</label>
                                    <input type="text" name="title" class="form-control form-control-sm" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Description</label>
                                    <textarea name="description" rows="2" class="form-control form-control-sm"></textarea>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-7">
                                        <label class="form-label small fw-semibold">Due Date *</label>
                                        <input type="date" name="due_date" class="form-control form-control-sm" value="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
                                    </div>
                                    <div class="col-5">
                                        <label class="form-label small fw-semibold">Marks *</label>
                                        <input type="number" name="total_marks" class="form-control form-control-sm" value="25" min="1" required>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill fw-semibold">Publish Assignment</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs mb-4">
                            <h5 class="fw-bold text-navy mb-3">Published Assignments ({{ $assignments->count() }})</h5>
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0 small">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Subject</th>
                                            <th>Title</th>
                                            <th>Due Date</th>
                                            <th>Submissions</th>
                                            <th class="text-end"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($assignments as $as)
                                            <tr>
                                                <td><span class="badge bg-primary-subtle text-primary">{{ $as->subject?->code }}</span></td>
                                                <td class="fw-semibold text-navy">{{ $as->title }}</td>
                                                <td>{{ $as->due_date?->format('M d, Y') }}</td>
                                                <td>{{ $as->submissions_count }}</td>
                                                <td class="text-end">
                                                    <form action="{{ route('admin.assignments.destroy', $as->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete assignment?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5" class="text-center text-muted py-3">No assignments yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="card border rounded-4 p-4 bg-white shadow-xs">
                            <h5 class="fw-bold text-navy mb-3">Student Submissions</h5>
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0 small">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Student</th>
                                            <th>Assignment</th>
                                            <th>File / Notes</th>
                                            <th>Grade</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($submissions as $sub)
                                            <tr>
                                                <td class="fw-semibold text-navy">{{ $sub->student?->user?->name }}</td>
                                                <td>{{ $sub->assignment?->title }}</td>
                                                <td>
                                                    @if($sub->file_path)
                                                        <a href="{{ asset($sub->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-0">File</a>
                                                    @endif
                                                    <small class="text-muted">{{ \Illuminate\Support\Str::limit($sub->submission_notes, 40) }}</small>
                                                </td>
                                                <td>
                                                    <form action="{{ route('admin.submissions.grade', $sub->id) }}" method="POST" class="d-flex gap-1">
                                                        @csrf
                                                        <input type="number" name="obtained_marks" step="0.5" class="form-control form-control-sm" style="width: 70px;" value="{{ $sub->obtained_marks }}" placeholder="Marks" required>
                                                        <input type="text" name="feedback" class="form-control form-control-sm" value="{{ $sub->feedback }}" placeholder="Feedback">
                                                        <button type="submit" class="btn btn-sm btn-success rounded-pill px-2">Save</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="4" class="text-center text-muted py-3">No student submissions yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ==================== 9. TIMETABLE & NOTICES ==================== --}}
            <div class="tab-pane fade {{ $activeTab === 'schedule' ? 'show active' : '' }}" id="pane-schedule" role="tabpanel">
                <div class="row g-4">
                    <div class="col-lg-5">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs mb-4">
                            <h5 class="fw-bold text-navy mb-3"><i class="bi bi-megaphone-fill text-primary me-2"></i>Publish Notice</h5>
                            <form action="{{ route('admin.departments.notices.store') }}" method="POST">
                                @csrf
                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Department</label>
                                        <select name="department_id" class="form-select form-select-sm">
                                            <option value="">All Departments</option>
                                            @foreach($departments as $d)
                                                <option value="{{ $d->id }}">{{ $d->code }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-semibold">Audience *</label>
                                        <select name="target_audience" class="form-select form-select-sm" required>
                                            <option value="all">All</option>
                                            <option value="students">Students</option>
                                            <option value="teachers">Teachers</option>
                                            <option value="parents">Parents</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Title *</label>
                                    <input type="text" name="title" class="form-control form-control-sm" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Content *</label>
                                    <textarea name="content" rows="2" class="form-control form-control-sm" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill fw-semibold">Publish Notice</button>
                            </form>
                        </div>

                        <div class="card border rounded-4 p-4 bg-white shadow-xs">
                            <h5 class="fw-bold text-navy mb-3"><i class="bi bi-clock text-success me-2"></i>Add Timetable Slot</h5>
                            <form action="{{ route('admin.departments.timetables.store') }}" method="POST">
                                @csrf
                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <select name="department_id" class="form-select form-select-sm" required>
                                            @foreach($departments as $d)
                                                <option value="{{ $d->id }}">{{ $d->code }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <select name="year" class="form-select form-select-sm" required>
                                            <option value="1st Year">1st Year</option>
                                            <option value="2nd Year">2nd Year</option>
                                            <option value="3rd Year">3rd Year</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <select name="subject_id" class="form-select form-select-sm" required>
                                        @foreach($subjects as $sub)
                                            <option value="{{ $sub->id }}">[{{ $sub->department?->code }}] {{ $sub->code }} - {{ $sub->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <select name="day_of_week" class="form-select form-select-sm" required>
                                            @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day)
                                                <option value="{{ $day }}">{{ $day }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <input type="number" name="period_number" class="form-control form-control-sm" value="1" min="1" max="8" required>
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <input type="text" name="start_time" class="form-control form-control-sm" value="09:20 AM" required>
                                    </div>
                                    <div class="col-6">
                                        <input type="text" name="end_time" class="form-control form-control-sm" value="10:05 AM" required>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-success btn-sm w-100 rounded-pill fw-semibold">Save Slot</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="card border rounded-4 p-4 bg-white shadow-xs mb-4">
                            <h5 class="fw-bold text-navy mb-3">All Notices ({{ $notices->count() }})</h5>
                            <div class="d-flex flex-column gap-2" style="max-height: 280px; overflow-y: auto;">
                                @forelse($notices as $n)
                                    <div class="p-3 rounded-3 bg-light border d-flex justify-content-between align-items-start gap-2">
                                        <div>
                                            <strong class="text-navy small d-block">{{ $n->title }}</strong>
                                            <small class="text-muted">{{ ucfirst($n->target_audience) }} &bull; {{ $n->published_date?->format('M d, Y') }}</small>
                                        </div>
                                        <form action="{{ route('admin.notices.destroy', $n->id) }}" method="POST" onsubmit="return confirm('Delete notice?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                @empty
                                    <p class="text-muted small mb-0">No notices.</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="card border rounded-4 p-4 bg-white shadow-xs">
                            <h5 class="fw-bold text-navy mb-3">Timetable Entries ({{ $timetables->count() }})</h5>
                            <div class="table-responsive" style="max-height: 280px;">
                                <table class="table table-sm align-middle mb-0 small">
                                    <thead class="table-light sticky-top">
                                        <tr>
                                            <th>Dept / Year</th>
                                            <th>Day / Period</th>
                                            <th>Subject</th>
                                            <th class="text-end"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($timetables as $tt)
                                            <tr>
                                                <td>{{ $tt->department?->code }} {{ $tt->year }}</td>
                                                <td>{{ $tt->day_of_week }} P{{ $tt->period_number }}</td>
                                                <td>{{ $tt->subject?->code }}</td>
                                                <td class="text-end">
                                                    <form action="{{ route('admin.timetables.destroy', $tt->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete slot?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="4" class="text-center text-muted py-3">No timetable slots configured yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ==================== 10. STUDENT COMPLAINTS ==================== --}}
            <div class="tab-pane fade {{ $activeTab === 'complaints' ? 'show active' : '' }}" id="pane-complaints" role="tabpanel">
                <div class="card border rounded-4 p-4 bg-white shadow-xs">
                    <h5 class="fw-bold text-navy mb-3"><i class="bi bi-chat-square-text-fill text-danger me-2"></i>Student Complaints &amp; Tracking Desk ({{ $complaints->count() }})</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Tracking ID</th>
                                    <th>Student</th>
                                    <th>Category &amp; Issue</th>
                                    <th>Status &amp; Reply</th>
                                    <th class="text-end">Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($complaints as $cmp)
                                    <tr>
                                        <td class="fw-bold text-primary">{{ $cmp->tracking_code }}</td>
                                        <td>
                                            <strong class="text-navy d-block">{{ $cmp->student_name }}</strong>
                                            <small class="text-muted">{{ $cmp->registration_number ?: 'N/A' }} &bull; {{ $cmp->department?->code ?? 'General' }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary-subtle text-secondary mb-1">{{ $cmp->category }}</span>
                                            <strong class="d-block text-navy">{{ $cmp->subject }}</strong>
                                            <small class="text-muted">{{ $cmp->message }}</small>
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.complaints.update', $cmp->id) }}" method="POST" class="d-flex flex-column gap-1">
                                                @csrf
                                                @method('PUT')
                                                <div class="d-flex gap-1">
                                                    <select name="status" class="form-select form-select-sm" style="width: 120px;">
                                                        <option value="pending" {{ $cmp->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                        <option value="in_review" {{ $cmp->status === 'in_review' ? 'selected' : '' }}>In Review</option>
                                                        <option value="resolved" {{ $cmp->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-sm btn-success rounded-pill px-3">Update</button>
                                                </div>
                                                <input type="text" name="admin_reply" class="form-control form-control-sm" value="{{ $cmp->admin_reply }}" placeholder="Reply to student...">
                                            </form>
                                        </td>
                                        <td class="text-end">
                                            <form action="{{ route('admin.complaints.destroy', $cmp->id) }}" method="POST" onsubmit="return confirm('Delete complaint?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-4">No complaints submitted yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 bg-navy text-white">
                <h5 class="modal-title fw-bold">Edit User Account</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editUserForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Name / Username</label>
                        <input type="text" name="name" id="euName" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" id="euEmail" class="form-control form-control-sm" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Role</label>
                            <select name="role" id="euRole" class="form-select form-select-sm" required>
                                <option value="admin">Admin</option>
                                <option value="teacher">Teacher</option>
                                <option value="student">Student</option>
                                <option value="parent">Parent</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Status</label>
                            <select name="status" id="euStatus" class="form-select form-select-sm" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Phone</label>
                        <input type="text" name="phone" id="euPhone" class="form-control form-control-sm">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">New Password (leave blank to keep current)</label>
                        <input type="password" name="password" class="form-control form-control-sm" minlength="6">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Student Modal -->
<div class="modal fade" id="editStudentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 bg-navy text-white">
                <h5 class="modal-title fw-bold">Edit Student Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editStudentForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Full Name</label>
                        <input type="text" name="name" id="esName" class="form-control form-control-sm" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-7">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" name="email" id="esEmail" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-5">
                            <label class="form-label small fw-semibold">Phone</label>
                            <input type="text" name="phone" id="esPhone" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Department</label>
                            <select name="department_id" id="esDept" class="form-select form-select-sm" required>
                                @foreach($departments as $d)
                                    <option value="{{ $d->id }}">{{ $d->code }} - {{ $d->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Year</label>
                            <select name="year" id="esYear" class="form-select form-select-sm" required>
                                <option value="1st Year">1st Year</option>
                                <option value="2nd Year">2nd Year</option>
                                <option value="3rd Year">3rd Year</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Registration No (Login ID)</label>
                            <input type="text" name="registration_number" id="esReg" class="form-control form-control-sm fw-bold text-primary" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Roll Number</label>
                            <input type="text" name="roll_number" id="esRoll" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Session</label>
                            <input type="text" name="session" id="esSession" class="form-control form-control-sm">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Reset Password (Optional)</label>
                            <input type="password" name="password" class="form-control form-control-sm" minlength="6" placeholder="Leave blank to keep">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Linked Parent Account</label>
                        <select name="parent_id" id="esParent" class="form-select form-select-sm">
                            <option value="">None</option>
                            @foreach($parents as $p)
                                <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->email }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Update Student</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Teacher Modal -->
<div class="modal fade" id="editTeacherModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 bg-navy text-white">
                <h5 class="modal-title fw-bold">Edit Teacher Record</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editTeacherForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="sync_subjects" value="1">
                <div class="modal-body p-4">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Full Name</label>
                        <input type="text" name="name" id="etName" class="form-control form-control-sm" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-7">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" name="email" id="etEmail" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-5">
                            <label class="form-label small fw-semibold">Phone</label>
                            <input type="text" name="phone" id="etPhone" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Employee ID</label>
                            <input type="text" name="employee_id" id="etEmp" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Department</label>
                            <select name="department_id" id="etDept" class="form-select form-select-sm">
                                <option value="">General / All</option>
                                @foreach($departments as $d)
                                    <option value="{{ $d->id }}">{{ $d->code }} - {{ $d->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Designation</label>
                        <input type="text" name="designation" id="etDesig" class="form-control form-control-sm" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Qualification</label>
                            <input type="text" name="qualification" id="etQual" class="form-control form-control-sm">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Office</label>
                            <input type="text" name="office" id="etOffice" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Specialization</label>
                            <input type="text" name="specialization" id="etSpec" class="form-control form-control-sm">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Experience</label>
                            <input type="text" name="experience" id="etExp" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Bio / Summary</label>
                        <textarea name="bio" id="etBio" rows="2" class="form-control form-control-sm"></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Skills (Comma-separated)</label>
                        <input type="text" name="skills" id="etSkills" class="form-control form-control-sm">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">New Photo (Optional)</label>
                            <input type="file" name="photo_file" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Reset Password (Optional)</label>
                            <input type="password" name="password" class="form-control form-control-sm" minlength="6">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Assigned Subjects (Hold Ctrl for multiple)</label>
                        <select name="subject_ids[]" id="etSubjects" class="form-select form-select-sm" multiple size="4">
                            @foreach($subjects as $sub)
                                <option value="{{ $sub->id }}">[{{ $sub->department?->code }} {{ $sub->year }}] {{ $sub->code }} - {{ $sub->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Update Teacher</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Department Modal -->
<div class="modal fade" id="editDeptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 bg-navy text-white">
                <h5 class="modal-title fw-bold">Edit Department</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editDeptForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Department Name</label>
                        <input type="text" name="name" id="edName" class="form-control form-control-sm" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Code</label>
                            <input type="text" name="code" id="edCode" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Years</label>
                            <input type="number" name="duration_years" id="edYears" class="form-control form-control-sm" min="1" max="5" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Theme</label>
                            <select name="color_theme" id="edTheme" class="form-select form-select-sm" required>
                                <option value="primary">Blue</option>
                                <option value="warning">Amber</option>
                                <option value="success">Green</option>
                                <option value="info">Cyan</option>
                                <option value="danger">Red</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Description</label>
                        <textarea name="description" id="edDesc" rows="2" class="form-control form-control-sm"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Update Department</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const deptRegMap = @json($deptRegInfo);
    const stuDeptSel = document.getElementById('createStuDept');
    const stuAdmSel = document.getElementById('createStuAdmYear');
    const stuRegInput = document.getElementById('createStuRegNo');
    const stuSessionInput = document.getElementById('createStuSession');

    function updateRegPreview() {
        if (!stuDeptSel || !stuAdmSel || !stuRegInput) return;
        const info = deptRegMap[stuDeptSel.value];
        const yr = stuAdmSel.value || '2023';
        if (info) {
            const key = 'next_' + yr;
            stuRegInput.value = info[key] || (yr + '-gpi-' + info.tag + '0001');
        }
        if (stuSessionInput && /^\d{4}$/.test(yr)) {
            stuSessionInput.value = yr + '-' + (parseInt(yr, 10) + 3);
        }
    }
    if (stuDeptSel && stuAdmSel) {
        updateRegPreview();
        stuDeptSel.addEventListener('change', updateRegPreview);
        stuAdmSel.addEventListener('change', updateRegPreview);
    }

    const studentSearch = document.getElementById('adminStudentSearch');
    if (studentSearch) {
        studentSearch.addEventListener('input', function () {
            const q = this.value.toLowerCase().trim();
            document.querySelectorAll('#adminStudentsTable tbody tr.searchable-student-row').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    }

    const searchInput = document.getElementById('adminUserSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const q = this.value.toLowerCase().trim();
            document.querySelectorAll('#adminUsersTable tbody tr.searchable-row').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    }

    const userModalEl = document.getElementById('editUserModal');
    const userModal = userModalEl ? new bootstrap.Modal(userModalEl) : null;
    document.querySelectorAll('.edit-user-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('editUserForm').action = this.dataset.action;
            document.getElementById('euName').value = this.dataset.name || '';
            document.getElementById('euEmail').value = this.dataset.email || '';
            document.getElementById('euRole').value = this.dataset.role || 'student';
            document.getElementById('euStatus').value = this.dataset.status || 'active';
            document.getElementById('euPhone').value = this.dataset.phone || '';
            userModal?.show();
        });
    });

    const stModalEl = document.getElementById('editStudentModal');
    const stModal = stModalEl ? new bootstrap.Modal(stModalEl) : null;
    document.querySelectorAll('.edit-student-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('editStudentForm').action = this.dataset.action;
            document.getElementById('esName').value = this.dataset.name || '';
            document.getElementById('esEmail').value = this.dataset.email || '';
            document.getElementById('esPhone').value = this.dataset.phone || '';
            document.getElementById('esDept').value = this.dataset.departmentId || '';
            document.getElementById('esYear').value = this.dataset.year || '1st Year';
            document.getElementById('esRoll').value = this.dataset.roll || '';
            document.getElementById('esReg').value = this.dataset.reg || '';
            document.getElementById('esSession').value = this.dataset.session || '';
            document.getElementById('esParent').value = this.dataset.parentId || '';
            stModal?.show();
        });
    });

    const tcModalEl = document.getElementById('editTeacherModal');
    const tcModal = tcModalEl ? new bootstrap.Modal(tcModalEl) : null;
    document.querySelectorAll('.edit-teacher-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('editTeacherForm').action = this.dataset.action;
            document.getElementById('etName').value = this.dataset.name || '';
            document.getElementById('etEmail').value = this.dataset.email || '';
            document.getElementById('etPhone').value = this.dataset.phone || '';
            document.getElementById('etEmp').value = this.dataset.emp || '';
            document.getElementById('etDept').value = this.dataset.departmentId || '';
            document.getElementById('etDesig').value = this.dataset.designation || '';
            document.getElementById('etQual').value = this.dataset.qualification || '';
            document.getElementById('etSpec').value = this.dataset.specialization || '';
            document.getElementById('etExp').value = this.dataset.experience || '';
            document.getElementById('etOffice').value = this.dataset.office || '';
            document.getElementById('etBio').value = this.dataset.bio || '';
            document.getElementById('etSkills').value = this.dataset.skills || '';
            const selected = (this.dataset.subjects || '').split(',').filter(Boolean);
            Array.from(document.getElementById('etSubjects').options).forEach(opt => {
                opt.selected = selected.includes(opt.value);
            });
            tcModal?.show();
        });
    });

    const deptModalEl = document.getElementById('editDeptModal');
    const deptModal = deptModalEl ? new bootstrap.Modal(deptModalEl) : null;
    document.querySelectorAll('.edit-dept-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('editDeptForm').action = this.dataset.action;
            document.getElementById('edName').value = this.dataset.name || '';
            document.getElementById('edCode').value = this.dataset.code || '';
            document.getElementById('edYears').value = this.dataset.years || '3';
            document.getElementById('edTheme').value = this.dataset.theme || 'primary';
            document.getElementById('edDesc').value = this.dataset.desc || '';
            deptModal?.show();
        });
    });
});
</script>
@endsection
