<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
       
        $validated = $request->validate([
            'username' => 'required|string|max:50',
            'body' => 'required|string|min:3',
        ]);

       
        $post->comments()->create([
            'username' => $validated['username'],
            'body' => $validated['body'],
        ]);

  
        return back();
    }
}