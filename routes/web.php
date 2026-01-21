<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController; 
use App\Models\Post;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home', [
        
        'posts' => Post::with('comments')->latest()->get()
    ]);
});

Route::post('/post', [PostController::class, 'save']);
Route::delete('/post/{id}', [PostController::class, 'destroy']);
Route::post('/post/{post}/comment', [CommentController::class, 'store']);

