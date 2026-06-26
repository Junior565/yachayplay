<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pregunta - YachayPlay</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 min-h-screen">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-xl fixed h-full z-10">
            <div class="p-6 border-b border-gray-200">
                <h1 class="text-2xl font-bold text-indigo-600">YachayPlay</h1>
                <p class="text-sm text-gray-500">Panel Docente</p>
            </div>
            
            <nav class="p-4">
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('yachayplay.teacher.dashboard') }}" 
                           class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-100 text-gray-700 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            Dashboard
                        </a>
                    </li>
                </ul>
            </nav>
            
            <div class="absolute bottom-0 w-full p-4 border-t border-gray-200">
                <a href="{{ route('yachayplay.home') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-red-50 text-red-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    Salir
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-64 p-8">
            <div class="max-w-3xl mx-auto">
                <div class="mb-6">
                    <a href="{{ route('yachayplay.teacher.dashboard') }}" 
                       class="text-blue-600 hover:text-blue-800 font-medium flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Volver al Dashboard
                    </a>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-8">
                    <h1 class="text-3xl font-bold text-slate-800 mb-6 flex items-center gap-3">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Editar Pregunta
                    </h1>

                    <form method="POST" action="{{ route('yachayplay.teacher.questions.update', $question) }}">
                        @csrf
                        @method('PUT')

                        <div class="space-y-6">
                            <div>
                                <label for="game_id" class="block text-sm font-medium text-gray-700 mb-2">Juego</label>
                                <select id="game_id" name="game_id" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                    @foreach($games as $game)
                                        <option value="{{ $game->id }}" {{ $question->game_id === $game->id ? 'selected' : '' }}>{{ $game->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="question_es" class="block text-sm font-medium text-gray-700 mb-2">Pregunta (Español) *</label>
                                <textarea id="question_es" name="question_es" required rows="2"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ $question->question_es }}</textarea>
                            </div>

                            <div>
                                <label for="question_qu" class="block text-sm font-medium text-gray-700 mb-2">Pregunta (Quechua)</label>
                                <textarea id="question_qu" name="question_qu" rows="2"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ $question->question_qu }}</textarea>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="option_a" class="block text-sm font-medium text-gray-700 mb-2">Opción A *</label>
                                    <input type="text" id="option_a" name="option_a" required value="{{ $question->option_a }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label for="option_b" class="block text-sm font-medium text-gray-700 mb-2">Opción B *</label>
                                    <input type="text" id="option_b" name="option_b" required value="{{ $question->option_b }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label for="option_c" class="block text-sm font-medium text-gray-700 mb-2">Opción C *</label>
                                    <input type="text" id="option_c" name="option_c" required value="{{ $question->option_c }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label for="option_d" class="block text-sm font-medium text-gray-700 mb-2">Opción D *</label>
                                    <input type="text" id="option_d" name="option_d" required value="{{ $question->option_d }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                </div>
                            </div>

                            <div>
                                <label for="correct_option" class="block text-sm font-medium text-gray-700 mb-2">Opción Correcta *</label>
                                <select id="correct_option" name="correct_option" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                    <option value="a" {{ $question->correct_option === 'a' ? 'selected' : '' }}>A</option>
                                    <option value="b" {{ $question->correct_option === 'b' ? 'selected' : '' }}>B</option>
                                    <option value="c" {{ $question->correct_option === 'c' ? 'selected' : '' }}>C</option>
                                    <option value="d" {{ $question->correct_option === 'd' ? 'selected' : '' }}>D</option>
                                </select>
                            </div>

                            <div>
                                <label for="explanation_es" class="block text-sm font-medium text-gray-700 mb-2">Explicación (Español) *</label>
                                <textarea id="explanation_es" name="explanation_es" required rows="2"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ $question->explanation_es }}</textarea>
                            </div>

                            <div>
                                <label for="explanation_qu" class="block text-sm font-medium text-gray-700 mb-2">Explicación (Quechua)</label>
                                <textarea id="explanation_qu" name="explanation_qu" rows="2"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ $question->explanation_qu }}</textarea>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="points" class="block text-sm font-medium text-gray-700 mb-2">Puntos *</label>
                                    <input type="number" id="points" name="points" required min="1" value="{{ $question->points }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label for="difficulty" class="block text-sm font-medium text-gray-700 mb-2">Dificultad *</label>
                                    <select id="difficulty" name="difficulty" required
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                        <option value="easy" {{ $question->difficulty === 'easy' ? 'selected' : '' }}>Fácil</option>
                                        <option value="medium" {{ $question->difficulty === 'medium' ? 'selected' : '' }}>Medio</option>
                                        <option value="hard" {{ $question->difficulty === 'hard' ? 'selected' : '' }}>Difícil</option>
                                    </select>
                                </div>
                            </div>

                            <div class="flex gap-4 pt-4">
                                <button type="submit" 
                                        class="flex-1 bg-purple-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-purple-700 transition-colors flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Actualizar Pregunta
                                </button>
                                <a href="{{ route('yachayplay.teacher.dashboard') }}" 
                                   class="flex-1 bg-gray-200 text-gray-700 font-bold py-3 px-6 rounded-lg hover:bg-gray-300 transition-colors text-center">
                                    Cancelar
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
