<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:1000'],
        ]);

        $comment = new Comment($data);
        $comment->user()->associate($request->user());   // user_id ফিলেবল নয়
        $post->comments()->save($comment);               // post_id বসবে

        return back()->with('success', 'মন্তব্য যোগ হয়েছে।');
    }
}
