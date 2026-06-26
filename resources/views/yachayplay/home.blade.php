<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YachayPlay - Aprende Jugando</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-amber-50 via-orange-50 to-emerald-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <header class="text-center mb-12">
            <div class="inline-block">
                <div class="w-32 h-32 mx-auto mb-4 bg-gradient-to-br from-amber-400 to-orange-500 rounded-full flex items-center justify-center shadow-lg">
                    <svg class="w-20 h-20 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 15l5-2.73v3.72z"/>
                    </svg>
                </div>
            </div>
            <h1 class="text-5xl font-bold text-amber-800 mb-3">YachayPlay</h1>
            <p class="text-2xl text-emerald-700 font-medium">Aprende jugando en quechua y español</p>
        </header>

        <!-- Main Content -->
        <main class="max-w-4xl mx-auto">
            <div class="grid md:grid-cols-2 gap-8">
                <!-- Student Entry -->
                <div class="bg-white rounded-3xl shadow-xl p-8 transform hover:scale-105 transition-transform duration-300 border-4 border-amber-300">
                    <div class="text-center">
                        <div class="w-24 h-24 mx-auto mb-4 bg-gradient-to-br from-emerald-400 to-teal-500 rounded-full flex items-center justify-center">
                            <svg class="w-14 h-14 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-emerald-800 mb-2">Soy Estudiante</h2>
                        <p class="text-gray-600 mb-6">Explora, juega y aprende mientras viajas por Huánuco</p>
                        <a href="{{ route('yachayplay.students.index') }}" 
                           class="inline-block bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-bold py-4 px-8 rounded-full text-lg shadow-lg hover:shadow-xl transition-all duration-300">
                            ¡Comenzar Aventura!
                        </a>
                    </div>
                </div>

                <!-- Teacher Entry -->
                <div class="bg-white rounded-3xl shadow-xl p-8 transform hover:scale-105 transition-transform duration-300 border-4 border-orange-300">
                    <div class="text-center">
                        <div class="w-24 h-24 mx-auto mb-4 bg-gradient-to-br from-orange-400 to-amber-500 rounded-full flex items-center justify-center">
                            <svg class="w-14 h-14 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20 6h-2.18c.11-.31.18-.65.18-1 0-1.66-1.34-3-3-3-1.05 0-1.96.54-2.5 1.35l-.5.67-.5-.68C10.96 2.54 10.05 2 9 2 7.34 2 6 3.34 6 5c0 .35.07.69.18 1H4c-1.11 0-1.99.89-1.99 2L2 19c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2zm-5-2c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zM9 4c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm11 15H4v-2h16v2zm0-5H4V8h5.08L7 10.83 8.62 12 11 8.76l1-1.36 1 1.36L15.38 12 17 10.83 14.92 8H20v6z"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-orange-800 mb-2">Soy Docente</h2>
                        <p class="text-gray-600 mb-6">Monitorea el progreso y apoya el aprendizaje de tus estudiantes</p>
                        <a href="{{ route('yachayplay.teacher.dashboard') }}" 
                           class="inline-block bg-gradient-to-r from-orange-500 to-amber-600 text-white font-bold py-4 px-8 rounded-full text-lg shadow-lg hover:shadow-xl transition-all duration-300">
                            Ver Dashboard
                        </a>
                    </div>
                </div>
            </div>

            <!-- Features -->
            <div class="mt-16 grid md:grid-cols-3 gap-6">
                <div class="bg-white/80 backdrop-blur rounded-2xl p-6 shadow-lg text-center">
                    <div class="w-16 h-16 mx-auto mb-3 bg-amber-100 rounded-full flex items-center justify-center">
                        <span class="text-3xl">🎮</span>
                    </div>
                    <h3 class="font-bold text-amber-800 mb-2">Juegos Educativos</h3>
                    <p class="text-sm text-gray-600">Matemática, lectoescritura y memoria en contextos andinos</p>
                </div>
                <div class="bg-white/80 backdrop-blur rounded-2xl p-6 shadow-lg text-center">
                    <div class="w-16 h-16 mx-auto mb-3 bg-emerald-100 rounded-full flex items-center justify-center">
                        <span class="text-3xl">🌎</span>
                    </div>
                    <h3 class="font-bold text-emerald-800 mb-2">Bilingüe</h3>
                    <p class="text-sm text-gray-600">Aprende en español y quechua con contenido cultural</p>
                </div>
                <div class="bg-white/80 backdrop-blur rounded-2xl p-6 shadow-lg text-center">
                    <div class="w-16 h-16 mx-auto mb-3 bg-orange-100 rounded-full flex items-center justify-center">
                        <span class="text-3xl">📊</span>
                    </div>
                    <h3 class="font-bold text-orange-800 mb-2">Progreso Real</h3>
                    <p class="text-sm text-gray-600">Seguimiento detallado con IA pedagógica local</p>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="text-center mt-16 text-gray-500">
            <p class="text-sm">© 2024 YachayPlay - Plataforma de aprendizaje para zonas rurales de Huánuco</p>
        </footer>
    </div>
</body>
</html>
