@extends('layouts.app')
@section('title', 'Crear Juego - YachayPlay')

@section('content')
<section class="px-4 md:px-6 py-8 md:py-6">
    <div class="max-w-2xl mx-auto">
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
                <svg class="w-8 h-8 text-yachay-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Crear Nuevo Juego
            </h1>

            <form method="POST" action="{{ route('yachayplay.teacher.games.store') }}">
                @csrf

                <div class="space-y-6">
                    <div>
                        <label for="title" class="yachay-label">Titulo del Juego</label>
                        <input type="text" id="title" name="title" required
                               class="yachay-input" placeholder="Ej: Reto Matematico">
                    </div>

                    <div>
                        <label for="description" class="yachay-label">Descripcion</label>
                        <textarea id="description" name="description" required rows="3"
                                  class="yachay-input" placeholder="Describe el objetivo del juego"></textarea>
                    </div>

                    <div>
                        <label for="type" class="yachay-label">Tipo de Juego</label>
                        <select id="type" name="type" required class="yachay-input">
                            <option value="math">Matematicas</option>
                            <option value="literacy">Lectura/Escritura</option>
                            <option value="memory">Memoria</option>
                        </select>
                    </div>

                    <div>
                        <label for="location" class="yachay-label">Ubicacion en el Mapa</label>
                        <input type="text" id="location" name="location" required
                               class="yachay-input" placeholder="Ej: {x: 200, y: 150}">
                    </div>

                    <div>
                        <label for="difficulty" class="yachay-label">Dificultad</label>
                        <select id="difficulty" name="difficulty" required class="yachay-input">
                            <option value="easy">Facil</option>
                            <option value="medium">Medio</option>
                            <option value="hard">Dificil</option>
                        </select>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button type="submit" class="flex-1 yachay-btn-primary text-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Crear Juego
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
