<?php

use App\Http\Controllers\Admin\AdminPanelController;
use App\Http\Controllers\Admin\DepartmentManagementController;
use App\Http\Controllers\CampusVideoController;
use App\Http\Controllers\DashboardActionController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\FacultyCertificationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PortalServiceController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Public Portal Services (Challan, Admit Card, Complaints, Contact, Tutorials, Policies)
Route::get('/contact', [PortalServiceController::class, 'contact'])->name('portal.contact');
Route::get('/tutorials', [PortalServiceController::class, 'tutorials'])->name('portal.tutorials');
Route::get('/policies', [PortalServiceController::class, 'policies'])->name('portal.policies');
Route::get('/challan', [PortalServiceController::class, 'challan'])->name('portal.challan');
Route::get('/admit-card', [PortalServiceController::class, 'admitCard'])->name('portal.admit');
Route::get('/complaints', [PortalServiceController::class, 'complaints'])->name('portal.complaints');
Route::post('/complaints', [PortalServiceController::class, 'storeComplaint'])->name('portal.complaints.store');

// Campus / LMS Hero Video Upload & Management
Route::post('/campus-video', [CampusVideoController::class, 'upload'])->name('campus.video.upload');
Route::post('/campus-video/chunk', [CampusVideoController::class, 'uploadChunk'])->name('campus.video.chunk');
Route::delete('/campus-video', [CampusVideoController::class, 'destroy'])->name('campus.video.destroy');

// =========================================================
// DEPARTMENT NAVIGATION FLOW:
// Departments -> Select Department -> Select Academic Year -> Year Dashboard
// =========================================================
Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
Route::get('/departments/{department}', [DepartmentController::class, 'show'])->name('departments.show');
Route::get('/departments/{department}/{yearSlug}', [DepartmentController::class, 'yearDashboard'])->name('departments.year');

Route::middleware(['auth', 'role:admin,teacher'])->group(function () {
    Route::post('/departments/{department}/{yearSlug}/attendance', [DepartmentController::class, 'storeAttendance'])
        ->name('departments.attendance.store');
    Route::post('/departments/{department}/{yearSlug}/assignments', [DepartmentController::class, 'storeAssignment'])
        ->name('departments.assignments.store');
});

// Preserved Legacy Department Routes (Now backed by DepartmentController + 3 Year Cards)
Route::get('/department/cit', fn () => app(DepartmentController::class)->show('CIT'))->name('department.cit');
Route::get('/department/electrical', fn () => app(DepartmentController::class)->show('ET'))->name('department.electrical');
Route::get('/department/civil', fn () => app(DepartmentController::class)->show('CT'))->name('department.civil');

// =========================================================
// FULL ADMIN CONTROL PANEL (/admin)
// =========================================================
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/', [AdminPanelController::class, 'index'])->name('panel');

        // Users CRUD
        Route::post('/users', [AdminPanelController::class, 'storeUser'])->name('users.store');
        Route::put('/users/{user}', [AdminPanelController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [AdminPanelController::class, 'destroyUser'])->name('users.destroy');

        // Students CRUD
        Route::post('/students', [AdminPanelController::class, 'storeStudent'])->name('students.store');
        Route::put('/students/{student}', [AdminPanelController::class, 'updateStudent'])->name('students.update');
        Route::delete('/students/{student}', [AdminPanelController::class, 'destroyStudent'])->name('students.destroy');

        // Teachers CRUD
        Route::post('/teachers', [AdminPanelController::class, 'storeTeacher'])->name('teachers.store');
        Route::put('/teachers/{teacher}', [AdminPanelController::class, 'updateTeacher'])->name('teachers.update');
        Route::delete('/teachers/{teacher}', [AdminPanelController::class, 'destroyTeacher'])->name('teachers.destroy');

        // Departments & Subjects CRUD
        Route::delete('/departments/{department}', [AdminPanelController::class, 'destroyDepartment'])->name('departments.destroy');
        Route::put('/subjects/{subject}', [AdminPanelController::class, 'updateSubject'])->name('subjects.update');
        Route::delete('/subjects/{subject}', [AdminPanelController::class, 'destroySubject'])->name('subjects.destroy');

        // Exams & Marks CRUD
        Route::post('/exams', [AdminPanelController::class, 'storeExam'])->name('exams.store');
        Route::post('/exams/{exam}/toggle', [AdminPanelController::class, 'toggleExamPublish'])->name('exams.toggle');
        Route::delete('/exams/{exam}', [AdminPanelController::class, 'destroyExam'])->name('exams.destroy');
        Route::post('/marks', [AdminPanelController::class, 'storeMark'])->name('marks.store');
        Route::delete('/marks/{mark}', [AdminPanelController::class, 'destroyMark'])->name('marks.destroy');

        // Attendance CRUD
        Route::post('/attendance', [AdminPanelController::class, 'storeAttendance'])->name('attendance.store');
        Route::delete('/attendance/{attendance}', [AdminPanelController::class, 'destroyAttendance'])->name('attendance.destroy');

        // Assignments & Submissions CRUD
        Route::post('/assignments', [AdminPanelController::class, 'storeAssignment'])->name('assignments.store');
        Route::delete('/assignments/{assignment}', [AdminPanelController::class, 'destroyAssignment'])->name('assignments.destroy');
        Route::post('/submissions/{submission}/grade', [AdminPanelController::class, 'gradeSubmission'])->name('submissions.grade');

        // Timetable & Notices CRUD
        Route::delete('/timetables/{timetable}', [AdminPanelController::class, 'destroyTimetable'])->name('timetables.destroy');
        Route::post('/notices/{notice}/pin', [AdminPanelController::class, 'toggleNoticePin'])->name('notices.pin');
        Route::delete('/notices/{notice}', [AdminPanelController::class, 'destroyNotice'])->name('notices.destroy');

        // Student Complaints Management
        Route::put('/complaints/{complaint}', [AdminPanelController::class, 'updateComplaint'])->name('complaints.update');
        Route::delete('/complaints/{complaint}', [AdminPanelController::class, 'destroyComplaint'])->name('complaints.destroy');
    });

