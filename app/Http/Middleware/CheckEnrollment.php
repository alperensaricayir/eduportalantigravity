<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Enrollment;

/**
 * Middleware: CheckEnrollment
 *
 * Verifies that the authenticated user is enrolled in the course
 * that owns the requested lesson. If not, redirect to the course page.
 *
 * Expected route parameter: {lesson}  (Lesson model)
 */
class CheckEnrollment
{
    public function handle(Request $request, Closure $next): Response
    {
        $lesson = $request->route('lesson');

        if (!$lesson) {
            abort(404);
        }

        $courseId = $lesson->course_id;
        $user = $request->user();

        // Admins always have access
        if ($user && $user->isAdmin()) {
            return $next($request);
        }

        // Check enrollment
        $enrolled = Enrollment::where('user_id', $user->id)
            ->where('course_id', $courseId)
            ->exists();

        if (!$enrolled) {
            return redirect()
                ->route('courses.show', $courseId)
                ->with('warning', 'Bu derse erişmek için önce kayıt olmalısınız.');
        }

        return $next($request);
    }
}
