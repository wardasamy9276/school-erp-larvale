<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OnlineClassAttendance extends Model
{
    protected $fillable = [
        'online_class_id',
        'user_id',
        'student_name',
        'joined_at',
        'left_at',
        'attended',
    ];

    protected $casts = [
        'joined_at' => 'datetime',
        'left_at' => 'datetime',
        'attended' => 'boolean',
    ];

    public function onlineClass(): BelongsTo
    {
        return $this->belongsTo(
            OnlineClass::class,
            'online_class_id'
        );
    }
}