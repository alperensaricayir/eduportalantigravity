<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LessonController extends Controller
{
    public function __construct()
    {
        // Middleware is now handled in routes/web.php
    }

    public function index(Course $course)
    {
        $lessons = $course->lessons; // already ordered by 'order' column

        return view('admin.lessons.index', compact('course', 'lessons'));
    }

    public function create(Course $course)
    {
        $nextOrder = $course->lessons()->max('order') + 1;

        return view('admin.lessons.create', compact('course', 'nextOrder'));
    }

    public function store(Request $request, Course $course)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'video_url' => 'nullable|url|max:2048',
            'order' => 'required|integer|min:0',
        ]);

        $validated['course_id'] = $course->id;

        DB::transaction(function () use ($validated) {
            Lesson::create($validated);
        }, 5);

        return redirect()
            ->route('admin.courses.lessons.index', $course)
            ->with('success', 'Ders eklendi.');
    }

    public function edit(Course $course, Lesson $lesson)
    {
        return view('admin.lessons.edit', compact('course', 'lesson'));
    }

    public function update(Request $request, Course $course, Lesson $lesson)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'video_url' => 'nullable|url|max:2048',
            'order' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($lesson, $validated) {
            $lesson->update($validated);
        }, 5);

        return redirect()
            ->route('admin.courses.lessons.index', $course)
            ->with('success', 'Ders güncellendi.');
    }

    public function destroy(Course $course, Lesson $lesson)
    {
        DB::transaction(function () use ($lesson) {
            $lesson->delete();
        }, 5);

        return redirect()
            ->route('admin.courses.lessons.index', $course)
            ->with('success', 'Ders silindi.');
    }
}
