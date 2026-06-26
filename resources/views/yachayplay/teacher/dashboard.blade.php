@extends('layouts.app')
@section('title', 'Blog - Administracion')

@section('content')
<section class="bg-[#F6F8F8] px-4 md:px-6 py-8 md:py-6">
    <div class="w-full bg-white shadow-md rounded-lg p-6">
        <!-- Header -->
        <header class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-slate-800">Dashboard</h1>
                <p class="text-indigo-700">Monitorea el progreso de tus estudiantes</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="bg-white rounded-full px-4 py-2 shadow-lg flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span class="text-slate-600 font-medium">Docente</span>
                </div>
            </div>
        </header>

        <!-- Stats Cards -->
        <div class="grid md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Total Estudiantes</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $totalStudents }}</p>
                    </div>
                    <svg class="w-12 h-12 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Juegos Activos</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $totalGames }}</p>
                    </div>
                    <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-amber-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Progreso Total</p>
                        <p class="text-3xl font-bold text-slate-800">{{ $totalProgress }}</p>
                    </div>
                    <svg class="w-12 h-12 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Promedio Puntaje</p>
                        <p class="text-3xl font-bold text-slate-800">{{ number_format($averageScore, 1) }}</p>
                    </div>
                    <svg class="w-12 h-12 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-slate-800 mb-4">Puntaje por Estudiante</h3>
                <div class="h-64">
                    <canvas id="scoreChart"></canvas>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-slate-800 mb-4">Aciertos por Juego</h3>
                <div class="h-64">
                    <canvas id="accuracyChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Low Performance Students -->
        @if($lowPerformanceStudents->count() > 0)
            <div class="bg-red-50 rounded-2xl shadow-lg p-6 mb-8 border-2 border-red-200">
                <h3 class="text-xl font-bold text-red-800 mb-4 flex items-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    Estudiantes con Bajo Rendimiento
                </h3>
                <div class="grid md:grid-cols-3 gap-4">
                    @foreach($lowPerformanceStudents as $student)
                        <a href="{{ route('yachayplay.teacher.student-detail', $student) }}" 
                        class="bg-white rounded-xl p-4 shadow hover:shadow-md transition-shadow">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-800">{{ $student->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $student->community }}</p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Recent Progress -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
            <h3 class="text-xl font-bold text-slate-800 mb-4">Actividad Reciente</h3>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="text-left py-3 px-4 text-gray-600 font-medium">Estudiante</th>
                            <th class="text-left py-3 px-4 text-gray-600 font-medium">Juego</th>
                            <th class="text-left py-3 px-4 text-gray-600 font-medium">Resultado</th>
                            <th class="text-left py-3 px-4 text-gray-600 font-medium">Puntaje</th>
                            <th class="text-left py-3 px-4 text-gray-600 font-medium">Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentProgress as $progress)
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="py-3 px-4">
                                    <a href="{{ route('yachayplay.teacher.student-detail', $progress->student) }}" 
                                    class="text-blue-600 hover:text-blue-800 font-medium">
                                        {{ $progress->student->name }}
                                    </a>
                                </td>
                                <td class="py-3 px-4 text-gray-700">{{ $progress->game->title }}</td>
                                <td class="py-3 px-4">
                                    @if($progress->is_correct)
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm flex items-center gap-1 w-fit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Correcto
                                        </span>
                                    @else
                                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-sm flex items-center gap-1 w-fit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            Incorrecto
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 font-bold text-amber-600">{{ $progress->score }} pts</td>
                                <td class="py-3 px-4 text-gray-600">{{ $progress->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- All Students -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-xl font-bold text-slate-800 mb-4">Todos los Estudiantes</h3>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach(\App\Models\Student::all() as $student)
                    <a href="{{ route('yachayplay.teacher.student-detail', $student) }}" 
                    class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-4 hover:from-blue-100 hover:to-indigo-100 transition-colors border border-blue-200">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold text-gray-800">{{ $student->name }}</p>
                                <p class="text-sm text-gray-600">{{ $student->grade }} • {{ $student->community }}</p>
                                <p class="text-sm text-amber-600 font-medium flex items-center gap-1">
                                    {{ $student->total_score }}
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                    </svg>
                                </p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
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
