<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudySessionController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');

/*
|--------------------------------------------------------------------------
| Dashboard Redirector
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    if (Auth::user()->role === 'teacher') {
        return redirect()->route('teacher.dashboard');
    }
    return redirect()->route('student.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Teacher Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('dashboard');
    Route::get('/sessions', [TeacherController::class, 'pendingSessions'])->name('sessions');
    Route::get('/sessions/all', [TeacherController::class, 'allSessions'])->name('sessions.all'); // ✅ THIS IS NEW
    Route::post('/sessions/{id}/accept', [TeacherController::class, 'acceptSession'])->name('sessions.accept');
    Route::post('/sessions/{id}/reject', [TeacherController::class, 'rejectSession'])->name('sessions.reject');
    Route::get('/courses/manage', [TeacherController::class, 'manageCourses'])->name('courses.manage');
    Route::post('/courses', [TeacherController::class, 'storeCourse'])->name('courses.store');
    Route::put('/courses/{id}', [TeacherController::class, 'updateCourse'])->name('courses.update');
    Route::delete('/courses/{id}', [TeacherController::class, 'destroyCourse'])->name('courses.destroy');
});

/*
|--------------------------------------------------------------------------
| Student Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/sessions', [StudentController::class, 'mySessions'])->name('sessions');
    Route::post('/sessions', [StudentController::class, 'bookSession'])->name('sessions.store');
    Route::put('/sessions/{id}', [StudentController::class, 'updateSession'])->name('sessions.update');
    Route::delete('/sessions/{id}', [StudentController::class, 'cancelSession'])->name('sessions.cancel');
});

/*
|--------------------------------------------------------------------------
| Profile Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
