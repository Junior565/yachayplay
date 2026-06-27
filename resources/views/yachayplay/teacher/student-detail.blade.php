@extends('layouts.app')
@section('title', $student->name . ' - YachayPlay')

@section('content')
    <div class="px-4 md:px-6 py-8 md:py-6">
        {{-- Header --}}
        <header class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
            <a href="{{ route('yachayplay.teacher.dashboard') }}" class="text-yachay-orange hover:text-yachay-orange-dark font-medium">
                &larr; Volver al Dashboard
            </a>
            <div class="text-center">
                <h1 class="text-3xl yachay-heading">{{ $student->name }}</h1>
                <p class="text-yachay-orange-dark font-medium">{{ $student->grade }} &bull; {{ $student->community }}</p>
            </div>
            <div class="yachay-score-pill">
                <span>{{ $student->total_score }}</span>
                <span class="animate-pulse-star">⭐</span>
            </div>
        </header>

        {{-- Student Info --}}
        <div class="yachay-card mb-6">
            <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-4">
                <div class="text-center">
                    <div class="w-20 h-20 mx-auto bg-yachay-yellow rounded-full flex items-center justify-center mb-2">
                        <span class="text-4xl">👤</span>
                    </div>
                    <p class="font-bold text-yachay-text">{{ $student->name }}</p>
                </div>
                <div class="bg-yachay-cream rounded-xl p-4 text-center border border-yachay-yellow">
                    <p class="text-gray-600 text-sm">Grado</p>
                    <p class="text-xl font-bold text-yachay-blue">{{ $student->grade }}</p>
                </div>
                <div class="bg-yachay-cream rounded-xl p-4 text-center border border-yachay-yellow">
                    <p class="text-gray-600 text-sm">Comunidad</p>
                    <p class="text-xl font-bold text-yachay-green-dark">{{ $student->community }}</p>
                </div>
                <div class="bg-yachay-cream rounded-xl p-4 text-center border border-yachay-yellow">
                    <p class="text-gray-600 text-sm">Idioma</p>
                    <p class="text-xl font-bold text-yachay-orange">{{ $student->preferred_language === 'qu' ? 'Quechua' : 'Espanol' }}</p>
                </div>
            </div>
        </div>

        {{-- Analysis Stats --}}
        <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="yachay-stat-card text-center">
                <p class="text-gray-600 text-sm">Puntaje Total</p>
                <p class="text-2xl font-bold text-yachay-text">{{ $analysis['total_score'] }}</p>
            </div>
            <div class="yachay-stat-card text-center">
                <p class="text-gray-600 text-sm">Preguntas Totales</p>
                <p class="text-2xl font-bold text-yachay-text">{{ $analysis['total_questions'] }}</p>
            </div>
            <div class="yachay-stat-card text-center">
                <p class="text-gray-600 text-sm">Precision</p>
                <p class="text-2xl font-bold text-yachay-green">{{ $analysis['accuracy_percentage'] }}%</p>
            </div>
            <div class="yachay-stat-card text-center">
                <p class="text-gray-600 text-sm">Tiempo Promedio</p>
                <p class="text-2xl font-bold text-yachay-blue">{{ $analysis['average_time_seconds'] }}s</p>
            </div>
        </div>

        {{-- AI Feedback --}}
        <div class="yachay-alert-success mb-6">
            <h3 class="text-xl font-bold text-yachay-green-dark mb-3">🤖 Feedback de IA Pedagogica</h3>
            <p class="text-gray-700 text-lg">{{ $feedback }}</p>
        </div>

        {{-- Recommendations --}}
        <div class="yachay-card mb-6">
            <h3 class="text-xl font-bold yachay-heading mb-4">📋 Recomendaciones</h3>
            @foreach($recommendations['recommendations'] as $recommendation)
                <div class="flex items-start gap-3 mb-3">
                    <span class="text-2xl">💡</span>
                    <p class="text-gray-700">{{ $recommendation }}</p>
                </div>
            @endforeach
        </div>

        {{-- Achievements --}}
        @if($student->achievements->count() > 0)
            <div class="yachay-card mb-6">
                <h3 class="text-xl font-bold yachay-heading mb-4">🏆 Logros Desbloqueados</h3>
                <div class="grid md:grid-cols-2 gap-4">
                    @foreach($student->achievements as $achievement)
                        <div class="bg-yachay-cream rounded-xl p-4 border-2 border-yachay-yellow">
                            <div class="flex items-center gap-3">
                                <span class="text-3xl">🎖️</span>
                                <div>
                                    <p class="font-bold text-yachay-orange-dark">{{ $achievement->title }}</p>
                                    <p class="text-sm text-gray-600">{{ $achievement->description }}</p>
                                    <p class="text-xs text-gray-500">{{ $achievement->unlocked_at->format('d/m/Y H:i') }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Progress History --}}
        <div class="yachay-card">
            <h3 class="text-xl font-bold yachay-heading mb-4">📊 Historial de Progreso</h3>
            @if($student->progress->count() > 0)
                <div class="overflow-x-auto">
                    <table class="yachay-table">
                        <thead>
                            <tr>
                                <th>Juego</th>
                                <th>Resultado</th>
                                <th>Puntaje</th>
                                <th>Tiempo</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($student->progress->sortByDesc('created_at') as $progress)
                                <tr>
                                    <td class="text-yachay-text">{{ $progress->game->title }}</td>
                                    <td>
                                        @if($progress->is_correct)
                                            <span class="yachay-badge-green">✓ Correcto</span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-700">✗ Incorrecto</span>
                                        @endif
                                    </td>
                                    <td class="font-bold text-yachay-orange">{{ $progress->score }} pts</td>
                                    <td class="text-gray-600">{{ $progress->time_spent }}s</td>
                                    <td class="text-gray-600">{{ $progress->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No hay progreso registrado aun</p>
            @endif
        </div>
    </div>
@endsection
