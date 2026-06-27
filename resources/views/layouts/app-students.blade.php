<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'YachayPlay - Aprende Jugando')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="yachay-bg-student min-h-screen relative overflow-x-hidden">
    {{-- Decorative background shapes --}}
    <div class="pointer-events-none fixed inset-0 z-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -top-20 -left-20 w-64 h-64 rounded-full bg-yachay-yellow/20"></div>
        <div class="absolute top-1/3 -right-16 w-48 h-48 rounded-full bg-yachay-green/10"></div>
        <div class="absolute bottom-10 left-1/4 w-36 h-36 rounded-full bg-yachay-sky/15"></div>
    </div>

    <div class="relative z-10">
        @yield('content')
    </div>
</body>
</html>
