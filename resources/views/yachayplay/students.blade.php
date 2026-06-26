<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seleccionar Estudiante - YachayPlay</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-amber-50 via-orange-50 to-emerald-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <header class="text-center mb-8">
            <h1 class="text-4xl font-bold text-amber-800 mb-2">Selecciona tu Perfil</h1>
            <p class="text-lg text-emerald-700">Elige tu personaje para comenzar la aventura</p>
            <a href="{{ route('yachayplay.home') }}" class="inline-block mt-4 text-amber-600 hover:text-amber-800">
                ← Volver al inicio
            </a>
        </header>

        <!-- Students Grid -->
        <main class="max-w-6xl mx-auto">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($students as $student)
                    <a href="{{ route('yachayplay.students.map', $student) }}" 
                       class="block bg-white rounded-3xl shadow-xl p-6 transform hover:scale-105 transition-all duration-300 border-4 border-transparent hover:border-amber-400">
                        <div class="text-center">
                            <!-- Avatar -->
                            <div class="w-28 h-28 mx-auto mb-4 bg-gradient-to-br from-{{ $student->preferred_language === 'qu' ? 'teal' : 'emerald' }}-400 to-{{ $student->preferred_language === 'qu' ? 'cyan' : 'teal' }}-500 rounded-full flex items-center justify-center shadow-lg">
                                <span class="text-5xl">
                                    {{ $student->avatar === 'mateo' ? '👦' : ($student->avatar === 'sofia' ? '👧' : ($student->avatar === 'lucas' ? '🧒' : ($student->avatar === 'valentina' ? '👩' : '🧑'))) }}
                                </span>
                            </div>
                            
                            <!-- Name -->
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">{{ $student->name }}</h2>
                            
                            <!-- Info badges -->
                            <div class="flex flex-wrap justify-center gap-2 mb-4">
                                <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm font-medium">
                                    {{ $student->grade }}
                                </span>
                                <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full text-sm font-medium">
                                    {{ $student->community }}
                                </span>
                            </div>
                            
                            <!-- Language badge -->
                            <div class="inline-flex items-center gap-2 bg-{{ $student->preferred_language === 'qu' ? 'teal' : 'orange' }}-100 text-{{ $student->preferred_language === 'qu' ? 'teal' : 'orange' }}-800 px-4 py-2 rounded-full text-sm font-medium">
                                <span>{{ $student->preferred_language === 'qu' ? '🇵🇪 Quechua' : '🇪🇸 Español' }}</span>
                            </div>
                            
                            <!-- Total score -->
                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <p class="text-gray-600 text-sm">Puntaje total</p>
                                <p class="text-2xl font-bold text-amber-600">{{ $student->total_score }} ⭐</p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Add new student button (for demo) -->
            <div class="text-center mt-8">
                <button class="bg-gray-200 text-gray-600 font-bold py-3 px-6 rounded-full text-lg hover:bg-gray-300 transition-colors cursor-not-allowed opacity-50">
                    + Agregar nuevo estudiante (Demo)
                </button>
            </div>
        </main>
    </div>
</body>
</html>
