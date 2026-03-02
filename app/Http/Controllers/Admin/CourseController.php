<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class CourseController extends Controller
{
    public function __construct()
    {
        // Middleware is now handled in routes/web.php
    }

    public function index()
    {
        $courses = Course::withCount('enrollments')->latest()->paginate(15);

        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('admin.courses.create');
    }

    public function store(Request $request)
    {
        $messages = [
            'thumbnail.uploaded' => 'Dosya yüklenemedi. Maksimum dosya boyutu ' . ini_get('upload_max_filesize') . ' aşılmış olabilir.',
            'thumbnail.max' => 'Kapak görseli boyutu en fazla 10MB olabilir.',
            'thumbnail.image' => 'Kapak görseli geçerli bir resim dosyası olmalıdır.',
            'thumbnail.mimes' => 'Kapak görseli sadece jpeg, png, jpg veya webp formatında olabilir.',
        ];

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'is_paid' => 'boolean',
            'price' => 'nullable|numeric|min:0|required_if:is_paid,1',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ], $messages);

        $validated['user_id'] = auth()->id();
        $validated['is_paid'] = $request->boolean('is_paid');

        if ($request->hasFile('thumbnail')) {
            try {
                $path = $request->file('thumbnail')->store('thumbnails', 'public');
                if (!$path) {
                    throw new \Exception("Dosya sisteme kaydedilemedi.");
                }
                $validated['thumbnail'] = $path;
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Thumbnail upload error: ' . $e->getMessage());
                return back()->withInput()->withErrors(['thumbnail' => 'Kapak görseli kaydedilirken bir hata oluştu: ' . $e->getMessage()]);
            }
        }

        DB::transaction(function () use ($validated) {
            Course::create($validated);
        }, 5);

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Kurs başarıyla oluşturuldu.');
    }

    public function edit(Course $course)
    {
        return view('admin.courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $messages = [
            'thumbnail.uploaded' => 'Dosya yüklenemedi. Maksimum dosya boyutu ' . ini_get('upload_max_filesize') . ' aşılmış olabilir.',
            'thumbnail.max' => 'Kapak görseli boyutu en fazla 10MB olabilir.',
            'thumbnail.image' => 'Kapak görseli geçerli bir resim dosyası olmalıdır.',
            'thumbnail.mimes' => 'Kapak görseli sadece jpeg, png, jpg veya webp formatında olabilir.',
        ];

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'is_paid' => 'boolean',
            'price' => 'nullable|numeric|min:0',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ], $messages);

        $validated['is_paid'] = $request->boolean('is_paid');

        if ($request->hasFile('thumbnail')) {
            try {
                $path = $request->file('thumbnail')->store('thumbnails', 'public');
                if (!$path) {
                    throw new \Exception("Dosya sisteme kaydedilemedi.");
                }

                // Remove old thumbnail only if new upload matches
                if ($course->thumbnail) {
                    Storage::disk('public')->delete($course->thumbnail);
                }
                $validated['thumbnail'] = $path;
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Thumbnail update error: ' . $e->getMessage());
                return back()->withInput()->withErrors(['thumbnail' => 'Kapak görseli güncellenirken bir hata oluştu: ' . $e->getMessage()]);
            }
        }

        DB::transaction(function () use ($course, $validated) {
            $course->update($validated);
        }, 5);

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Kurs güncellendi.');
    }

    public function destroy(Course $course)
    {
        if ($course->thumbnail) {
            Storage::disk('public')->delete($course->thumbnail);
        }

        DB::transaction(function () use ($course) {
            $course->delete();
        }, 5);

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Kurs silindi.');
    }
}
