<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Models\EducationalStage;

class EducationalStageController extends Controller
{
    public function index()
    {
        return response()->json(EducationalStage::all());
    }
}