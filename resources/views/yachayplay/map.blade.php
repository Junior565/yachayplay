<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapa de Aventura - YachayPlay</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="{{ asset('js/yachayplay/map-engine.js') }}" defer></script>
</head>
<body class="bg-gradient-to-br from-amber-50 via-orange-50 to-emerald-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <header class="flex justify-between items-center mb-8">
            <div>
                <a href="{{ route('yachayplay.students.index') }}" class="text-amber-600 hover:text-amber-800 font-medium">
                    ← Cambiar estudiante
                </a>
            </div>
            <div class="text-center">
                <h1 class="text-3xl font-bold text-amber-800">Mapa de Aventura</h1>
                <p class="text-emerald-700">Explora Huánuco y aprende</p>
            </div>
            <div class="text-right">
                <div class="bg-white rounded-full px-4 py-2 shadow-lg">
                    <span class="text-amber-600 font-bold">{{ $student->name }}</span>
                    <span class="text-gray-500">|</span>
                    <span class="text-amber-600">{{ $student->total_score }} ⭐</span>
                </div>
            </div>
        </header>

        <!-- Map Container -->
        <main class="max-w-5xl mx-auto">
            <!-- SVG Map -->
            <div class="bg-white rounded-3xl shadow-2xl p-8 relative overflow-hidden" id="map-container">
                <svg viewBox="0 0 800 500" class="w-full h-auto" id="game-map">
                    <!-- Background - Mountains -->
                    <defs>
                        <linearGradient id="mountain-gradient" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" style="stop-color:#10B981;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#059669;stop-opacity:1" />
                        </linearGradient>
                        <linearGradient id="river-gradient" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" style="stop-color:#3B82F6;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#1D4ED8;stop-opacity:1" />
                        </linearGradient>
                    </defs>
                    
                    <!-- Sky -->
                    <rect width="800" height="500" fill="#FEF3C7" />
                    
                    <!-- Mountains -->
                    <polygon points="0,300 150,150 300,300" fill="url(#mountain-gradient)" opacity="0.6"/>
                    <polygon points="200,350 400,100 600,350" fill="url(#mountain-gradient)" opacity="0.8"/>
                    <polygon points="500,400 700,200 800,400" fill="url(#mountain-gradient)" opacity="0.7"/>
                    
                    <!-- River Huallaga -->
                    <path d="M 0 400 Q 200 380 400 420 T 800 400" stroke="url(#river-gradient)" stroke-width="30" fill="none" opacity="0.8"/>
                    
                    <!-- Character (will be animated with JS) -->
                    <g id="character" transform="translate(100, 350)">
                        <circle cx="0" cy="-20" r="15" fill="#F59E0B"/>
                        <rect x="-10" y="-5" width="20" height="25" fill="#EF4444" rx="3"/>
                        <rect x="-12" y="20" width="8" height="15" fill="#1F2937" rx="2"/>
                        <rect x="4" y="20" width="8" height="15" fill="#1F2937" rx="2"/>
                    </g>
                    
                    <!-- Location markers -->
                    @foreach(\App\Models\Game::all() as $index => $game)
                        <g class="location-marker cursor-pointer" 
                           data-game-id="{{ $game->id }}" 
                           data-location="{{ $game->location }}"
                           transform="translate({{ 150 + $index * 150 }}, {{ 200 + ($index % 2) * 100 }})">
                            <!-- Location circle -->
                            <circle r="40" fill="#FBBF24" stroke="#F59E0B" stroke-width="4" class="hover:fill-amber-400 transition-colors"/>
                            <!-- Icon -->
                            <text x="0" y="5" text-anchor="middle" font-size="24">
                                {{ $game->icon === 'kotosh' ? '🏛️' : ($game->icon === 'huallaga' ? '🌊' : ($game->icon === 'mercado' ? '🏪' : '🛤️')) }}
                            </text>
                            <!-- Label -->
                            <text x="0" y="60" text-anchor="middle" font-size="14" font-weight="bold" fill="#374151">
                                {{ $game->location }}
                            </text>
                        </g>
                    @endforeach
                </svg>
                
                <!-- Navigation buttons -->
                <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex gap-4">
                    <button onclick="moveCharacter('left')" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 px-6 rounded-full shadow-lg transition-colors">
                        ← Izquierda
                    </button>
                    <button onclick="moveCharacter('right')" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 px-6 rounded-full shadow-lg transition-colors">
                        Derecha →
                    </button>
                </div>
            </div>

            <!-- Games List -->
            <div class="mt-8 grid md:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach(\App\Models\Game::all() as $game)
                    <a href="{{ route('yachayplay.games.play', [$student, $game]) }}" 
                       class="bg-white rounded-2xl shadow-lg p-6 transform hover:scale-105 transition-all duration-300 border-2 border-transparent hover:border-amber-400">
                        <div class="text-center">
                            <div class="text-4xl mb-2">
                                {{ $game->icon === 'kotosh' ? '🏛️' : ($game->icon === 'huallaga' ? '🌊' : ($game->icon === 'mercado' ? '🏪' : '🛤️')) }}
                            </div>
                            <h3 class="font-bold text-gray-800 mb-1">{{ $game->title }}</h3>
                            <p class="text-sm text-gray-600 mb-2">{{ $game->location }}</p>
                            <span class="inline-block bg-{{ $game->type === 'mathematics' ? 'blue' : ($game->type === 'literacy' ? 'green' : 'purple') }}-100 text-{{ $game->type === 'mathematics' ? 'blue' : ($game->type === 'literacy' ? 'green' : 'purple') }}-800 px-3 py-1 rounded-full text-xs font-medium">
                                {{ $game->type === 'mathematics' ? 'Matemática' : ($game->type === 'literacy' ? 'Lectoescritura' : 'Memoria') }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Achievements -->
            @if($student->achievements->count() > 0)
                <div class="mt-8 bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-amber-800 mb-4">🏆 Logros Desbloqueados</h3>
                    <div class="flex flex-wrap gap-3">
                        @foreach($student->achievements as $achievement)
                            <div class="bg-amber-100 rounded-full px-4 py-2 flex items-center gap-2">
                                <span class="text-2xl">🎖️</span>
                                <span class="font-medium text-amber-800">{{ $achievement->title }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </main>
    </div>


</body>
</html>
