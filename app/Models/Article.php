<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'image', 'category_ar', 'category_en', 'tag', 
        'title_ar', 'title_en', 'desc_ar', 'desc_en', 
        'date_ar', 'date_en'
    ];
}