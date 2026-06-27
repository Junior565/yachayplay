@extends('layouts.app-students')
@section('title', $game->title . ' - YachayPlay')

@push('head')
    <script src="{{ asset('js/yachayplay/game-engine.js') }}" defer></script>
@endpush

@section('content')
    <div class="container mx-auto px-4 py-8">
        {{-- Header --}}
        <header class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
            <a href="{{ route('yachayplay.students.map', $student) }}" class="text-yachay-orange hover:text-yachay-orange-dark font-medium">
                &larr; Volver al mapa
            </a>
            <div class="text-center">
                <h1 class="text-2xl font-extrabold yachay-heading">{{ $game->title }}</h1>
                <p class="text-yachay-green-dark font-medium">{{ $game->location }}</p>
            </div>
            <div class="yachay-score-pill" id="score-display">0 ⭐</div>
        </header>

        {{-- Game Container --}}
        <main class="max-w-4xl mx-auto">
            {{-- Progress Bar --}}
            <div class="yachay-card p-4 mb-6">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-yachay-brown font-medium">Progreso</span>
                    <span class="text-yachay-orange font-bold" id="progress-text">0/{{ $questions->count() }}</span>
                </div>
                <div class="yachay-progress-track">
                    <div class="yachay-progress-fill" id="progress-bar" style="width: 0%"></div>
                </div>
            </div>

            {{-- Question Card --}}
            <div class="yachay-card p-8 mb-6" id="question-card">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-yachay-text mb-4" id="question-es">
                        {{ $questions[0]->question_es }}
                    </h2>
                    @if($student->preferred_language === 'qu' || $questions[0]->question_qu)
                        <p class="text-lg text-yachay-green-dark italic" id="question-qu">
                            {{ $questions[0]->question_qu }}
                        </p>
                    @endif
                </div>

                {{-- Options --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4" id="options-container">
                </div>

                {{-- Feedback --}}
                <div id="feedback" class="hidden mt-6 p-4 rounded-2xl text-center">
                    <p class="text-xl font-bold" id="feedback-text"></p>
                    <p class="text-gray-600 mt-2" id="explanation"></p>
                </div>
            </div>

            {{-- Timer --}}
            <div class="yachay-card p-4 text-center">
                <p class="text-yachay-brown font-medium">Tiempo</p>
                <p class="text-3xl font-bold text-yachay-orange" id="timer">00:00</p>
            </div>
        </main>
    </div>

    {{-- Hidden data for JavaScript --}}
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
@endsection
