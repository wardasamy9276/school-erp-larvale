<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SchoolSlider;

class SchoolSliderController extends Controller
{
    public function index()
    {
        return SchoolSlider::where('status', true)
            ->orderBy('sort_order')
            ->get();
    }
}

