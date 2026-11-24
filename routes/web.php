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

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
