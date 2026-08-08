<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CompanyVision;
use Illuminate\Http\Request;

class CompanyVisionController extends Controller
{
    public function index()
    {
        $visions = CompanyVision::all();

        return response()->json([
            'badge_ar' => 'رؤيتنا ورسالتنا',
            'badge_en' => 'Vision & Mission',
            'title_ar' => 'نحو بيئة تعليمية ذكية ومستدامة',
            'title_en' => 'Towards a Smart & Sustainable Educational Environment',
            'subtitle_ar' => 'نعمل بخطى ثابتة لنكون الداعم الأول والمبتكر الأبرز لكل من يسعى للتميز الأكاديمي والإداري.',
            'subtitle_en' => 'We work steadily to be the premier supporter and innovator for academic and administrative excellence.',
            'cards' => $visions
        ]);
    }
}