<?php

use App\Http\Controllers\Admin\DepartmentManagementController;
use App\Http\Controllers\CampusVideoController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\FacultyCertificationController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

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
