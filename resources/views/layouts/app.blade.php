<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/products">quiz Store</a>

        <div class="ms-auto d-flex gap-2">
            @auth
                <a class="btn btn-outline-light btn-sm" href="{{ route('dashboard') }}">Dashboard</a>

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btشn-danger btn-sm">Logout</button>
                </form>
            @else
                <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Login</a>
                <a class="btn btn-warning btn-sm" href="{{ route('register') }}">Signup</a>
            @endauth
        </div>
    </div>
</nav>

<div class="container py-4">
    @yield('content')
</div>

</body>
</html>
