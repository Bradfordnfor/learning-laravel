<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    
    
    public function deletePost(Post $post){
        if(auth()->user()->id !== $post['user_id']){
            return redirect('/');
        }
        $post->delete();
    }
    public function updatePost(Post $post, Request $request){
        if(auth()->user()->id !== $post['user_id']){
            return redirect('/');
        }
       $inputtedData = $request->validate([
        'title' => 'required',
        'body' => 'required'
     ]); 
     $post->update($inputtedData);
     return redirect('/');
    }
    public function editPost(Post $post){
        if(auth()->user()->id !== $post['user_id']){
            return redirect('/');
        }
         return view('edit-post', ['post'=> $post]);
    }
    
    public function createPost(Request $request){
     $inputtedData = $request->validate([
        'title' => 'required',
        'body' => 'required'
     ]);
     $inputtedData['user_id'] = auth()->id();
     Post::create($inputtedData);
     return redirect('/');
    }
}
