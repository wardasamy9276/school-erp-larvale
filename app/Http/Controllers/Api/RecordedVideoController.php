<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RecordedVideo;
use Illuminate\Http\Request;

class RecordedVideoController extends Controller
{
    public function index()
    {
        $videos = RecordedVideo::with('course')
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->latest()
            ->get();

        return response()->json($videos);
    }

    public function show($id)
    {
        $video = RecordedVideo::with('course')->findOrFail($id);

        return response()->json($video);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'nullable|exists:courses,id',
            'title_ar' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'video_url' => 'required|url',
            'thumbnail_url' => 'nullable|url',
            'duration_minutes' => 'nullable|integer|min:0',
            'sort_order' => 'nullable|integer|min:0',
            'is_published' => 'nullable|boolean',
        ]);

        $video = RecordedVideo::create($validated);

        return response()->json([
            'message' => 'Recorded video created successfully',
            'data' => $video->load('course'),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $video = RecordedVideo::findOrFail($id);

        $validated = $request->validate([
            'course_id' => 'nullable|exists:courses,id',
            'title_ar' => 'sometimes|required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'video_url' => 'sometimes|required|url',
            'thumbnail_url' => 'nullable|url',
            'duration_minutes' => 'nullable|integer|min:0',
            'sort_order' => 'nullable|integer|min:0',
            'is_published' => 'nullable|boolean',
        ]);

        $video->update($validated);

        return response()->json([
            'message' => 'Recorded video updated successfully',
            'data' => $video->load('course'),
        ]);
    }

    public function destroy($id)
    {
        $video = RecordedVideo::findOrFail($id);

        $video->delete();

        return response()->json([
            'message' => 'Recorded video deleted successfully',
        ]);
    }
}

