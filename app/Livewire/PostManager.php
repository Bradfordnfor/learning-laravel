<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Post;

class PostManager extends Component
{
    public $posts = [];
    public $title = '';
    public $body = '';
    public $editingPostId = null; // null = creating, not null = editing

    protected $rules = [
        'title' => 'required|string|max:255',
        'body' => 'required|string',
    ];

    public function mount()
    {
        $this->loadPosts();
    }

    public function loadPosts()
    {
        if(auth()->check()){
            $this->posts = auth()->user()->posts()->latest()->get();
        }
    }

    public function createPost()
    {
        $this->validate();

        Post::create([
            'title' => $this->title,
            'body' => $this->body,
            'user_id' => auth()->id(),
        ]);

        $this->resetInput();
        $this->loadPosts();
    }

    public function editPost(Post $post)
    {
        if(auth()->id() !== $post->user_id) return;

        $this->editingPostId = $post->id;
        $this->title = $post->title;
        $this->body = $post->body;
    }

    public function updatePost()
    {
        $this->validate();

        $post = Post::find($this->editingPostId);
        if(!$post || auth()->id() !== $post->user_id) return;

        $post->update([
            'title' => $this->title,
            'body' => $this->body,
        ]);

        $this->resetInput();
        $this->loadPosts();
    }

    public function deletePost(Post $post)
    {
        if(auth()->id() !== $post->user_id) return;

        $post->delete();
        $this->loadPosts();
    }

    public function resetInput()
    {
        $this->title = '';
        $this->body = '';
        $this->editingPostId = null;
    }

    public function render()
    {
        return view('livewire.post-manager');
    }
}
