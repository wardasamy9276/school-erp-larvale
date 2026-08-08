<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OnlineClass;
use Illuminate\Http\Request;


class OnlineClassController extends Controller
{

    public function index()
    {
        return response()->json(
            OnlineClass::all()
        );
    }



    public function show($id)
    {
        return response()->json(
            OnlineClass::findOrFail($id)
        );
    }



    public function attend(Request $request,$id)
    {

        $class = OnlineClass::findOrFail($id);


        $attendance =
        $class->attendances()->create([

            "student_name" =>
            $request->student_name,

            "joined_at" =>
            now(),

            "attended" =>
            true

        ]);


        return response()->json([
            "message"=>"تم تسجيل الحضور",
            "data"=>$attendance
        ]);

    }

}