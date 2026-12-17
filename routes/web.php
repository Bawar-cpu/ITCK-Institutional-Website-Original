<?php
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Home\HomeController;
use App\Http\Controllers\About\AboutController;
use App\Http\Controllers\Student\StudentController;
use App\Http\Controllers\services\ServicesController;
use App\Http\Controllers\ContactForm\ContactFormController;

use App\Http\Controllers\Research\ResearchController;
use App\Models\Service;
use App\Http\Controllers\labs\LabController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TeacherController as AdminTeacherController;
use App\Http\Controllers\Admin\LabController as AdminLabController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Admin\DepartmentController as AdminDepartmentController;
use App\Http\Controllers\FilesController;

// Temporary debug route: returns JSON for a Researching record (with relations)
// Remove this in production after debugging.
Route::get('/debug/research/{id}', function ($id) {
    return App\Models\Researching::with(['teacher', 'department'])->find($id);
})->name('debug.research');


Route::get('/students', [StudentController::class, 'index1']);

// Route::get('/', function () {
//     return view('frontend.home.index');
// });
Route::get('/',[HomeController::class,'index'])->name('home.index');
Route::get('/home',[HomeController::class,'index'])->name('home');
Route::get('/about',[AboutController::class,'index'])->name('about.index');
Route::get('/student',[StudentController::class,'index'])->name('student.index');

Route::get('/student/student-profile/{id?}',[StudentController::class,'show'])->name('student.show');
Route::get('/services',[ServicesController::class,'index'])->name('services.index');

Route::get('/departments', [DepartmentController::class, 'index'])->name('department.index');

Route::get('/departments/{id}', [DepartmentController::class, 'show'])->name('departments.show');

Route::get('/research',[ResearchController::class,'index'])->name('research.index');
Route::get('/research/{id?}', [ResearchController::class, 'show'])->name('research.show');
Route::get('/services/{id?}',[ServicesController::class,'show'])->name('services.show');
// Route::get('/labs',[ResearchController::class,'index'])->name('labs.index');
Route::get('/labs',[ResearchController::class,'index'])->name('labs.index');
Route::get('/labs/{id?}', [LabController::class, 'show'])->name('labs.show');

use App\Http\Controllers\ContactMessageController;

Route::post('/contact/store', [ContactMessageController::class, 'store'])->name('contact.store');
Route::get('/contact', [ContactMessageController::class, 'index'])->name('contact.index');
use App\Http\Controllers\Auth\MultiLoginController;

Route::post('/multi-login', [MultiLoginController::class, 'login'])->name('multi.login');
Route::get('/login', function () {
    return view('backend.auth.login');
})->name('login');
Route::post('/superadmin/logout', [MultiLoginController::class, 'logout'])
    ->name('superadmin.logout');
// Removed duplicate simple dashboard routes. Use the guarded route group below
// to handle super-admin, admin and teacher dashboards with proper guards/middleware.
use App\Http\Controllers\SuperAdminController;

use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ResearchingController;


// Super Admin Routes
// Use the `role:SuperAdmin` middleware so the custom RoleMiddleware checks the
// `superadmin` guard and the user's `role` attribute. This avoids relying on
// the default `auth` guard which may be `web` and cause redirects back to login.
Route::middleware(['role:SuperAdmin'])->prefix('super-admin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
    // Custom pages for dashboard links
    Route::get('/admins-list', [SuperAdminController::class, 'adminsPage'])->name('admins.page');
    Route::get('/departments-list', [DepartmentController::class, 'departmentsPage'])->name('departments.page');
    Route::get('/teachers-list', [TeacherController::class, 'teachersPage'])->name('teachers.page');
    Route::get('/students-list', [StudentController::class, 'studentsPage'])->name('students.page');
     Route::post('/students-store', [StudentController::class, 'store'])->name('students.store');
    Route::get('/add-admin', [SuperAdminController::class, 'addAdminPage'])->name('add_admin.page');
    Route::get('/add-department', [DepartmentController::class, 'addDepartmentPage'])->name('add_department.page');
    Route::get('/add-teacher', [TeacherController::class, 'addTeacherPage'])->name('add_teacher.page');
    // Existing resource routes
    Route::resource('/admins', SuperAdminController::class);

    Route::resource('/departments', DepartmentController::class);
    Route::resource('/teachers', TeacherController::class);
    Route::resource('/research', ResearchingController::class);
    Route::resource('/students', StudentController::class);
});

// Admin Routes (basic management area)
Route::middleware(['role:Admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Resource controllers for admin-managed entities
    Route::resource('teachers', AdminTeacherController::class);
    Route::resource('labs', AdminLabController::class);
    Route::resource('students', AdminStudentController::class);
    Route::resource('departments', AdminDepartmentController::class);
});

// Fallback file server for storage disk (only for development/testing environments)
// Serves files from storage/app/public when `public/storage` symlink isn't present.
Route::get('/files/{path}', [FilesController::class, 'show'])->where('path', '.*')->name('files.show');
