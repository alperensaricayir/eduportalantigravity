<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'payment_status',
        'enrolled_at',
    ];

    protected $casts = [
        'enrolled_at' => 'datetime',
    ];

    // ─── Relationships ─────────────────────────────────────────────────────────

    /**
     * The user who enrolled.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The course being enrolled in.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
