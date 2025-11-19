<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Toko Boneka') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4fff4; }
        .app-nav { background: transparent; padding: 12px 18px; }
    </style>
</head>
<body>
<nav class="app-nav d-flex justify-content-between align-items-center">
    <div>
        {{-- brand removed as requested --}}
    </div>
    <div>
        @auth
            <span class="me-3 text-success">{{ auth()->user()->name ?? auth()->user()->email }}</span>
            <a href="{{ route('cart') }}" class="btn btn-light btn-sm me-2"><i class="bi bi-cart3"></i></a>
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn btn-outline-success btn-sm">Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
        @else
            <a href="{{ route('login') }}" class="btn btn-success btn-sm">Login</a>
        @endauth
    </div>
</nav>

<main class="container py-4">
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>