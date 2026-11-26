<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dedicated Department Pages
Route::get('/department/cit', function () {
    $department = App\Models\Department::where('code', 'CIT')->with(['subjects', 'teachers.user'])->first();
    return view('departments.cit', compact('department'));
})->name('department.cit');

Route::get('/department/electrical', function () {
    $department = App\Models\Department::where('code', 'ET')->with(['subjects', 'teachers.user'])->first();
    return view('departments.electrical', compact('department'));
})->name('department.electrical');

Route::get('/department/civil', function () {
    $department = App\Models\Department::where('code', 'CT')->with(['subjects', 'teachers.user'])->first();
    return view('departments.civil', compact('department'));
})->name('department.civil');

// Dedicated About Page
Route::get('/about', function () {
    return view('about');
})->name('about');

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

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
