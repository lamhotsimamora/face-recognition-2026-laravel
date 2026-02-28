<?php

namespace App\Http\Controllers;

use App\Models\Embedding;
use App\Models\Faces;
use Illuminate\Http\Request;

class FaceController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'embedding' => 'required|array'
        ]);
          // check if face id is already registered or not
        $count = Faces::where('name', $request->name)->count();
        
        $face = null;
        if ($count>0){
            $face = Faces::where('name', $request->name)->first();
        }else{
             $face = Faces::create([
                'name' => $request->name,
                'embedding' => $request->embedding
            ]);
        }
        
        Embedding::create([
            'face_id' => $face->id,
            'embedding' => $request->embedding
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Face saved'
        ]);
    }

    public function index()
    {
        return response()->json(
            \App\Models\ViewFaces::all()
        );
    }
}
