<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LmsSystemSection;
use Illuminate\Http\Request;

class LmsSystemSectionController extends Controller
{
    public function index()
    {
        return response()->json(LmsSystemSection::all(), 200);
    }
}
