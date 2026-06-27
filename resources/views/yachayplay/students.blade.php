@extends('layouts.app-students')
@section('title', 'Seleccionar Estudiante - YachayPlay')

@section('content')
    <div class="container mx-auto px-4 py-8">
        {{-- Header --}}
        <header class="text-center mb-8">
            <h1 class="text-4xl font-extrabold yachay-heading mb-2">Selecciona tu Perfil</h1>
            <p class="text-lg text-yachay-green-dark font-medium">Elige tu personaje para comenzar la aventura</p>
            <a href="{{ route('yachayplay.home') }}" class="inline-block mt-4 text-yachay-orange hover:text-yachay-orange-dark font-medium">
                &larr; Volver al inicio
            </a>
        </header>

        {{-- Students Grid --}}
        <main class="max-w-6xl mx-auto">
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($students as $student)
                    <a href="{{ route('yachayplay.students.map', $student) }}"
                       class="block yachay-card yachay-card-hover border-transparent hover:border-yachay-orange">
                        <div class="text-center">
                            {{-- Avatar --}}
                            @if($student->preferred_language === 'qu')
                                <div class="w-28 h-28 mx-auto mb-4 bg-gradient-to-br from-teal-400 to-cyan-500 rounded-full flex items-center justify-center shadow-lg ring-4 ring-yachay-star">
                            @else
                                <div class="w-28 h-28 mx-auto mb-4 bg-gradient-to-br from-emerald-400 to-teal-500 rounded-full flex items-center justify-center shadow-lg ring-4 ring-yachay-orange">
                            @endif
                                <span class="text-5xl">
                                    {{ $student->avatar === 'mateo' ? '👦' : ($student->avatar === 'sofia' ? '👧' : ($student->avatar === 'lucas' ? '🧒' : ($student->avatar === 'valentina' ? '👩' : '🧑'))) }}
                                </span>
                            </div>

                            {{-- Name --}}
                            <h2 class="text-2xl font-bold text-yachay-text mb-2">{{ $student->name }}</h2>

                            {{-- Info badges --}}
                            <div class="flex flex-wrap justify-center gap-2 mb-4">
                                <span class="yachay-badge-orange">{{ $student->grade }}</span>
                                <span class="yachay-badge-green">{{ $student->community }}</span>
                            </div>

                            {{-- Language badge --}}
                            @if($student->preferred_language === 'qu')
                                <div class="inline-flex items-center gap-2 bg-teal-100 text-teal-800 px-4 py-2 rounded-full text-sm font-medium">
                                    <span>🇵🇪 Quechua</span>
                                </div>
                            @else
                                <div class="inline-flex items-center gap-2 bg-orange-100 text-orange-800 px-4 py-2 rounded-full text-sm font-medium">
                                    <span>🇪🇸 Espanol</span>
                                </div>
                            @endif

                            {{-- Total score --}}
                            <div class="mt-4 pt-4 border-t-2 border-yachay-yellow">
                                <p class="text-gray-600 text-sm">Puntaje total</p>
                                <p class="text-2xl font-bold text-yachay-orange flex items-center justify-center gap-1">
                                    {{ $student->total_score }}
                                    <span class="animate-pulse-star">⭐</span>
                                </p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- Add new student button (for demo) --}}
            <div class="text-center mt-8">
                <button class="yachay-btn-cancel opacity-50 cursor-not-allowed text-lg">
                    + Agregar nuevo estudiante (Demo)
                </button>
            </div>
        </main>
    </div>
@endsection
