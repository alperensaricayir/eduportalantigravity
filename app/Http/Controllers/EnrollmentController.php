<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EnrollmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show all courses the authenticated user is enrolled in.
     */
    public function index()
    {
        $enrollments = auth()->user()
            ->enrollments()
            ->with('course')
            ->latest()
            ->get();

        return view('enrollments.index', compact('enrollments'));
    }

    /**
     * Enroll the authenticated user in a course.
     */
    public function store(Request $request, Course $course)
    {
        $user = auth()->user();

        // Prevent duplicate enrollment
        if ($user->isEnrolledIn($course->id)) {
            return back()->with('info', 'Bu kursa zaten kayıtlısınız.');
        }

        // If paid course, redirect to payment (placeholder)
        if ($course->is_paid) {
            return redirect()
                ->route('payment.checkout', $course)
                ->with('info', 'Ödeme sayfasına yönlendiriliyorsunuz...');
        }

        DB::transaction(function () use ($user, $course) {
            Enrollment::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'payment_status' => 'free',
                'enrolled_at' => now(),
            ]);
        }, 5);

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Kursa başarıyla kaydoldunuz! 🎉');
    }

    /**
     * Unenroll from a course.
     */
    public function destroy(Course $course)
    {
        Enrollment::where('user_id', auth()->id())
            ->where('course_id', $course->id)
            ->delete();

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Kurs kaydınız silindi.');
    }
}
