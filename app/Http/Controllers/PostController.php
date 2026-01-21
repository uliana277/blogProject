<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function save(Request $request)
    {
        $validatedData = $request->validate([
            "body" => "required|min:20",
            "id" => "nullable|integer"
        ]);

        if (isset($validatedData["id"]) && $validatedData["id"]) {
            $post = Post::find($validatedData["id"]);
            if ($post) {
                $post->body = $validatedData["body"];
                $post->save();
            }
        } else {
            Post::create([
                "body" => $validatedData["body"]
            ]);
        }

        return back();
    }

  
    public function destroy($id)
    {
        $post = Post::findOrFail($id); 
        $post->delete(); 

        return back(); 
    }
}