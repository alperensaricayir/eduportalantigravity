<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'is_paid',
        'price',
        'thumbnail',
        'user_id',
    ];

    protected $casts = [
        'is_paid' => 'boolean',
        'price' => 'decimal:2',
    ];

    // ─── Relationships ─────────────────────────────────────────────────────────

    /**
     * The admin who created this course.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * All lessons belonging to this course, ordered by their position.
     */
    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('order');
    }

    /**
     * All enrollments for this course.
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Users enrolled in this course (via pivot).
     */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'enrollments')
            ->withTimestamps()
            ->withPivot('payment_status', 'enrolled_at');
    }

    // ─── Accessors ─────────────────────────────────────────────────────────────

    /**
     * Get the public URL of the thumbnail.
     */
    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            return asset('storage/' . $this->thumbnail);
        }

        return asset('images/course-placeholder.png');
    }

    /**
     * Get enrollment count.
     */
    public function getStudentCountAttribute(): int
    {
        return $this->enrollments()->count();
    }
}
