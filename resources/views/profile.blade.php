<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
</head>
<body>
    <h1>Welcome, {{ Auth::user()->name }}</h1>
    <p>Your ID: {{ Auth::id() }}</p>
    <a href="{{ route('logout') }}">Logout</a>
</body>
<div class="container">
    @auth
        <p>Selamat datang, {{ Auth::user()->name }}!</p>
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @endauth

    @guest
        <p>Silakan login untuk mengakses fitur ini.</p>
        <a href="{{ route('login') }}">Login</a>
    @endguest
</div>
</html>
