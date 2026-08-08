<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DemoRequest;
use Illuminate\Http\Request;

class DemoRequestController extends Controller
{

    public function store(Request $request)
    {

        $data = $request->validate([

            'name'=>'required',

            'phone'=>'required',

            'email'=>'nullable|email',

            'school'=>'nullable',

            'message'=>'nullable',

        ]);


        $demo = DemoRequest::create($data);


        return response()->json([
            'message'=>'تم إرسال الطلب بنجاح',
            'data'=>$demo
        ],201);

    }


    public function index()
    {
        return DemoRequest::latest()->get();
        
    }

}