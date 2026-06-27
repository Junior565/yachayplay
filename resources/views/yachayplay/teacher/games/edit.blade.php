@extends('layouts.app')
@section('title', 'Editar Juego - YachayPlay')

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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Editar Juego
            </h1>

            <form method="POST" action="{{ route('yachayplay.teacher.games.update', $game) }}">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <div>
                        <label for="title" class="yachay-label">Titulo del Juego</label>
                        <input type="text" id="title" name="title" required value="{{ $game->title }}"
                               class="yachay-input">
                    </div>

                    <div>
                        <label for="description" class="yachay-label">Descripcion</label>
                        <textarea id="description" name="description" required rows="3"
                                  class="yachay-input">{{ $game->description }}</textarea>
                    </div>

                    <div>
                        <label for="type" class="yachay-label">Tipo de Juego</label>
                        <select id="type" name="type" required class="yachay-input">
                            <option value="math" {{ $game->type === 'math' ? 'selected' : '' }}>Matematicas</option>
                            <option value="literacy" {{ $game->type === 'literacy' ? 'selected' : '' }}>Lectura/Escritura</option>
                            <option value="memory" {{ $game->type === 'memory' ? 'selected' : '' }}>Memoria</option>
                        </select>
                    </div>

                    <div>
                        <label for="location" class="yachay-label">Ubicacion en el Mapa</label>
                        <input type="text" id="location" name="location" required value="{{ $game->location }}"
                               class="yachay-input">
                    </div>

                    <div>
                        <label for="difficulty" class="yachay-label">Dificultad</label>
                        <select id="difficulty" name="difficulty" required class="yachay-input">
                            <option value="easy" {{ $game->difficulty === 'easy' ? 'selected' : '' }}>Facil</option>
                            <option value="medium" {{ $game->difficulty === 'medium' ? 'selected' : '' }}>Medio</option>
                            <option value="hard" {{ $game->difficulty === 'hard' ? 'selected' : '' }}>Dificil</option>
                        </select>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button type="submit" class="flex-1 yachay-btn-primary text-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Actualizar Juego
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
