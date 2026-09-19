<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    // السماح بتعبئة الأعمدة للحماية (Mass Assignment)
    protected $fillable = [
        'user_id',
        'phone',
        'address',
        'school_stage',
    ];

    /**
     * علاقة تنص على أن الملف الشخصي يتبع لمستخدم واحد
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}