@extends('layouts.app-students')
@section('title', 'Resultado - YachayPlay')

@section('content')
    <div class="container mx-auto px-4 py-8">
        {{-- Header --}}
        <header class="text-center mb-8">
            <h1 class="text-4xl font-extrabold yachay-heading mb-2">Juego Completado!</h1>
            <p class="text-lg text-yachay-green-dark font-medium">{{ $game->title }} - {{ $game->location }}</p>
        </header>

        {{-- Results --}}
        <main class="max-w-2xl mx-auto">
            {{-- Score Card --}}
            <div class="yachay-card p-8 mb-6 text-center">
                <div class="w-32 h-32 mx-auto mb-4 bg-gradient-to-br from-yachay-orange to-yachay-star rounded-full flex items-center justify-center shadow-xl animate-bounce-gentle">
                    <svg class="w-16 h-16 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2zm7 14l5-5h-3V8h-4v4H7l5 5z"/>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold text-yachay-text mb-2">Puntaje Final</h2>
                <div class="flex items-center justify-center gap-2 mb-6">
                    <p class="text-5xl font-extrabold text-yachay-orange">{{ $totalScore }}</p>
                    <svg class="w-8 h-8 text-yachay-star" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-green-50 rounded-2xl p-4 border-2 border-green-200">
                        <p class="text-yachay-green-dark font-medium">Correctas</p>
                        <p class="text-3xl font-bold text-yachay-green">{{ $correctCount }}</p>
                    </div>
                    <div class="bg-red-50 rounded-2xl p-4 border-2 border-red-200">
                        <p class="text-red-700 font-medium">Incorrectas</p>
                        <p class="text-3xl font-bold text-red-500">{{ $totalCount - $correctCount }}</p>
                    </div>
                </div>
            </div>

            {{-- Achievement --}}
            @if($totalScore >= 15)
                <div class="yachay-card p-6 mb-6 text-center border-yachay-star bg-gradient-to-r from-yachay-cream to-yachay-yellow/30">
                    <div class="mb-2 animate-pulse-star">
                        <svg class="w-12 h-12 mx-auto text-yachay-orange" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold yachay-heading mb-2">Nuevo Logro!</h3>
                    <p class="text-yachay-orange-dark">Has desbloqueado una medalla por tu excelente desempeno</p>
                </div>
            @endif

            {{-- AI Recommendation --}}
            <div class="yachay-alert-success mb-6">
                <h3 class="text-xl font-bold text-yachay-green-dark mb-3 flex items-center gap-2">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2 2 2 0 0 1-2-2V4a2 2 0 0 1 2-2m0 6a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-2a2 2 0 0 1 2-2m0 6a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-2a2 2 0 0 1 2-2m-6-4a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-2a2 2 0 0 1 2-2m12 0a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-2a2 2 0 0 1 2-2m-6-8a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2 2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z"/>
                    </svg>
                    Recomendacion de IA
                </h3>
                <p class="text-gray-700">
                    @php
                        $accuracy = $totalCount > 0 ? ($correctCount / $totalCount) * 100 : 0;
                        if ($accuracy >= 80) {
                            echo "Excelente trabajo! Estas demostrando un gran aprendizaje en " . $game->type_translated . ". Sigue practicando para mantener tu nivel.";
                        } elseif ($accuracy >= 60) {
                            echo "Buen progreso. En " . $game->type_translated . " estas mejorando, pero puedes practicar un poco mas para alcanzar la excelencia.";
                        } else {
                            echo "No te rindas. En " . $game->type_translated . " necesitas mas practica. Intenta repasar los conceptos basicos y vuelve a intentarlo.";
                        }
                    @endphp
                </p>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('yachayplay.students.map', $student) }}"
                   class="yachay-btn-green text-lg py-4 px-8 text-center">
                    Volver al Mapa
                </a>
                <a href="{{ route('yachayplay.games.play', [$student, $game]) }}"
                   class="yachay-btn-primary text-lg py-4 px-8 text-center">
                    Jugar de Nuevo
                </a>
            </div>
        </main>
    </div>
@endsection
