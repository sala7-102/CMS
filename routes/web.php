<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.choose');
})->name('choose');

use App\Http\Controllers\{AuthController, AdminDoctorController, StudentAuthController};

// Admin + Doctor (web guard) ─────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login',    [AuthController::class, 'login']);
    Route::get('/register',  [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/doctors/pending',
            [AdminDoctorController::class, 'pending'])->name('admin.doctors.pending');
        Route::post('/admin/doctors/{id}/approve',
            [AdminDoctorController::class, 'approve'])->name('admin.doctors.approve');
        Route::post('/admin/doctors/{id}/reject',
            [AdminDoctorController::class, 'reject'])->name('admin.doctors.reject');
    });
    
    Route::get('/admin/dashboard',  fn()=>view('admin.dashboard'))->name('admin.dashboard');
    Route::get('/doctor/dashboard', fn()=>view('doctor.dashboard'))->name('doctor.dashboard');
});


// Student (student guard) ──────────────────────────────
Route::middleware('guest:student')->group(function () {
    Route::get('/student/activate',  [StudentAuthController::class, 'showActivateForm'])->name('student.activate');
    Route::post('/student/activate', [StudentAuthController::class, 'activate']);
    Route::get('/student/login',     [StudentAuthController::class, 'showLoginForm'])->name('student.login');
    Route::post('/student/login',    [StudentAuthController::class, 'login']);
});
Route::middleware('auth:student')->group(function () {
    Route::post('/student/logout',   [StudentAuthController::class, 'logout'])->name('student.logout');
    Route::get('/student/dashboard', fn()=>view('student.dashboard'))->name('student.dashboard');
});
