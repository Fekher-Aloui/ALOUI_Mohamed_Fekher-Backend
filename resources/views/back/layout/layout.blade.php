<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - @yield('title')</title>
    <link rel="stylesheet" href="{{ asset('furni/css/bootstrap.min.css') }}">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
    <a class="navbar-brand" href="{{ route('dashboard') }}">Admin</a>
    <div class="collapse navbar-collapse">
        <ul class="navbar-nav me-auto">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('home') }}">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('back.posts.index') }}">Gestion des articles</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('back.testimonials.index') }}">Gestion des témoignages</a>
            </li>
        </ul>
        <span class="navbar-text text-white me-3">
            Bienvenue {{ auth()->user()->name }}
        </span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-light btn-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

<script src="{{ asset('furni/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>