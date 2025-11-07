<?php

namespace App\Livewire\PostManager;

use Livewire\Component;
use App\Models\Post;

class PostManager extends Component
{
    public $posts = [];

    protected $listeners = [
        'postUpdated' => 'refreshPosts',
        'postCreated' => 'refreshPosts',
        'postDeleted' => 'refreshPosts',
    ];

    public function mount()
    {
        $this->refreshPosts();
    }

    public function refreshPosts()
    {
        $this->posts = auth()->check() ? auth()->user()->posts()->latest()->get() : [];
    }

    public function render()
    {
        return view('livewire.post-manager.post-manager');
    }

    // Methods called from child components (via $parent.*) or from Blade
    // These will forward modal open events to the respective child components.
    public function openCreateModal()
    {
        $this->dispatch('showCreateModal');
    }

    public function openEditModal($id)
    {
        // child EditPost expects an array with 'id' key
        $this->dispatch('openEditModal', ['id' => $id]);
    }

    public function openDeleteModal($id)
    {
        // child DeletePost expects an array with 'id' key
        $this->dispatch('openDeleteModal', ['id' => $id]);
    }

    public function layout()
    {
        return 'components.layouts.app';
    }
}
