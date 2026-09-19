<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SchoolController extends Controller
{
    public function index()
    {
        return response()->json(
            School::orderBy('sort_order')->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $validated['sort_order'] =
            ((int) School::max('sort_order')) + 1;

        if ($request->hasFile('image')) {
            $validated['image'] = $request
                ->file('image')
                ->store('schools', 'public');
        }

        $school = School::create($validated);

        return response()->json([
            'message' => 'تمت إضافة المدرسة بنجاح',
            'data' => $school,
        ], 201);
    }

    public function show($id)
    {
        return response()->json(
            School::findOrFail($id)
        );
    }

    public function update(Request $request, $id)
    {
        $school = School::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($request->hasFile('image')) {

            if ($school->image) {
                Storage::disk('public')->delete($school->image);
            }

            $validated['image'] = $request
                ->file('image')
                ->store('schools', 'public');
        }

        $school->update($validated);

        $school->refresh();

        return response()->json([
            'message' => 'تم تعديل المدرسة بنجاح',
            'data' => $school,
        ]);
    }

    /**
     * حذف المدرسة نهائيًا
     */
    public function destroy($id)
    {
        $school = School::findOrFail($id);

        if ($school->image) {
            Storage::disk('public')->delete($school->image);
        }

        $school->forceDelete();

        return response()->json([
            'message' => 'تم حذف المدرسة نهائيًا بنجاح',
        ]);
    }
}
