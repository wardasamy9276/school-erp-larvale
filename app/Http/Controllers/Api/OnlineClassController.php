<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OnlineClass;
use Illuminate\Http\Request;

class OnlineClassController extends Controller

{
    public function index()
    {
        $classes = OnlineClass::with([
            'course',
            'attendances',
        ])
            ->orderBy('start_time')
            ->get();

        return response()->json($classes);
    }

    public function show($id)
    {
        $class = OnlineClass::with([
            'course',
            'attendances',
        ])->findOrFail($id);

        return response()->json($class);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id' => [
                'nullable',
                'exists:courses,id',
            ],

            'title_ar' => [
                'required',
                'string',
                'max:255',
            ],

            'title_en' => [
                'nullable',
                'string',
                'max:255',
            ],

            'description_ar' => [
                'nullable',
                'string',
            ],

            'description_en' => [
                'nullable',
                'string',
            ],

            'teacher_name' => [
                'required',
                'string',
                'max:255',
            ],

            'start_time' => [
                'required',
                'date',
            ],

            'end_time' => [
                'required',
                'date',
                'after:start_time',
            ],

            'meeting_url' => [
                'nullable',
                'url',
            ],
        ]);

        $startTime = \Carbon\Carbon::parse($data['start_time']);
        $endTime = \Carbon\Carbon::parse($data['end_time']);

        if (now()->between($startTime, $endTime)) {
            $data['status'] = 'live';
        } elseif (now()->lt($startTime)) {
            $data['status'] = 'upcoming';
        } else {
            $data['status'] = 'ended';
        }

        $class = OnlineClass::create($data);

        return response()->json([
            'message' => 'تم إنشاء المحاضرة بنجاح',
            'data' => $class->load('course'),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $class = OnlineClass::findOrFail($id);

        $data = $request->validate([
            'course_id' => [
                'nullable',
                'exists:courses,id',
            ],

            'title_ar' => [
                'sometimes',
                'string',
                'max:255',
            ],

            'title_en' => [
                'nullable',
                'string',
                'max:255',
            ],

            'description_ar' => [
                'nullable',
                'string',
            ],

            'description_en' => [
                'nullable',
                'string',
            ],

            'teacher_name' => [
                'sometimes',
                'string',
                'max:255',
            ],

            'start_time' => [
                'sometimes',
                'date',
            ],

            'end_time' => [
                'sometimes',
                'date',
                'after:start_time',
            ],

            'meeting_url' => [
                'nullable',
                'url',
            ],

            'status' => [
                'sometimes',
                'in:upcoming,live,ended',
            ],

            'recording_url' => [
                'nullable',
                'url',
            ],

            'recording_provider' => [
                'nullable',
                'string',
                'max:100',
            ],

            'recording_published_at' => [
                'nullable',
                'date',
            ],
        ]);

        $class->update($data);

        return response()->json([
            'message' => 'تم تعديل المحاضرة بنجاح',
            'data' => $class
                ->fresh()
                ->load('course'),
        ]);
    }

    public function start($id)
    {
        $class = OnlineClass::findOrFail($id);

        $class->update([
            'status' => 'live',
        ]);

        return response()->json([
            'message' => 'تم بدء المحاضرة',
            'data' => $class->fresh(),
        ]);
    }

    public function end($id)
    {
        $class = OnlineClass::findOrFail($id);

        $class->update([
            'status' => 'ended',
        ]);

        return response()->json([
            'message' => 'تم إنهاء المحاضرة',
            'data' => $class->fresh(),
        ]);
    }

    public function saveRecording(Request $request, $id)
    {
        $class = OnlineClass::findOrFail($id);

        $data = $request->validate([
            'recording_url' => [
                'required',
                'url',
            ],

            'recording_provider' => [
                'nullable',
                'string',
                'max:100',
            ],

            'recording_published_at' => [
                'nullable',
                'date',
            ],
        ]);

        $class->update([
            'recording_url' => $data['recording_url'],

            'recording_provider' =>
                $data['recording_provider'] ?? 'external',

            'recording_published_at' =>
                $data['recording_published_at'] ?? now(),
        ]);

        return response()->json([
            'message' => 'تم حفظ الفيديو المسجل بنجاح',
            'data' => $class
                ->fresh()
                ->load('course'),
        ]);
    }

    public function attend(Request $request, $id)
    {
        $class = OnlineClass::findOrFail($id);

        if ($class->status !== 'live') {
            return response()->json([
                'message' => 'المحاضرة ليست متاحة الآن',
            ], 422);
        }

        if (!$class->meeting_url) {
            return response()->json([
                'message' => 'رابط المحاضرة غير متاح',
            ], 422);
        }

        $user = $request->user();

        $userId = $user?->id;

        $attendance = $class->attendances()->updateOrCreate(
            [
                'user_id' => $userId,
            ],
            [
                'student_name' =>
                    $request->student_name
                    ?? $user?->name
                    ?? 'Student',

                'joined_at' => now(),

                'left_at' => null,

                'attended' => true,
            ]
        );

        return response()->json([
            'message' => 'تم تسجيل الحضور بنجاح',
            'data' => $attendance,
            'meeting_url' => $class->meeting_url,
        ]);
    }

    public function leave(Request $request, $id)
    {
        $class = OnlineClass::findOrFail($id);

        $userId = $request->user()?->id;

        $attendance = $class->attendances()
            ->where('user_id', $userId)
            ->latest('joined_at')
            ->first();

        if ($attendance) {
            $attendance->update([
                'left_at' => now(),
            ]);
        }

        return response()->json([
            'message' => 'تم تسجيل مغادرة المحاضرة',
        ]);
    }

    public function attendees($id)
    {
        $class = OnlineClass::findOrFail($id);

        $attendees = $class->attendances()
            ->where('attended', true)
            ->latest('joined_at')
            ->get();

        return response()->json($attendees);
    }
}

