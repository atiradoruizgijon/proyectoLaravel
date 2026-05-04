<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,650;0,9..144,700;1,9..144,500&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <link rel="stylesheet" href="{{ asset('css/proyecto.css') }}">
</head>
<body class="proyecto-body">
    <header class="proyecto-header">
        <a href="{{ route('home') }}" class="proyecto-logo-link">
            <h1 class="proyecto-logo">Catálogo bibliográfico</h1>
        </a>
        <nav class="proyecto-nav" aria-label="Principal">
            <a href="{{ route('home') }}">Inicio</a>
            <a href="{{ route('libros.index') }}">Catálogo</a>
            <a href="{{ route('libros.create') }}">Alta</a>
        </nav>
    </header>

    <main class="proyecto-main">
        @if (session('ok'))
            <p class="proyecto-message proyecto-message-success" role="status">{{ session('ok') }}</p>
        @endif

        @yield('content')
    </main>

    <footer class="proyecto-footer">
        <p>Fondo bibliográfico — {{ date('Y') }}</p>
    </footer>
</body>
</html>
