<div>
    <button wire:click="$parent.openCreateModal">Create Post</button>

    <hr>

    @foreach($posts as $post)
        <div style="background:aqua;padding:10px;margin:10px;">
            <h4>{{ $post->title }}</h4>
            <p>{{ $post->body }}</p>
            <button wire:click="$parent.openEditModal({{ $post->id }})">Edit</button>
            <button wire:click="$parent.openDeleteModal({{ $post->id }})">Delete</button>
        </div>
    @endforeach
</div>
