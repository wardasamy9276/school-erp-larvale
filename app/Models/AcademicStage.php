<?php
// app/Models/AcademicStage.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicStage extends Model
{
    protected $fillable = [
        'stage_key', 'badge_ar', 'badge_en', 'title_ar', 'title_en',
        'description_ar', 'description_en', 'features_ar', 'features_en',
        'icon', 'header_bg', 'badge_bg', 'accent_color'
    ];

    // تحويل الـ JSON تلقائياً إلى Arrays في PHP
    protected $casts = [
        'features_ar' => 'array',
        'features_en' => 'array',
    ];
}
