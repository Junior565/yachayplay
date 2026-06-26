@extends('layouts.app')
@section('title', 'Crear Estudiante - YachayPlay')

@section('content')
<section class="bg-[#F6F8F8] max-w-4xl mx-auto px-4 md:px-6 py-8 md:py-6 overflow-auto">
    <div class="w-full bg-white shadow-md rounded-lg p-6">
        <h1 class="text-3xl font-bold text-slate-800 mb-6 flex items-center gap-3">
            <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            Crear Nuevo Estudiante
        </h1>

        <form method="POST" action="{{ route('yachayplay.teacher.students.store') }}">
            @csrf

            <div class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nombre Completo</label>
                    <input type="text" id="name" name="name" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            placeholder="Ej: Juan Pérez">
                </div>

                <div>
                    <label for="grade" class="block text-sm font-medium text-gray-700 mb-2">Grado</label>
                    <input type="text" id="grade" name="grade" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            placeholder="Ej: 5° Primaria">
                </div>

                <div>
                    <label for="community" class="block text-sm font-medium text-gray-700 mb-2">Comunidad</label>
                    <input type="text" id="community" name="community" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            placeholder="Ej: Huánuco">
                </div>

                <div>
                    <label for="preferred_language" class="block text-sm font-medium text-gray-700 mb-2">Idioma Preferido</label>
                    <select id="preferred_language" name="preferred_language" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="es">Español</option>
                        <option value="qu">Quechua</option>
                    </select>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="submit"
                            class="flex-1 bg-green-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-green-700 transition-colors flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Crear Estudiante
                    </button>
                    <a href="{{ route('yachayplay.teacher.dashboard') }}" 
                        class="flex-1 bg-gray-200 text-gray-700 font-bold py-3 px-6 rounded-lg hover:bg-gray-300 transition-colors text-center">
                        Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
