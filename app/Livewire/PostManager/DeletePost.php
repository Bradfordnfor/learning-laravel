<?php

namespace App\Livewire\PostManager;

use Livewire\Component;
use App\Models\Post;

class DeletePost extends Component
{
    public $isOpen = false;
    public $postId;

    protected $listeners = ['openDeleteModal'];

    public function openDeleteModal($data)
    {
        // Accept either an array with ['id' => x] or a plain id value.
        if (is_array($data) && array_key_exists('id', $data)) {
            $this->postId = $data['id'];
        } else {
            $this->postId = $data;
        }

        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    public function delete()
    {
        // Use destroy which returns number of deleted records (0 or 1).
        $deleted = Post::destroy($this->postId);

        if ($deleted) {
            // Emit a global event so sibling/listener components reload.
            $this->dispatch('postDeleted');
            session()->flash('success', 'Post deleted.');
        } else {
            session()->flash('error', 'Post not found or already deleted.');
        }

        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.post-manager.delete-post');
    }
}
