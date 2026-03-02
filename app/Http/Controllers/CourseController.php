<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Show all published courses (public).
     */
    public function index()
    {
        $courses = Course::with('creator')
            ->withCount(['enrollments', 'lessons'])
            ->latest()
            ->paginate(12);

        return view('courses.index', compact('courses'));
    }

    /**
     * Show a single course detail page (public).
     */
    public function show(Course $course)
    {
        // Removed N+1 risk by eager loading lessons earlier if needed, but since it's a single show page, ->lessons is fine. 
        // We will eager load anything needed on the show view.
        $course->loadMissing('creator', 'lessons');
        $lessons = $course->lessons;
        $isEnrolled = false;

        if (auth()->check()) {
            $isEnrolled = auth()->user()->isEnrolledIn($course->id);
        }

        return view('courses.show', compact('course', 'lessons', 'isEnrolled'));
    }
}
