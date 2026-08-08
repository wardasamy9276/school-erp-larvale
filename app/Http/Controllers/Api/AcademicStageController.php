<?php
// app/Http/Controllers/Api/AcademicStageController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AcademicStage;
use Illuminate\Http\JsonResponse;

class AcademicStageController extends Controller
{
    public function index(): JsonResponse
    {
        $stages = AcademicStage::all();
        return response()->json($stages, 200);
    }
}
