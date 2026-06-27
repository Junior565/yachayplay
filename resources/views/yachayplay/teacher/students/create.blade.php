@extends('layouts.app')
@section('title', 'Crear Estudiante - YachayPlay')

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
                <svg class="w-8 h-8 text-yachay-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Crear Nuevo Estudiante
            </h1>

            <form method="POST" action="{{ route('yachayplay.teacher.students.store') }}">
                @csrf

                <div class="space-y-6">
                    <div>
                        <label for="name" class="yachay-label">Nombre Completo</label>
                        <input type="text" id="name" name="name" required
                               class="yachay-input" placeholder="Ej: Juan Perez">
                    </div>

                    <div>
                        <label for="grade" class="yachay-label">Grado</label>
                        <input type="text" id="grade" name="grade" required
                               class="yachay-input" placeholder="Ej: 5to Primaria">
                    </div>

                    <div>
                        <label for="community" class="yachay-label">Comunidad</label>
                        <input type="text" id="community" name="community" required
                               class="yachay-input" placeholder="Ej: Huanuco">
                    </div>

                    <div>
                        <label for="preferred_language" class="yachay-label">Idioma Preferido</label>
                        <select id="preferred_language" name="preferred_language" required class="yachay-input">
                            <option value="es">Espanol</option>
                            <option value="qu">Quechua</option>
                        </select>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button type="submit" class="flex-1 yachay-btn-green text-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Crear Estudiante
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
