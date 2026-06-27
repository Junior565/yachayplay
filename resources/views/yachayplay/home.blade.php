@extends('layouts.app-students')
@section('title', 'YachayPlay - Aprende Jugando')

@section('content')
    <div class="container mx-auto px-4 py-8">
        {{-- Header --}}
        <header class="text-center mb-12">
            <div class="inline-block animate-float">
                <div class="w-32 h-32 mx-auto mb-4 bg-gradient-to-br from-yachay-orange to-yachay-star rounded-full flex items-center justify-center shadow-xl border-4 border-white">
                    <svg class="w-20 h-20 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 15l5-2.73v3.72z"/>
                    </svg>
                </div>
            </div>
            <h1 class="text-5xl font-extrabold yachay-heading mb-3">YachayPlay</h1>
            <p class="text-2xl text-yachay-green-dark font-medium">Aprende jugando en quechua y espanol</p>
        </header>

        {{-- Main Content --}}
        <main class="max-w-4xl mx-auto">
            <div class="grid md:grid-cols-2 gap-8">
                {{-- Student Entry --}}
                <div class="yachay-card yachay-card-hover border-yachay-green/40">
                    <div class="text-center">
                        <div class="w-24 h-24 mx-auto mb-4 bg-gradient-to-br from-yachay-green to-yachay-green-dark rounded-full flex items-center justify-center shadow-lg">
                            <svg class="w-14 h-14 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-yachay-green-dark mb-2">Soy Estudiante</h2>
                        <p class="text-gray-600 mb-6">Explora, juega y aprende mientras viajas por Huanuco</p>
                        <a href="{{ route('yachayplay.students.index') }}"
                           class="yachay-btn-green text-lg py-4 px-8">
                            Comenzar Aventura!
                        </a>
                    </div>
                </div>

                {{-- Teacher Entry --}}
                <div class="yachay-card yachay-card-hover border-yachay-orange/40">
                    <div class="text-center">
                        <div class="w-24 h-24 mx-auto mb-4 bg-gradient-to-br from-yachay-orange to-yachay-orange-dark rounded-full flex items-center justify-center shadow-lg">
                            <svg class="w-14 h-14 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20 6h-2.18c.11-.31.18-.65.18-1 0-1.66-1.34-3-3-3-1.05 0-1.96.54-2.5 1.35l-.5.67-.5-.68C10.96 2.54 10.05 2 9 2 7.34 2 6 3.34 6 5c0 .35.07.69.18 1H4c-1.11 0-1.99.89-1.99 2L2 19c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2zm-5-2c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zM9 4c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm11 15H4v-2h16v2zm0-5H4V8h5.08L7 10.83 8.62 12 11 8.76l1-1.36 1 1.36L15.38 12 17 10.83 14.92 8H20v6z"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-yachay-orange-dark mb-2">Soy Docente</h2>
                        <p class="text-gray-600 mb-6">Monitorea el progreso y apoya el aprendizaje de tus estudiantes</p>
                        <a href="{{ route('yachayplay.teacher.dashboard') }}"
                           class="yachay-btn-primary text-lg py-4 px-8">
                            Ver Dashboard
                        </a>
                    </div>
                </div>
            </div>

            {{-- Features --}}
            <div class="mt-16 grid md:grid-cols-3 gap-6">
                <div class="yachay-card text-center slide-up-1">
                    <div class="w-16 h-16 mx-auto mb-3 bg-yachay-yellow rounded-full flex items-center justify-center">
                        <span class="text-3xl">🎮</span>
                    </div>
                    <h3 class="font-bold text-yachay-brown mb-2">Juegos Educativos</h3>
                    <p class="text-sm text-gray-600">Matematica, lectoescritura y memoria en contextos andinos</p>
                </div>
                <div class="yachay-card text-center slide-up-2">
                    <div class="w-16 h-16 mx-auto mb-3 bg-green-100 rounded-full flex items-center justify-center">
                        <span class="text-3xl">🌎</span>
                    </div>
                    <h3 class="font-bold text-yachay-brown mb-2">Bilingue</h3>
                    <p class="text-sm text-gray-600">Aprende en espanol y quechua con contenido cultural</p>
                </div>
                <div class="yachay-card text-center slide-up-3">
                    <div class="w-16 h-16 mx-auto mb-3 bg-orange-100 rounded-full flex items-center justify-center">
                        <span class="text-3xl">📊</span>
                    </div>
                    <h3 class="font-bold text-yachay-brown mb-2">Progreso Real</h3>
                    <p class="text-sm text-gray-600">Seguimiento detallado con IA pedagogica local</p>
                </div>
            </div>
        </main>

        {{-- Footer --}}
        <footer class="text-center mt-16 text-gray-500">
            <p class="text-sm">&copy; 2024 YachayPlay - Plataforma de aprendizaje para zonas rurales de Huanuco</p>
        </footer>
    </div>
@endsection
