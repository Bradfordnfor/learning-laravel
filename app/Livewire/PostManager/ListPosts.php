<?php

namespace App\Livewire\PostManager;

use Livewire\Component;
use App\Models\Post;

class ListPosts extends Component
{
    public $posts = [];

    // Listen for create/update/delete events so the list refreshes.
    protected $listeners = [
        'postUpdated' => 'loadPosts',
        'postCreated' => 'loadPosts',
        'postDeleted' => 'loadPosts',
    ];

    public function mount()
    {
        $this->loadPosts();
    }

    public function loadPosts()
    {
        $this->posts = Post::latest()->get();
    }

    public function deletePost($id)
    {
        Post::findOrFail($id)->delete();
        $this->loadPosts();
    }

    public function editPost($id)
    {
       
        $this->dispatch('editPost', id: $id);
    }

    public function render()
    {
        return view('livewire.post-manager.list-posts');
    }
}
