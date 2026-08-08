<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MissionGoal extends Model
{
    protected $fillable = [
        'mission_id',
        'sort_order',
        'number',

        'title_ar',
        'title_en',

        'description_ar',
        'description_en',
    ];

    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }
}