<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dedicated CIT Department Page
Route::get('/department/cit', function () {
    $department = App\Models\Department::where('code', 'CIT')->with(['subjects', 'teachers.user'])->first();
    return view('departments.cit', compact('department'));
})->name('department.cit');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
