<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado - YachayPlay</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-amber-50 via-orange-50 to-emerald-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <header class="text-center mb-8">
            <h1 class="text-4xl font-bold text-amber-800 mb-2">¡Juego Completado!</h1>
            <p class="text-lg text-emerald-700">{{ $game->title }} - {{ $game->location }}</p>
        </header>

        <!-- Results -->
        <main class="max-w-2xl mx-auto">
            <!-- Score Card -->
            <div class="bg-white rounded-3xl shadow-2xl p-8 mb-6 text-center">
                <div class="w-32 h-32 mx-auto mb-4 bg-gradient-to-br from-amber-400 to-orange-500 rounded-full flex items-center justify-center shadow-lg">
                    <span class="text-6xl">🏆</span>
                </div>
                <h2 class="text-3xl font-bold text-gray-800 mb-2">Puntaje Final</h2>
                <p class="text-5xl font-bold text-amber-600 mb-6">{{ $totalScore }} ⭐</p>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-green-100 rounded-2xl p-4">
                        <p class="text-green-800 font-medium">Correctas</p>
                        <p class="text-3xl font-bold text-green-600">{{ $correctCount }}</p>
                    </div>
                    <div class="bg-red-100 rounded-2xl p-4">
                        <p class="text-red-800 font-medium">Incorrectas</p>
                        <p class="text-3xl font-bold text-red-600">{{ $totalCount - $correctCount }}</p>
                    </div>
                </div>
            </div>

            <!-- Achievement (if unlocked) -->
            @if($totalScore >= 30)
                <div class="bg-gradient-to-r from-amber-100 to-orange-100 rounded-3xl shadow-xl p-6 mb-6 text-center border-4 border-amber-300">
                    <div class="text-4xl mb-2">🎖️</div>
                    <h3 class="text-2xl font-bold text-amber-800 mb-2">¡Nuevo Logro!</h3>
                    <p class="text-amber-700">Has desbloqueado una medalla por tu excelente desempeño</p>
                </div>
            @endif

            <!-- AI Recommendation -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <h3 class="text-xl font-bold text-emerald-800 mb-3">🤖 Recomendación de IA</h3>
                <p class="text-gray-700">
                    @php
                        $accuracy = $totalCount > 0 ? ($correctCount / $totalCount) * 100 : 0;
                        if ($accuracy >= 80) {
                            echo "¡Excelente trabajo! Estás demostrando un gran aprendizaje en " . $game->type . ". Sigue practicando para mantener tu nivel.";
                        } elseif ($accuracy >= 60) {
                            echo "Buen progreso. En " . $game->type . " estás mejorando, pero puedes practicar un poco más para alcanzar la excelencia.";
                        } else {
                            echo "No te rindas. En " . $game->type . " necesitas más práctica. Intenta repasar los conceptos básicos y vuelve a intentarlo.";
                        }
                    @endphp
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('yachayplay.students.map', $student) }}" 
                   class="bg-gradient-to-r from-emerald-500 to-teal-600 text-white font-bold py-4 px-8 rounded-full text-lg shadow-lg hover:shadow-xl transition-all text-center">
                    Volver al Mapa
                </a>
                <a href="{{ route('yachayplay.games.play', [$student, $game]) }}" 
                   class="bg-gradient-to-r from-orange-500 to-amber-600 text-white font-bold py-4 px-8 rounded-full text-lg shadow-lg hover:shadow-xl transition-all text-center">
                    Jugar de Nuevo
                </a>
            </div>
        </main>
    </div>
</body>
</html>
