
<?php

// namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RecordedVideo extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'title_ar',
        'title_en',
        'description_ar',
        'description_en',
        'video_url',
        'thumbnail_url',
        'duration_minutes',
        'sort_order',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'duration_minutes' => 'integer',
        'sort_order' => 'integer',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}

