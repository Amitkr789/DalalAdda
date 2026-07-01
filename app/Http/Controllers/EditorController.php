<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EditorController extends Controller
{
    public function upload(Request $request)
    {
        if($request->hasFile('upload'))
        {
            $file = $request->file('upload');

            $name = time().'.'.$file->getClientOriginalExtension();

            $file->move(
                public_path('uploads/editor'),
                $name
            );

            return response()->json([

                'url' => asset(
                    'uploads/editor/'.$name
                )

            ]);
        }
    }
}