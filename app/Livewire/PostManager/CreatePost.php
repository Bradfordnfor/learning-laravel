<?php

namespace App\Livewire\PostManager;

use Livewire\Component;
use App\Models\Post;

class CreatePost extends Component
{
    public $isOpen = false;
    public $title, $body;
    protected $listeners = ['showCreateModal'];

    protected $rules = [
        'title' => 'required|min:3',
        'body' => 'required|min:5',
    ];

    public function showCreateModal()
    {
        $this->reset(['title', 'body']);
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    public function create()
    {
        $this->validate();

        Post::create([
            'title' => $this->title,
            'body' => $this->body,
            'user_id' => auth()->id(),
        ]);

        // Emit a global Livewire event so sibling components (like ListPosts)
        // can listen and refresh their data.
        $this->dispatch('postCreated');
        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.post-manager.create-post');
    }
}
