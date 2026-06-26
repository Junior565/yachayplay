@extends('layouts.app')

@section('content')
<section class="bg-[#F6F8F8] px-4 md:px-6 py-8 md:py-6">
    <div class="w-full bg-white shadow-md rounded-lg p-6">
        <!-- Header -->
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Crear Nueva Pregunta
            </h1>

            <form method="POST" action="{{ route('yachayplay.teacher.questions.store') }}">
                @csrf

                <div class="space-y-6">
                    <div>
                        <label for="game_id" class="block text-sm font-medium text-gray-700 mb-2">Juego</label>
                        <select id="game_id" name="game_id" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            @foreach($games as $game)
                                <option value="{{ $game->id }}">{{ $game->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="question_es" class="block text-sm font-medium text-gray-700 mb-2">Pregunta (Español) *</label>
                        <textarea id="question_es" name="question_es" required rows="2"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                    placeholder="Escribe la pregunta en español"></textarea>
                    </div>

                    <div>
                        <label for="question_qu" class="block text-sm font-medium text-gray-700 mb-2">Pregunta (Quechua)</label>
                        <textarea id="question_qu" name="question_qu" rows="2"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                    placeholder="Escribe la pregunta en quechua (opcional)"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="option_a" class="block text-sm font-medium text-gray-700 mb-2">Opción A *</label>
                            <input type="text" id="option_a" name="option_a" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        </div>
                        <div>
                            <label for="option_b" class="block text-sm font-medium text-gray-700 mb-2">Opción B *</label>
                            <input type="text" id="option_b" name="option_b" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        </div>
                        <div>
                            <label for="option_c" class="block text-sm font-medium text-gray-700 mb-2">Opción C *</label>
                            <input type="text" id="option_c" name="option_c" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        </div>
                        <div>
                            <label for="option_d" class="block text-sm font-medium text-gray-700 mb-2">Opción D *</label>
                            <input type="text" id="option_d" name="option_d" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        </div>
                    </div>

                    <div>
                        <label for="correct_option" class="block text-sm font-medium text-gray-700 mb-2">Opción Correcta *</label>
                        <select id="correct_option" name="correct_option" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            <option value="a">A</option>
                            <option value="b">B</option>
                            <option value="c">C</option>
                            <option value="d">D</option>
                        </select>
                    </div>

                    <div>
                        <label for="explanation_es" class="block text-sm font-medium text-gray-700 mb-2">Explicación (Español) *</label>
                        <textarea id="explanation_es" name="explanation_es" required rows="2"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                    placeholder="Explica por qué es la respuesta correcta"></textarea>
                    </div>

                    <div>
                        <label for="explanation_qu" class="block text-sm font-medium text-gray-700 mb-2">Explicación (Quechua)</label>
                        <textarea id="explanation_qu" name="explanation_qu" rows="2"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                    placeholder="Explicación en quechua (opcional)"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="points" class="block text-sm font-medium text-gray-700 mb-2">Puntos *</label>
                            <input type="number" id="points" name="points" required min="1" value="10"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        </div>
                        <div>
                            <label for="difficulty" class="block text-sm font-medium text-gray-700 mb-2">Dificultad *</label>
                            <select id="difficulty" name="difficulty" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                <option value="easy">Fácil</option>
                                <option value="medium">Medio</option>
                                <option value="hard">Difícil</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button type="submit" 
                                class="flex-1 bg-purple-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-purple-700 transition-colors flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Crear Pregunta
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
</section>
@endsection
