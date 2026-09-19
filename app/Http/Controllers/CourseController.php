<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // عرض كل الكورسات
    public function index()
    {
        return response()->json(
            Course::orderBy('id')->get()
        );
    }

    // عرض كورس واحد
    public function show(string $id)
    {
        $course = Course::where('course_id', $id)->firstOrFail();

        return response()->json($course);
    }

    // إضافة كورس
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|string|unique:courses,course_id',
            'title' => 'required|string',
            'category' => 'required|string',
            'description' => 'nullable|string',
            'instructor_name' => 'required|string',
            'instructor_role' => 'nullable|string',
            'instructor_avatar' => 'nullable|string',
            'duration' => 'nullable|string',
            'lessons_count' => 'nullable|integer|min:0',
            'students_count' => 'nullable|integer|min:0',
            'rating' => 'nullable|numeric|min:0|max:5',
            'price' => 'nullable|string',
            'image' => 'nullable|string',
        ]);

        $course = Course::create($validated);

        return response()->json($course, 201);
    }

    // تعديل كورس
    public function update(Request $request, string $id)
    {
        $course = Course::where('course_id', $id)->firstOrFail();

        $validated = $request->validate([
            'course_id' => 'sometimes|string|unique:courses,course_id,' . $course->id,
            'title' => 'sometimes|required|string',
            'category' => 'sometimes|required|string',
            'description' => 'nullable|string',
            'instructor_name' => 'sometimes|required|string',
            'instructor_role' => 'nullable|string',
            'instructor_avatar' => 'nullable|string',
            'duration' => 'nullable|string',
            'lessons_count' => 'nullable|integer|min:0',
            'students_count' => 'nullable|integer|min:0',
            'rating' => 'nullable|numeric|min:0|max:5',
            'price' => 'nullable|string',
            'image' => 'nullable|string',
        ]);

        $course->update($validated);

        return response()->json($course);
    }

    // حذف كورس
    public function destroy(string $id)
    {
        $course = Course::where('course_id', $id)->firstOrFail();

        $course->delete();

        return response()->json([
            'message' => 'تم حذف الكورس بنجاح',
        ]);
    }
}