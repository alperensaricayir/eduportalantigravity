<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\LessonController as AdminLessonController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\SupportPageController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;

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

// Public Pages
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/members', [MemberController::class, 'index'])->name('members.index');
Route::get('/support', [SupportPageController::class, 'index'])->name('support.index');
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');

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

    // Tickets
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply', [TicketController::class, 'storeReply'])->name('tickets.reply');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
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

    // Admin Modules (Phase 16)
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class)->except(['show']);
    Route::resource('jobs', \App\Http\Controllers\Admin\JobController::class)->except(['show']);
    Route::resource('announcements', \App\Http\Controllers\Admin\AnnouncementController::class)->except(['show']);

    // Tickets (Only update status and view/list, no create/destroy for Admin)
    Route::get('tickets', [\App\Http\Controllers\Admin\TicketController::class, 'index'])->name('tickets.index');
    Route::get('tickets/{ticket}', [\App\Http\Controllers\Admin\TicketController::class, 'show'])->name('tickets.show');
    Route::put('tickets/{ticket}', [\App\Http\Controllers\Admin\TicketController::class, 'update'])->name('tickets.update');
    Route::post('tickets/{ticket}/reply', [\App\Http\Controllers\Admin\TicketController::class, 'storeReply'])->name('tickets.reply');
});
