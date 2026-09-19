<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OnlineClass extends Model
{
    protected $fillable = [
        'course_id',
        'title_ar',
        'title_en',
        'description_ar',
        'description_en',
        'teacher_name',
        'meeting_url',
        'google_event_id',
        'google_space_name',
        'start_time',
        'end_time',
        'status',
        'recording_url',
        'recording_provider',
        'recording_published_at',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'recording_published_at' => 'datetime',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(
            OnlineClassAttendance::class,
            'online_class_id'
        );
    }

    public function isLive(): bool
    {
        return $this->status === 'live';
    }

    public function isUpcoming(): bool
    {
        return $this->status === 'upcoming';
    }

    public function isEnded(): bool
    {
        return $this->status === 'ended';
    }

    public function hasRecording(): bool
    {
        return !empty($this->recording_url);
    }
}

