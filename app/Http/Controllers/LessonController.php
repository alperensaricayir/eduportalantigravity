<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\UserLessonProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LessonController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'check.enrollment']);
    }

    /**
     * Display a lesson (enrolled users only).
     */
    public function show(Lesson $lesson)
    {
        $course = $lesson->course;
        $lessons = $course->lessons; // sidebar

        // Progress record for current user (wrapped in retryable transaction to prevent lock issue)
        $progress = DB::transaction(function () use ($lesson) {
            return UserLessonProgress::firstOrCreate(
                ['user_id' => auth()->id(), 'lesson_id' => $lesson->id],
                ['is_completed' => false]
            );
        }, 5);

        return view('lessons.show', compact('lesson', 'course', 'lessons', 'progress'));
    }

    /**
     * Mark a lesson as completed (AJAX/POST).
     */
    public function markComplete(Request $request, Lesson $lesson)
    {
        DB::transaction(function () use ($lesson) {
            UserLessonProgress::updateOrCreate(
                ['user_id' => auth()->id(), 'lesson_id' => $lesson->id],
                ['is_completed' => true, 'completed_at' => now()]
            );
        }, 5);

        return response()->json(['success' => true]);
    }
}
