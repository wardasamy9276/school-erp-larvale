<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mission extends Model
{
    protected $fillable = [
        'badge_ar',
        'badge_en',

        'title_ar',
        'title_en',

        'intro_ar',
        'intro_en',

        'intro_second_ar',
        'intro_second_en',

        'intro_third_ar',
        'intro_third_en',

        'goals_title_ar',
        'goals_title_en',

        'impact_badge_ar',
        'impact_badge_en',

        'impact_title_ar',
        'impact_title_en',

        'impact_paragraph_ar',
        'impact_paragraph_en',

        'vision_badge_ar',
        'vision_badge_en',

        'vision_title_ar',
        'vision_title_en',

        'vision_paragraph_ar',
        'vision_paragraph_en',

        'closing_ar',
        'closing_en',
    ];

    public function goals(): HasMany
    {
        return $this->hasMany(MissionGoal::class)
            ->orderBy('sort_order');
    }
}