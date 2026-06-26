<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $game->title }} - YachayPlay</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="{{ asset('js/yachayplay/game-engine.js') }}" defer></script>
</head>
<body class="bg-gradient-to-br from-amber-50 via-orange-50 to-emerald-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <header class="flex justify-between items-center mb-6">
            <a href="{{ route('yachayplay.students.map', $student) }}" class="text-amber-600 hover:text-amber-800 font-medium">
                ← Volver al mapa
            </a>
            <div class="text-center">
                <h1 class="text-2xl font-bold text-amber-800">{{ $game->title }}</h1>
                <p class="text-emerald-700">{{ $game->location }}</p>
            </div>
            <div class="bg-white rounded-full px-4 py-2 shadow-lg">
                <span class="text-amber-600 font-bold" id="score-display">0 ⭐</span>
            </div>
        </header>

        <!-- Game Container -->
        <main class="max-w-4xl mx-auto">
            <!-- Progress Bar -->
            <div class="bg-white rounded-2xl shadow-lg p-4 mb-6">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-gray-600 font-medium">Progreso</span>
                    <span class="text-amber-600 font-bold" id="progress-text">0/{{ $questions->count() }}</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-4">
                    <div class="bg-gradient-to-r from-amber-400 to-orange-500 h-4 rounded-full transition-all duration-500" 
                         id="progress-bar" style="width: 0%"></div>
                </div>
            </div>

            <!-- Question Card -->
            <div class="bg-white rounded-3xl shadow-2xl p-8 mb-6" id="question-card">
                <!-- Question in Spanish -->
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4" id="question-es">
                        {{ $questions[0]->question_es }}
                    </h2>
                    @if($student->preferred_language === 'qu' || $questions[0]->question_qu)
                        <p class="text-lg text-emerald-700 italic" id="question-qu">
                            {{ $questions[0]->question_qu }}
                        </p>
                    @endif
                </div>

                <!-- Options -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4" id="options-container">
                    <!-- Options will be loaded dynamically by JavaScript -->
                </div>

                <!-- Feedback (hidden initially) -->
                <div id="feedback" class="hidden mt-6 p-4 rounded-2xl text-center">
                    <p class="text-xl font-bold" id="feedback-text"></p>
                    <p class="text-gray-600 mt-2" id="explanation"></p>
                </div>
            </div>

            <!-- Timer -->
            <div class="bg-white rounded-2xl shadow-lg p-4 text-center">
                <p class="text-gray-600">Tiempo</p>
                <p class="text-3xl font-bold text-amber-600" id="timer">00:00</p>
            </div>
        </main>
    </div>

    <!-- Hidden data for JavaScript -->
    <script>
        const gameData = {
            studentId: {{ $student->id }},
            gameId: {{ $game->id }},
            questions: @json($questions),
            currentQuestionIndex: 0,
            score: 0,
            startTime: Date.now()
        };
    </script>
</body>
</html>
