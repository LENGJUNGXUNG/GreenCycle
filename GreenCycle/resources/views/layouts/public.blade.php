<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'GreenCycle' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">♻ GreenCycle</a>
        <div class="ms-auto d-flex gap-2">
            <a class="btn btn-sm btn-outline-success" href="{{ route('about') }}">About</a>
            <a class="btn btn-sm btn-outline-primary" href="{{ route('login') }}">Login</a>
            <a class="btn btn-sm btn-success" href="{{ route('register') }}">Register</a>
        </div>
    </div>
</nav>

@yield('content')

<footer class="bg-dark text-light mt-5 py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-2 small">
        <div>© {{ now()->year }} GreenCycle</div>
        <div>
            <a class="text-light" href="#">Terms of Service</a> ·
            <a class="text-light" href="mailto:contact@greencycle.org">Contact Us</a>
        </div>
        <div>
            <a class="text-light" href="https://facebook.com">Facebook</a> ·
            <a class="text-light" href="https://instagram.com">Instagram</a> ·
            <a class="text-light" href="https://x.com">X</a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
