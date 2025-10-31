<div>
    @auth
    <center>
        <p>Welcome.</p>
        <form wire:submit.prevent="createPost" @if($editingPostId) wire:submit.prevent="updatePost" @endif>
            @csrf
            <h2>{{ $editingPostId ? 'Edit Post' : 'Create a new Post' }}</h2>
            <input type="text" wire:model="title" placeholder="post title" style="margin-bottom: 4px">
            @error('title') <span style="color:red">{{ $message }}</span> @enderror
            <textarea wire:model="body" placeholder="post content"></textarea>
            @error('body') <span style="color:red">{{ $message }}</span> @enderror
            <button type="submit">{{ $editingPostId ? 'Update Post' : 'Upload Post' }}</button>
            @if($editingPostId)
            <button type="button" wire:click="resetInput">Cancel</button>
            @endif
        </form>

        <hr class="border-gray-300">

        <h2>ALL POSTS</h2>
        @foreach ($posts as $post)
        <div style="background-color: aqua; padding:10px; margin:10px;">
            <h4>{{ $post->title }}</h4>
            <div style="margin: 10px">{{ $post->body }}</div>

            <button wire:click="editPost({{ $post->id }})">Edit</button>
            <button wire:click="deletePost({{ $post->id }})">Delete</button>
        </div>
        @endforeach
    </center>
    @else
    <center>
        <div>
            <h2>Register</h2>
            <form action="/register" method="POST" >
                @csrf
                <input name="name" type="text" placeholder="name" >
                <input name="email" type="email" placeholder="email e.g a@b.com" >
                <input name="password" type="password" placeholder="password" >
                <div style="margin-top: 8px">
                    <button>Register</button>
                </div>  
            </form>
        </div>
        <hr class="border-gray-300">
        <div>
            <h2>Login</h2>
            <form action="/login" method="POST">
                @csrf
                <input name="loginname" type="text" placeholder="name">
                <input name="loginpassword" type="password" placeholder="password" >
                <div style="margin-top: 8px">
                    <button>Login</button>
                </div>  
            </form>
        </div>
    </center>
    @endauth
</div>