// =========================================================
// ADMIN DEPARTMENT MANAGEMENT & REPORTS
// =========================================================
Route::prefix('admin/departments')
    ->name('admin.departments.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/', [DepartmentManagementController::class, 'index'])->name('index');
        Route::post('/', [DepartmentManagementController::class, 'store'])->name('store');
        Route::put('/{department}', [DepartmentManagementController::class, 'update'])->name('update');
        Route::post('/{department}/years', [DepartmentManagementController::class, 'storeYear'])->name('years.store');
        Route::post('/students', [DepartmentManagementController::class, 'storeStudent'])->name('students.store');
        Route::post('/assign-teacher', [DepartmentManagementController::class, 'assignTeacher'])->name('teachers.assign');
        Route::post('/subjects', [DepartmentManagementController::class, 'storeSubject'])->name('subjects.store');
        Route::post('/notices', [DepartmentManagementController::class, 'storeNotice'])->name('notices.store');
        Route::post('/timetables', [DepartmentManagementController::class, 'storeTimetable'])->name('timetables.store');
    });

// Dedicated About Page
Route::get('/about', function () {
    return view('about');
})->name('about');

// Dedicated Faculty & Teachers Directory + Certifications & Self-Editable Profiles
Route::get('/faculty', [FacultyCertificationController::class, 'index'])->name('faculty');
Route::post('/faculty/profile/update', [FacultyCertificationController::class, 'updateProfile'])->name('faculty.profile.update');
Route::post('/faculty/certifications', [FacultyCertificationController::class, 'store'])->name('faculty.certifications.store');
Route::delete('/faculty/certifications/{certification}', [FacultyCertificationController::class, 'destroy'])->name('faculty.certifications.destroy');

Route::get('/teachers', function () {
    return redirect()->route('faculty');
})->name('teachers');

Auth::routes();

// Quick Direct Demo Student Login (for evaluation & instant portal access)
Route::get('/quick-login/student', function () {
    $studentUser = App\Models\User::where('role', 'student')->first();
    if ($studentUser) {
        Auth::login($studentUser);
    }
    $tab = request('tab');
    return redirect($tab ? '/home?tab=' . $tab : '/home');
})->name('quick.login.student');

// Quick Direct Demo Teacher Login
Route::get('/quick-login/teacher', function () {
    $teacherUser = App\Models\User::where('role', 'teacher')->first();
    if ($teacherUser) {
        Auth::login($teacherUser);
    }
    return redirect('/home');
})->name('quick.login.teacher');

Route::get('/home', [HomeController::class, 'index'])->name('home');

// Dynamic Teacher & Student Dashboard Actions
Route::middleware('auth')->group(function () {
    Route::post('/dashboard/attendance', [DashboardActionController::class, 'storeAttendance'])->name('dashboard.attendance.store');
    Route::post('/dashboard/marks', [DashboardActionController::class, 'storeMark'])->name('dashboard.marks.store');
    Route::post('/dashboard/assignments', [DashboardActionController::class, 'storeAssignment'])->name('dashboard.assignments.store');
    Route::post('/dashboard/submissions/{submission}/grade', [DashboardActionController::class, 'gradeSubmission'])->name('dashboard.submissions.grade');
    Route::post('/dashboard/notices', [DashboardActionController::class, 'storeNotice'])->name('dashboard.notices.store');
    Route::post('/dashboard/assignments/{assignment}/submit', [DashboardActionController::class, 'submitAssignment'])->name('dashboard.assignments.submit');
});
