<div>
    @auth
        <center>
            <p>Welcome, {{ auth()->user()->name }}!</p>
            <form action="/logout" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
            <hr>
        </center>

        <div>
            <livewire:post-manager.list-posts />
            <livewire:post-manager.create-post />
            <livewire:post-manager.edit-post />
            <livewire:post-manager.delete-post />
        </div>

    @else
        <center>
            <h2>Register</h2>
            <form action="/register" method="POST">
                <div>
                    @csrf
                    <input name="name" type="text" placeholder="Name">
                    <input name="email" type="email" placeholder="Email">
                    <input name="password" type="password" placeholder="Password">
                </div>
                <button>Register</button>
            </form>

            <hr>

            <h2>Login</h2>
            <form action="/login" method="POST">
               <div>
                 @csrf
                <input name="loginname" type="text" placeholder="Name">
                <input name="loginpassword" type="password" placeholder="Password">
               </div>
                <button>Login</button>
            </form>
        </center>
    @endauth
</div>
