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
                    <span class="text-6xl">🏆</span>
                </div>
                <h2 class="text-3xl font-bold text-yachay-text mb-2">Puntaje Final</h2>
                <p class="text-5xl font-extrabold text-yachay-orange mb-6">{{ $totalScore }} ⭐</p>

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
            @if($totalScore >= 30)
                <div class="yachay-card p-6 mb-6 text-center border-yachay-star bg-gradient-to-r from-yachay-cream to-yachay-yellow/30">
                    <div class="text-4xl mb-2 animate-pulse-star">🎖️</div>
                    <h3 class="text-2xl font-bold yachay-heading mb-2">Nuevo Logro!</h3>
                    <p class="text-yachay-orange-dark">Has desbloqueado una medalla por tu excelente desempeno</p>
                </div>
            @endif

            {{-- AI Recommendation --}}
            <div class="yachay-alert-success mb-6">
                <h3 class="text-xl font-bold text-yachay-green-dark mb-3">🤖 Recomendacion de IA</h3>
                <p class="text-gray-700">
                    @php
                        $accuracy = $totalCount > 0 ? ($correctCount / $totalCount) * 100 : 0;
                        if ($accuracy >= 80) {
                            echo "Excelente trabajo! Estas demostrando un gran aprendizaje en " . $game->type . ". Sigue practicando para mantener tu nivel.";
                        } elseif ($accuracy >= 60) {
                            echo "Buen progreso. En " . $game->type . " estas mejorando, pero puedes practicar un poco mas para alcanzar la excelencia.";
                        } else {
                            echo "No te rindas. En " . $game->type . " necesitas mas practica. Intenta repasar los conceptos basicos y vuelve a intentarlo.";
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
