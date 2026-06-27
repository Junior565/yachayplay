@extends('layouts.app')
@section('title', 'Editar Pregunta - YachayPlay')

@section('content')
<section class="px-4 md:px-6 py-8 md:py-6">
    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('yachayplay.teacher.dashboard') }}"
               class="text-yachay-orange hover:text-yachay-orange-dark font-medium flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Volver al Dashboard
            </a>
        </div>

        <div class="yachay-card">
            <h1 class="text-3xl yachay-heading mb-6 flex items-center gap-3">
                <svg class="w-8 h-8 text-yachay-purple" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Editar Pregunta
            </h1>

            <form method="POST" action="{{ route('yachayplay.teacher.questions.update', $question) }}">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <div>
                        <label for="game_id" class="yachay-label">Juego</label>
                        <select id="game_id" name="game_id" required class="yachay-input">
                            @foreach($games as $game)
                                <option value="{{ $game->id }}" {{ $question->game_id === $game->id ? 'selected' : '' }}>{{ $game->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="question_es" class="yachay-label">Pregunta (Espanol) *</label>
                        <textarea id="question_es" name="question_es" required rows="2"
                                  class="yachay-input">{{ $question->question_es }}</textarea>
                    </div>

                    <div>
                        <label for="question_qu" class="yachay-label">Pregunta (Quechua)</label>
                        <textarea id="question_qu" name="question_qu" rows="2"
                                  class="yachay-input">{{ $question->question_qu }}</textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="option_a" class="yachay-label">Opcion A *</label>
                            <input type="text" id="option_a" name="option_a" required value="{{ $question->option_a }}" class="yachay-input">
                        </div>
                        <div>
                            <label for="option_b" class="yachay-label">Opcion B *</label>
                            <input type="text" id="option_b" name="option_b" required value="{{ $question->option_b }}" class="yachay-input">
                        </div>
                        <div>
                            <label for="option_c" class="yachay-label">Opcion C *</label>
                            <input type="text" id="option_c" name="option_c" required value="{{ $question->option_c }}" class="yachay-input">
                        </div>
                        <div>
                            <label for="option_d" class="yachay-label">Opcion D *</label>
                            <input type="text" id="option_d" name="option_d" required value="{{ $question->option_d }}" class="yachay-input">
                        </div>
                    </div>

                    <div>
                        <label for="correct_option" class="yachay-label">Opcion Correcta *</label>
                        <select id="correct_option" name="correct_option" required class="yachay-input">
                            <option value="a" {{ $question->correct_option === 'a' ? 'selected' : '' }}>A</option>
                            <option value="b" {{ $question->correct_option === 'b' ? 'selected' : '' }}>B</option>
                            <option value="c" {{ $question->correct_option === 'c' ? 'selected' : '' }}>C</option>
                            <option value="d" {{ $question->correct_option === 'd' ? 'selected' : '' }}>D</option>
                        </select>
                    </div>

                    <div>
                        <label for="explanation_es" class="yachay-label">Explicacion (Espanol) *</label>
                        <textarea id="explanation_es" name="explanation_es" required rows="2"
                                  class="yachay-input">{{ $question->explanation_es }}</textarea>
                    </div>

                    <div>
                        <label for="explanation_qu" class="yachay-label">Explicacion (Quechua)</label>
                        <textarea id="explanation_qu" name="explanation_qu" rows="2"
                                  class="yachay-input">{{ $question->explanation_qu }}</textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="points" class="yachay-label">Puntos *</label>
                            <input type="number" id="points" name="points" required min="1" value="{{ $question->points }}" class="yachay-input">
                        </div>
                        <div>
                            <label for="difficulty" class="yachay-label">Dificultad *</label>
                            <select id="difficulty" name="difficulty" required class="yachay-input">
                                <option value="easy" {{ $question->difficulty === 'easy' ? 'selected' : '' }}>Facil</option>
                                <option value="medium" {{ $question->difficulty === 'medium' ? 'selected' : '' }}>Medio</option>
                                <option value="hard" {{ $question->difficulty === 'hard' ? 'selected' : '' }}>Dificil</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button type="submit" class="flex-1 yachay-btn-purple text-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Actualizar Pregunta
                        </button>
                        <a href="{{ route('yachayplay.teacher.dashboard') }}" class="flex-1 yachay-btn-cancel text-center">
                            Cancelar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
