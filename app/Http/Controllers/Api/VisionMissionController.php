<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\VisionMission;
use Illuminate\Http\Request;

class VisionMissionController extends Controller
{
    public function index(Request $request)
    {
        // جلب جميع البيانات
        $items = VisionMission::all();

        // لو الجدول فاضي
        if ($items->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'الجدول في قاعدة البيانات لا يحتوي على أي سجلات!',
                'count' => 0,
            ]);
        }

        // اللغة
        $lang = $request->get('lang', 'ar');

        // تجهيز البيانات
        $formattedItems = $items->map(function ($item) use ($lang) {
            return [
                // تحويل مسار الصورة إلى رابط كامل
                'image' => asset($item->image),

                'title' => $lang === 'en'
                    ? $item->title_en
                    : $item->title_ar,

                'description' => $lang === 'en'
                    ? $item->description_en
                    : $item->description_ar,

                'details' => $lang === 'en'
                    ? $item->details_en
                    : $item->details_ar,

                'btnText' => $lang === 'en'
                    ? $item->btn_text_en
                    : $item->btn_text_ar,
            ];
        });

        return response()->json([
            'success' => true,
            'items' => $formattedItems,
        ]);
    }
}