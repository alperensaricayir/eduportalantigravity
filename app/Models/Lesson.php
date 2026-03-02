<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'title',
        'content',
        'video_url',
        'order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    // ─── Relationships ─────────────────────────────────────────────────────────

    /**
     * The course this lesson belongs to.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Progress records for this lesson.
     */
    public function progress(): HasMany
    {
        return $this->hasMany(UserLessonProgress::class);
    }

    // ─── Helpers ───────────────────────────────────────────────────────────────

    /**
     * Get the previous lesson in the same course.
     */
    public function previousLesson(): ?Lesson
    {
        return self::where('course_id', $this->course_id)
            ->where('order', '<', $this->order)
            ->orderByDesc('order')
            ->first();
    }

    /**
     * Get the next lesson in the same course.
     */
    public function nextLesson(): ?Lesson
    {
        return self::where('course_id', $this->course_id)
            ->where('order', '>', $this->order)
            ->orderBy('order')
            ->first();
    }
}
