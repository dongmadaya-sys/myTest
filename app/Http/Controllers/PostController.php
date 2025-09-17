<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function deletePost(Post $post)
    {
        if(auth()->id() === $post->user_id){
        $post->delete();
        }
        return redirect('/');
    }

    public function showEditScreen(Post $post)
    {
        if(auth()->id() != $post->user_id){
            return redirect('/');
        }
        return view('edit-post', ['post' => $post]);
    }
    public function createPost(Request $request)
    {
        $incomingData = $request->validate([
            'title' => 'required',
            'body' => 'required'
        ]);

        $incomingData['title'] = strip_tags($incomingData['title']);
        $incomingData['body'] = strip_tags($incomingData['body']);
        $incomingData['user_id'] = auth()->id();
        Post::create($incomingData);
        return redirect('/');
    }

    public function update(Request $request, Post $post)
    {
        if(auth()->id() != $post->user_id){
            return redirect('/');
        }
        $incomingData = $request->validate([
            'title' => 'required',
            'body' => 'required'
        ]);

        $incomingData['title'] = strip_tags($incomingData['title']);
        $incomingData['body'] = strip_tags($incomingData['body']);
        $post->update($incomingData);
        return redirect('/');
    }
}
