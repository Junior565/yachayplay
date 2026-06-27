@extends('layouts.app')
@section('title', 'Editar Estudiante - YachayPlay')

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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Editar Estudiante
            </h1>

            <form method="POST" action="{{ route('yachayplay.teacher.students.update', $student) }}">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <div>
                        <label for="name" class="yachay-label">Nombre Completo</label>
                        <input type="text" id="name" name="name" required value="{{ $student->name }}"
                               class="yachay-input">
                    </div>

                    <div>
                        <label for="grade" class="yachay-label">Grado</label>
                        <input type="text" id="grade" name="grade" required value="{{ $student->grade }}"
                               class="yachay-input">
                    </div>

                    <div>
                        <label for="community" class="yachay-label">Comunidad</label>
                        <input type="text" id="community" name="community" required value="{{ $student->community }}"
                               class="yachay-input">
                    </div>

                    <div>
                        <label for="preferred_language" class="yachay-label">Idioma Preferido</label>
                        <select id="preferred_language" name="preferred_language" required class="yachay-input">
                            <option value="es" {{ $student->preferred_language === 'es' ? 'selected' : '' }}>Espanol</option>
                            <option value="qu" {{ $student->preferred_language === 'qu' ? 'selected' : '' }}>Quechua</option>
                        </select>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button type="submit" class="flex-1 yachay-btn-green text-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Actualizar Estudiante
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
