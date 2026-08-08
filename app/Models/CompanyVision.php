<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyVision extends Model
{
    use HasFactory;

    protected $table = 'company_visions';

    protected $fillable = [
        'card_key',
        'icon',
        'title_ar',
        'desc_ar',
        'footer_ar',
        'title_en',
        'desc_en',
        'footer_en',
    ];
}