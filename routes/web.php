<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\YouTubeController;
use App\Http\Controllers\ResultController;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Http\Controllers\StudentResultController;


Route::view('/', 'welcome')->name('home');


Route::middleware('guest')->group(function () {

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

// Email Verification
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/dashboard')
        ->with('success', 'Email has been verified');
})->middleware(['auth', 'signed'])->name('verification.verify');

// Resend Verification Mail
Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('success', 'A verification link has been sent');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');




Route::middleware(['auth', 'verified'])->group(function () {
    

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/student/results/pdf', [StudentResultController::class, 'download'])->name('student.results.pdf');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    
    Route::middleware('role:admin')->get('admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::middleware('role:teacher')->get('teacher/dashboard', [DashboardController::class, 'teacher'])->name('teacher.dashboard');
    Route::middleware('role:student')->get('student/dashboard', [DashboardController::class, 'student'])->name('student.dashboard');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
Route::middleware(['auth', 'verified', 'role:teacher'])->group(function () {

    Route::get('/teacher/start-live', [
        YouTubeController::class,
        'redirectToGoogle'
    ])->name('youtube.start');

    Route::get('/youtube/callback', [
        YouTubeController::class,
        'handleGoogleCallback'
    ])->name('youtube.callback');

    Route::get('/results', [ResultController::class, 'index'])->name('result.index');
    Route::post('/results/upload', [ResultController::class, 'upload'])->name('results.upload');

});
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::resource('courses', CourseController::class);
});



require __DIR__.'/auth.php';
