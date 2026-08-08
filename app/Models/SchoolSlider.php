<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolSlider extends Model
{
    protected $fillable = [
        'name_ar',
        'name_en',
        'logo',
        'sort_order',
        'status',
    ];
}