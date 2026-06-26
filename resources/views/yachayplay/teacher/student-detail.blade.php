@extends('layouts.app')
@section('title', 'Blog - Administracion')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <header class="flex justify-between items-center mb-8">
            <a href="{{ route('yachayplay.teacher.dashboard') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                ← Volver al Dashboard
            </a>
            <div class="text-center">
                <h1 class="text-3xl font-bold text-slate-800">{{ $student->name }}</h1>
                <p class="text-indigo-700">{{ $student->grade }} • {{ $student->community }}</p>
            </div>
            <div class="bg-white rounded-full px-4 py-2 shadow-lg">
                <span class="text-amber-600 font-bold">{{ $student->total_score }} ⭐</span>
            </div>
        </header>

        <!-- Student Info -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
            <div class="grid md:grid-cols-4 gap-4">
                <div class="text-center">
                    <div class="w-20 h-20 mx-auto bg-blue-100 rounded-full flex items-center justify-center mb-2">
                        <span class="text-4xl">👤</span>
                    </div>
                    <p class="font-bold text-gray-800">{{ $student->name }}</p>
                </div>
                <div class="bg-blue-50 rounded-xl p-4 text-center">
                    <p class="text-gray-600 text-sm">Grado</p>
                    <p class="text-xl font-bold text-blue-800">{{ $student->grade }}</p>
                </div>
                <div class="bg-green-50 rounded-xl p-4 text-center">
                    <p class="text-gray-600 text-sm">Comunidad</p>
                    <p class="text-xl font-bold text-green-800">{{ $student->community }}</p>
                </div>
                <div class="bg-amber-50 rounded-xl p-4 text-center">
                    <p class="text-gray-600 text-sm">Idioma</p>
                    <p class="text-xl font-bold text-amber-800">{{ $student->preferred_language === 'qu' ? 'Quechua' : 'Español' }}</p>
                </div>
            </div>
        </div>

        <!-- Analysis Stats -->
        <div class="grid md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-xl shadow p-4 text-center">
                <p class="text-gray-600 text-sm">Puntaje Total</p>
                <p class="text-2xl font-bold text-slate-800">{{ $analysis['total_score'] }}</p>
            </div>
            <div class="bg-white rounded-xl shadow p-4 text-center">
                <p class="text-gray-600 text-sm">Preguntas Totales</p>
                <p class="text-2xl font-bold text-slate-800">{{ $analysis['total_questions'] }}</p>
            </div>
            <div class="bg-white rounded-xl shadow p-4 text-center">
                <p class="text-gray-600 text-sm">Precisión</p>
                <p class="text-2xl font-bold text-green-600">{{ $analysis['accuracy_percentage'] }}%</p>
            </div>
            <div class="bg-white rounded-xl shadow p-4 text-center">
                <p class="text-gray-600 text-sm">Tiempo Promedio</p>
                <p class="text-2xl font-bold text-blue-600">{{ $analysis['average_time_seconds'] }}s</p>
            </div>
        </div>

        <!-- AI Feedback -->
        <div class="bg-gradient-to-r from-emerald-50 to-teal-50 rounded-2xl shadow-lg p-6 mb-6 border-2 border-emerald-200">
            <h3 class="text-xl font-bold text-emerald-800 mb-3">🤖 Feedback de IA Pedagógica</h3>
            <p class="text-gray-700 text-lg">{{ $feedback }}</p>
        </div>

        <!-- Recommendations -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
            <h3 class="text-xl font-bold text-slate-800 mb-4">📋 Recomendaciones</h3>
            @foreach($recommendations['recommendations'] as $recommendation)
                <div class="flex items-start gap-3 mb-3">
                    <span class="text-2xl">💡</span>
                    <p class="text-gray-700">{{ $recommendation }}</p>
                </div>
            @endforeach
        </div>

        <!-- Achievements -->
        @if($student->achievements->count() > 0)
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <h3 class="text-xl font-bold text-slate-800 mb-4">🏆 Logros Desbloqueados</h3>
                <div class="grid md:grid-cols-2 gap-4">
                    @foreach($student->achievements as $achievement)
                        <div class="bg-amber-50 rounded-xl p-4 border border-amber-200">
                            <div class="flex items-center gap-3">
                                <span class="text-3xl">🎖️</span>
                                <div>
                                    <p class="font-bold text-amber-800">{{ $achievement->title }}</p>
                                    <p class="text-sm text-gray-600">{{ $achievement->description }}</p>
                                    <p class="text-xs text-gray-500">{{ $achievement->unlocked_at->format('d/m/Y H:i') }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Progress History -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-xl font-bold text-slate-800 mb-4">📊 Historial de Progreso</h3>
            @if($student->progress->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="text-left py-3 px-4 text-gray-600 font-medium">Juego</th>
                                <th class="text-left py-3 px-4 text-gray-600 font-medium">Resultado</th>
                                <th class="text-left py-3 px-4 text-gray-600 font-medium">Puntaje</th>
                                <th class="text-left py-3 px-4 text-gray-600 font-medium">Tiempo</th>
                                <th class="text-left py-3 px-4 text-gray-600 font-medium">Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($student->progress->sortByDesc('created_at') as $progress)
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-3 px-4 text-gray-800">{{ $progress->game->title }}</td>
                                    <td class="py-3 px-4">
                                        @if($progress->is_correct)
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm">✓ Correcto</span>
                                        @else
                                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-sm">✗ Incorrecto</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 font-bold text-amber-600">{{ $progress->score }} pts</td>
                                    <td class="py-3 px-4 text-gray-600">{{ $progress->time_spent }}s</td>
                                    <td class="py-3 px-4 text-gray-600">{{ $progress->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No hay progreso registrado aún</p>
            @endif
        </div>
    </div>
@endsection
