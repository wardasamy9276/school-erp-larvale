<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StudentActivity;
use Illuminate\Http\Request;

class StudentActivityController extends Controller
{
    // عرض جميع الأنشطة
    public function index()
    {
        return response()->json(StudentActivity::all());
    }

    // إضافة نشاط جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'icon' => 'nullable|string',
            'title_ar' => 'required|string',
            'title_en' => 'required|string',
            'desc_ar' => 'required|string',
            'desc_en' => 'required|string',
        ]);

        $activity = StudentActivity::create($validated);

        return response()->json($activity, 201);
    }
}