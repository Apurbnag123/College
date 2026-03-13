<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\FeeController;
use App\Http\Controllers\Admin\StaffController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('welcome');
});


Route::resource('students', StudentController::class);

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');

// Admin dashboard should use the Admin namespace controller to avoid redirect loops
Route::middleware(['auth'])->group(function(){
    Route::get('/admin/dashboard',[AdminDashboardController::class, 'index'])->name('admin.dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth'])->group(function(){
    Route::get('/admin/students',[StudentController::class, 'index'])->name('admin.students.index');
    Route::get('/admin/students/dashboard',[StudentController::class, 'dashboard'])->name('admin.students.dashboard');
    Route::get('/admin/students/create',[StudentController::class, 'create'])->name('admin.students.create');
    Route::post('/admin/students/store',[StudentController::class, 'store'])->name('admin.students.store');
    Route::get('/admin/students/edit/{id}', [StudentController::class, 'edit'])->name('admin.students.edit');
    Route::post('/admin/students/update/{id}',[StudentController::class, 'update'])->name('admin.students.update');
    Route::get('/admin/students/delete/{id}', [StudentController::class, 'destroy'])->name('admin.students.delete');
});

Route::get('/admin/courses',[CourseController::class, 'index'])->name('admin.courses.index');
Route::get('/admin/courses/create', [CourseController::class, 'create'])->name('admin.courses.create');
Route::post('/admin/courses/store', [CourseController::class, 'store'])->name('admin.courses.store');

Route::middleware(['auth'])->group(function(){
    Route::get('/admin/teachers', [TeacherController::class, 'index'])->name('admin.teachers.index');
    Route::get('/admin/teachers/create', [TeacherController::class, 'create'])->name('admin.teachers.create');
    Route::post('/admin/teachers/store', [TeacherController::class, 'store'])->name('admin.teachers.store');
    Route::get('/admin/teachers/{teacher}/edit', [TeacherController::class, 'edit'])->name('admin.teachers.edit');
    Route::put('/admin/teachers/{teacher}', [TeacherController::class, 'update'])->name('admin.teachers.update');
    Route::delete('/admin/teachers/{teacher}', [TeacherController::class, 'destroy'])->name('admin.teachers.destroy');
});


Route::prefix('admin')->group(function(){
    Route::resource('fees', FeeController::class);
});

Route::middleware(['auth'])->group(function(){
    Route::get('admin/staff', [StaffController::class, 'index'])->name('admin.staff.index');
    Route::get('admin/staff/create', [StaffController::class, 'create'])->name('admin.staff.create');
    Route::post('admin/staff/store', [StaffController::class, 'store'])->name('admin.staff.store');
    Route::get('admin/staff/edit/{id}', [StaffController::class, 'edit'])->name('admin.staff.edit');
    Route::put('admin/staff/update/{id}', [StaffController::class, 'update'])->name('admin.staff.update');
    Route::delete('admin/staff/delete/{id}', [StaffController::class, 'destroy'])->name('admin.staff.destroy');
});
require __DIR__.'/auth.php';
