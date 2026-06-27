@extends('layouts.app')
@section('title', 'Dashboard Docente - YachayPlay')

@section('content')
<section class="px-4 md:px-6 py-8 md:py-6">
    {{-- Header --}}
    <header class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl yachay-heading">Dashboard</h1>
            <p class="text-yachay-orange-dark font-medium">Monitorea el progreso de tus estudiantes</p>
        </div>
        <div class="yachay-score-pill">
            <svg class="w-5 h-5 text-yachay-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            <span>Docente</span>
        </div>
    </header>

    {{-- Stats Cards --}}
    <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-6 mb-8">
        <div class="yachay-stat-card border-l-4 border-yachay-blue">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Estudiantes</p>
                    <p class="text-3xl font-bold text-yachay-text">{{ $totalStudents }}</p>
                </div>
                <svg class="w-12 h-12 text-yachay-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
        </div>
        <div class="yachay-stat-card border-l-4 border-yachay-green">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Juegos Activos</p>
                    <p class="text-3xl font-bold text-yachay-text">{{ $totalGames }}</p>
                </div>
                <svg class="w-12 h-12 text-yachay-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
        <div class="yachay-stat-card border-l-4 border-yachay-orange">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Progreso Total</p>
                    <p class="text-3xl font-bold text-yachay-text">{{ $totalProgress }}</p>
                </div>
                <svg class="w-12 h-12 text-yachay-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
            </div>
        </div>
        <div class="yachay-stat-card border-l-4 border-yachay-purple">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Promedio Puntaje</p>
                    <p class="text-3xl font-bold text-yachay-text">{{ number_format($averageScore, 1) }}</p>
                </div>
                <svg class="w-12 h-12 text-yachay-purple" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                </svg>
            </div>
        </div>
    </div>

    {{-- Charts Section --}}
    <div class="grid md:grid-cols-2 gap-6 mb-8">
        <div class="yachay-card">
            <h3 class="text-xl font-bold yachay-heading mb-4">Puntaje por Estudiante</h3>
            <div class="h-64">
                <canvas id="scoreChart"></canvas>
            </div>
        </div>
        <div class="yachay-card">
            <h3 class="text-xl font-bold yachay-heading mb-4">Aciertos por Juego</h3>
            <div class="h-64">
                <canvas id="accuracyChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Low Performance Students --}}
    @if($lowPerformanceStudents->count() > 0)
        <div class="yachay-alert-warning mb-8">
            <h3 class="text-xl font-bold text-yachay-orange-dark mb-4 flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                Estudiantes con Bajo Rendimiento
            </h3>
            <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($lowPerformanceStudents as $student)
                    <a href="{{ route('yachayplay.teacher.student-detail', $student) }}"
                       class="bg-white rounded-xl p-4 shadow hover:shadow-md transition-shadow border border-yachay-yellow">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-yachay-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold text-yachay-text">{{ $student->name }}</p>
                                <p class="text-sm text-gray-600">{{ $student->community }}</p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Recent Progress --}}
    <div class="yachay-card mb-8">
        <h3 class="text-xl font-bold yachay-heading mb-4">Actividad Reciente</h3>
        <div class="overflow-x-auto">
            <table class="yachay-table">
                <thead>
                    <tr>
                        <th>Estudiante</th>
                        <th>Juego</th>
                        <th>Resultado</th>
                        <th>Puntaje</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentProgress as $progress)
                        <tr>
                            <td>
                                <a href="{{ route('yachayplay.teacher.student-detail', $progress->student) }}"
                                   class="text-yachay-orange hover:text-yachay-orange-dark font-medium">
                                    {{ $progress->student->name }}
                                </a>
                            </td>
                            <td class="text-gray-700">{{ $progress->game->title }}</td>
                            <td>
                                @if($progress->is_correct)
                                    <span class="yachay-badge-green flex items-center gap-1 w-fit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Correcto
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-700 w-fit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        Incorrecto
                                    </span>
                                @endif
                            </td>
                            <td class="font-bold text-yachay-orange">{{ $progress->score }} pts</td>
                            <td class="text-gray-600">{{ $progress->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- All Students --}}
    <div class="yachay-card">
        <h3 class="text-xl font-bold yachay-heading mb-4">Todos los Estudiantes</h3>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach(\App\Models\Student::all() as $student)
                <a href="{{ route('yachayplay.teacher.student-detail', $student) }}"
                   class="bg-yachay-cream rounded-xl p-4 hover:bg-yachay-yellow/40 transition-colors border-2 border-yachay-yellow">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-yachay-yellow rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-yachay-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="font-bold text-yachay-text">{{ $student->name }}</p>
                            <p class="text-sm text-gray-600">{{ $student->grade }} &bull; {{ $student->community }}</p>
                            <p class="text-sm text-yachay-orange font-bold flex items-center gap-1">
                                {{ $student->total_score }} ⭐
                            </p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<script>
    const chartData = {
        students: @json($studentsChartData),
        games: @json($gamesChartData)
    };
</script>
@endsection
