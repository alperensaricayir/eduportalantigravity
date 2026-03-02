<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;

class DashboardController extends Controller
{
    public function __construct()
    {
        // Middleware is now handled in routes/web.php
    }

    public function index()
    {
        $stats = [
            'total_courses' => Course::count(),
            'total_students' => User::where('role', 'user')->count(),
            'total_enrollments' => Enrollment::count(),
            'total_tickets' => \App\Models\Ticket::count(),
        ];

        $recentCourses = Course::with('creator')->latest()->take(5)->get();
        $recentEnrollments = Enrollment::with(['user', 'course'])->latest()->take(5)->get();
        $recentTickets = \App\Models\Ticket::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentCourses', 'recentEnrollments', 'recentTickets'));
    }
}
