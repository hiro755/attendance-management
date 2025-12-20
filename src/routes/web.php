<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

use App\Http\Controllers\User\UserRegisterController;
use App\Http\Controllers\User\LoginController as UserLoginController;
use App\Http\Controllers\User\AttendanceController as UserAttendanceController;
use App\Http\Controllers\User\StampCorrectionRequestController;

use App\Http\Controllers\Admin\AdminRegisterController;
use App\Http\Controllers\Admin\LoginController as AdminLoginController;
use App\Http\Controllers\Admin\AttendanceController as AdminAttendanceController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\StaffAttendanceController;
use App\Http\Controllers\Admin\AdminRequestController;

Route::get('/email/verify', function () {
    return view('user.auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect()->route('attendance.create');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('status', 'verification-link-sent');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');


Route::get('/register', [UserRegisterController::class, 'showRegistrationForm'])->name('user.register');
Route::post('/register', [UserRegisterController::class, 'register'])->name('user.register.post');

Route::get('/login', [UserLoginController::class, 'showLoginForm'])->name('user.login');
Route::post('/login', [UserLoginController::class, 'login']);
Route::post('/logout', [UserLoginController::class, 'logout'])->name('user.logout');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/attendance', [UserAttendanceController::class, 'create'])->name('attendance.create');
    Route::post('/attendance', [UserAttendanceController::class, 'store'])->name('attendance.store');
    Route::post('/attendance/checkout', [UserAttendanceController::class, 'checkout'])->name('attendance.checkout');
    Route::post('/attendance/break-in', [UserAttendanceController::class, 'breakIn'])->name('attendance.break_in');
    Route::post('/attendance/break-end', [UserAttendanceController::class, 'breakEnd'])->name('attendance.break_end');
    Route::get('/attendance/index', [UserAttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/attendance/list', [UserAttendanceController::class, 'index'])->name('attendance.list');
    Route::get('/attendance/detail/{id}', [UserAttendanceController::class, 'show'])->name('attendance.detail');
    Route::put('/attendance/{attendance}', [UserAttendanceController::class, 'update'])->name('attendance.update');

    Route::get('/stamp_correction_request/list', [StampCorrectionRequestController::class, 'index'])->name('stamp_request.list');
    Route::post('/attendance/request', [StampCorrectionRequestController::class, 'store'])->name('attendance.request.store');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('register', [AdminRegisterController::class, 'show'])->name('register');
    Route::post('register', [AdminRegisterController::class, 'register'])->name('register.submit');

    Route::get('login', [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AdminLoginController::class, 'login']);
    Route::post('logout', [AdminLoginController::class, 'logout'])->name('logout');

    Route::middleware('auth:admin')->group(function () {
        Route::get('attendance/list', [AdminAttendanceController::class, 'index'])->name('attendance.list');
        Route::get('attendance/{id}', [AdminAttendanceController::class, 'show'])->name('attendance.show');
        Route::put('attendance/{id}', [AdminAttendanceController::class, 'update'])->name('attendance.update');

        Route::get('staff/list', [StaffController::class, 'index'])->name('staff.list');
        Route::get('attendance/staff/{id}', [StaffAttendanceController::class, 'monthly'])->name('attendance.staff.monthly');
        Route::get('staff/{id}/attendance/csv', [StaffAttendanceController::class, 'downloadCsv'])->name('staff.attendance.csv');

        Route::get('stamp_correction_request/list', [AdminRequestController::class, 'index'])->name('request.list');
        Route::get('stamp_correction_request/approve/{attendance_correct_request_id}', [AdminRequestController::class, 'approve'])->name('request.approve');
        Route::post('stamp_correction_request/approve/{attendance_correct_request_id}', [AdminRequestController::class, 'approvePost'])->name('request.approve.post');
    });
});