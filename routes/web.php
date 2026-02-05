<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AuthController;

Route::get('/', function () {
    return redirect('/admin/login');
});

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware('auth');

use App\Http\Controllers\Admin\ExamController as AdminExamController;

Route::resource('/admin/exams', AdminExamController::class)->names('exams')->middleware('auth');

Route::resource('/admin/students', App\Http\Controllers\Admin\StudentController::class)->names('students')->middleware('auth');

Route::resource('/admin/institutes', App\Http\Controllers\Admin\InstituteController::class)->names('institutes')->middleware('auth');

Route::resource('/admin/specialties', App\Http\Controllers\Admin\SpecialtyController::class)->names('specialties')->middleware('auth');

Route::get('/admin/financials', function () {
    return view('admin.financials.index');
})->middleware('auth');

Route::get('/admin/statistics', function () {
    return view('admin.statistics.index');
})->middleware('auth');
