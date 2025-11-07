<?php

namespace App\Livewire\PostManager;

use Livewire\Component;
use App\Models\Post;

class EditPost extends Component
{
    public $isOpen = false;
    public $postId, $title, $body;

    protected $listeners = ['openEditModal'];

    protected $rules = [
        'title' => 'required|min:3',
        'body' => 'required|min:5',
    ];

    public function openEditModal($data)
    {
        $postId = $data['id'];
        $post = Post::findOrFail($postId);

        $this->postId = $postId;
        $this->title = $post->title;
        $this->body = $post->body;
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    public function update()
    {
        $this->validate();

        Post::findOrFail($this->postId)->update([
            'title' => $this->title,
            'body' => $this->body,
        ]);

        // Emit an event to notify other components to reload data.
        $this->dispatch('postUpdated');
        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.post-manager.edit-post');
    }
}
