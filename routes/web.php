<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\LessonController as AdminLessonController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ─ Public Routes ────────────────────────────────────────────────────────────

Route::get('/', function () {
    return redirect()->route('courses.index');
});

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');

// ─ Auth Routes (Breeze) ─────────────────────────────────────────────────────
require __DIR__ . '/auth.php';

// ─ Authenticated User Routes ─────────────────────────────────────────────────

Route::middleware('auth')->group(function () {

    // Dashboard redirect
    Route::get('/dashboard', function () {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('enrollments.index');
    })->name('dashboard');

    // Enrollments
    Route::get('/my-courses', [EnrollmentController::class, 'index'])->name('enrollments.index');
    Route::post('/courses/{course}/enroll', [EnrollmentController::class, 'store'])->name('enrollments.store');
    Route::delete('/courses/{course}/unenroll', [EnrollmentController::class, 'destroy'])->name('enrollments.destroy');

    // Lessons (protected by CheckEnrollment middleware)
    Route::middleware('check.enrollment')->group(function () {
        Route::get('/lessons/{lesson}', [LessonController::class, 'show'])->name('lessons.show');
        Route::post('/lessons/{lesson}/complete', [LessonController::class, 'markComplete'])->name('lessons.complete');
    });

    // Payment placeholder
    Route::get('/payment/{course}/checkout', function (\App\Models\Course $course) {
        return view('payment.checkout', compact('course'));
    })->name('payment.checkout');
});

// ─ Admin & Editor Routes ──────────────────────────────────────────────────

Route::middleware(['auth', 'admin_or_editor'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Admin Course CRUD
    Route::resource('courses', AdminCourseController::class);

    // Admin Lesson CRUD (nested under course)
    Route::resource('courses.lessons', AdminLessonController::class);
});

// ─ Admin Only Routes ────────────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Admin User CRUD
    Route::get('users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('users', [AdminUserController::class, 'store'])->name('users.store');
    Route::resource('users', AdminUserController::class)->except(['show', 'create', 'store']);
    Route::put('users/{user}/restore', [AdminUserController::class, 'restore'])->name('users.restore')->withTrashed();
});
