<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Theatre Manager - @yield('title', 'Dashboard')</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

    html {
        height: 100%;
    }
    body {

        display: flex;
        flex-direction: column;
        min-height: 100vh;


        background: linear-gradient(135deg,#1f2937 0%, #0f172a 100%);
        color: #f8fafc;
    }


    main.container {
        flex-grow: 1;
    }


    .card {
        border-radius: 1rem;
        box-shadow: 0 6px 28px rgba(2,6,23,0.6);
        border: none;
    }


    .navbar-nav .nav-link {
        color: rgba(255,255,255,0.9) !important;
        transition: color 0.3s ease, border-bottom 0.3s ease; /* Add transition for smoothness */
    }

    .navbar-nav .nav-link:hover {
        color: #fca311 !important;
        border-bottom: 2px solid #fca311;
    }


    .navbar-brand {
        font-family: Arial, sans-serif;
        font-weight: 700;
    }

    .hero {
        padding: 6rem 0;
        text-align: center;
    }
    .muted-ghost { color: rgba(255,255,255,0.7); }


    footer.app-footer {
        background-color: rgba(2,6,23,0.8);
    }
</style>

@stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
<div class="container">

    <a class="navbar-brand" href="{{ route('landing') }}">🎥 StageCraft</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"
    aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
    </button>

    <div id="nav" class="collapse navbar-collapse">
    <ul class="navbar-nav ms-auto">

        <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('plays.index') }}">Plays</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('performances.index') }}">Performances</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('actors.index') }}">Actors</a></li>
    </ul>
    </div>
</div>
</nav>

<main class="container my-5">
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@yield('content')
</main>


<footer class="text-white text-center py-3 app-footer">
    <div class="container">
        <small>&copy; {{ date('Y') }} StageCraft Studio. All Rights Reserved.</small>
    </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
