<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EducationalStage extends Model
{
    use HasFactory;

    protected $fillable = [
        'stage_key',
        'badge_ar',
        'badge_en',
        'title_ar',
        'title_en',
        'subtitle_ar',
        'subtitle_en',
        'description_ar',
        'description_en',
        'features_ar',
        'features_en',
        'icon',
        'color'
    ];

    // تحويل المصفوفات تلقائياً إلى JSON والعكس
    protected $casts = [
        'features_ar' => 'array',
        'features_en' => 'array',
    ];
}