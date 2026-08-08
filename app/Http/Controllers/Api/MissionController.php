<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mission;

class MissionController extends Controller
{
    public function index()
    {
        $mission = Mission::with('goals')
            ->first();

        if (!$mission) {
            return response()->json([
                'message' => 'Mission data not found',
            ], 404);
        }

        return response()->json($mission);
    }
}