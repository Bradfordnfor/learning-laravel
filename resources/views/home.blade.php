<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning Laravel Livewire</title>
    @livewireStyles
</head>
<body>

    @auth
        <center>
            <p>Welcome, {{ auth()->user()->name }}.</p>
            <form action="/logout" method="POST">
                @csrf
                <button>Logout</button>
            </form>
            <hr class="border-gray-300">

            <!-- Livewire PostManager Component -->
            @livewire('post-manager')
        </center>
    @else
        <center>
            <div>
                <h2>Register</h2>
                <form action="/register" method="POST">
                    @csrf
                    <input name="name" type="text" placeholder="name">
                    <input name="email" type="email" placeholder="email e.g a@b.com">
                    <input name="password" type="password" placeholder="password">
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
                    <input name="loginpassword" type="password" placeholder="password">
                    <div style="margin-top: 8px">
                        <button>Login</button>
                    </div>  
                </form>
            </div>
        </center>
    @endauth

    @livewireScripts
</body>
</html>
