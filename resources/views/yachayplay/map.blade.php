@extends('layouts.app-students')
@section('title', 'Mapa de Aventura - YachayPlay')

@push('head')
    <script src="{{ asset('js/yachayplay/map-engine.js') }}" defer></script>
@endpush

@section('content')
    <div class="container mx-auto px-4 py-8">
        {{-- Header HUD --}}
        <header class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <a href="{{ route('yachayplay.students.index') }}" class="text-yachay-orange hover:text-yachay-orange-dark font-medium">
                    &larr; Cambiar estudiante
                </a>
            </div>
            <div class="text-center">
                <h1 class="text-3xl font-extrabold yachay-heading">Mapa de Aventura</h1>
                <p class="text-yachay-green-dark font-medium">Explora Huanuco y aprende</p>
            </div>
            <div class="text-right">
                <div class="yachay-score-pill">
                    <span>{{ $student->name }}</span>
                    <span class="text-yachay-orange">|</span>
                    <span>{{ $student->total_score }}</span>
                    <span class="animate-pulse-star">⭐</span>
                </div>
            </div>
        </header>

        {{-- Map Container --}}
        <main class="max-w-5xl mx-auto">
            <div class="yachay-card p-8 relative overflow-hidden" id="map-container">
                <svg viewBox="0 0 800 500" class="w-full h-auto" id="game-map">
                    {{-- Background gradients --}}
                    <defs>
                        <linearGradient id="mountain-gradient" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" style="stop-color:#00B894;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#16A34A;stop-opacity:1" />
                        </linearGradient>
                        <linearGradient id="river-gradient" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" style="stop-color:#3B82F6;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#7DD3FC;stop-opacity:1" />
                        </linearGradient>
                    </defs>

                    {{-- Sky --}}
                    <rect width="800" height="500" fill="#FFF7E6" />

                    {{-- Sun --}}
                    <circle cx="700" cy="70" r="40" fill="#FACC15" opacity="0.9"/>
                    <circle cx="700" cy="70" r="50" fill="#FACC15" opacity="0.2"/>

                    {{-- Clouds --}}
                    <g opacity="0.5">
                        <ellipse cx="150" cy="60" rx="50" ry="20" fill="white"/>
                        <ellipse cx="180" cy="50" rx="40" ry="18" fill="white"/>
                        <ellipse cx="500" cy="45" rx="45" ry="16" fill="white"/>
                        <ellipse cx="530" cy="38" rx="35" ry="14" fill="white"/>
                    </g>

                    {{-- Mountains --}}
                    <polygon points="0,300 150,150 300,300" fill="url(#mountain-gradient)" opacity="0.6"/>
                    <polygon points="200,350 400,100 600,350" fill="url(#mountain-gradient)" opacity="0.8"/>
                    <polygon points="500,400 700,200 800,400" fill="url(#mountain-gradient)" opacity="0.7"/>

                    {{-- River Huallaga --}}
                    <path d="M 0 400 Q 200 380 400 420 T 800 400" stroke="url(#river-gradient)" stroke-width="30" fill="none" opacity="0.8"/>

                    {{-- Character --}}
                    <g id="character" transform="translate(100, 350)">
                        <circle cx="0" cy="-20" r="15" fill="#FACC15"/>
                        <rect x="-10" y="-5" width="20" height="25" fill="#FF8A00" rx="3"/>
                        <rect x="-12" y="20" width="8" height="15" fill="#1E293B" rx="2"/>
                        <rect x="4" y="20" width="8" height="15" fill="#1E293B" rx="2"/>
                    </g>

                    {{-- Location markers --}}
                    @foreach(\App\Models\Game::all() as $index => $game)
                        <g class="location-marker cursor-pointer"
                           data-game-id="{{ $game->id }}"
                           data-location="{{ $game->location }}"
                           transform="translate({{ 150 + $index * 150 }}, {{ 200 + ($index % 2) * 100 }})">
                            <circle r="42" fill="#FFF7E6" stroke="#FF8A00" stroke-width="4"/>
                            <circle r="36" fill="#FFE9A8" stroke="#FACC15" stroke-width="2" class="hover:fill-yachay-yellow transition-colors"/>
                            <text x="0" y="5" text-anchor="middle" font-size="24">
                                {{ $game->icon === 'kotosh' ? '🏛️' : ($game->icon === 'huallaga' ? '🌊' : ($game->icon === 'mercado' ? '🏪' : '🛤️')) }}
                            </text>
                            <text x="0" y="60" text-anchor="middle" font-size="14" font-weight="bold" fill="#8B3A00">
                                {{ $game->location }}
                            </text>
                        </g>
                    @endforeach
                </svg>

                {{-- Navigation buttons --}}
                <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex gap-4">
                    <button onclick="moveCharacter('left')" class="yachay-btn-primary py-3 px-6">
                        &larr; Izquierda
                    </button>
                    <button onclick="moveCharacter('right')" class="yachay-btn-primary py-3 px-6">
                        Derecha &rarr;
                    </button>
                </div>
            </div>

            {{-- Games List --}}
            <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach(\App\Models\Game::all() as $game)
                    <a href="{{ route('yachayplay.games.play', [$student, $game]) }}"
                       class="yachay-card yachay-card-hover p-6 border-transparent hover:border-yachay-orange">
                        <div class="text-center">
                            <div class="text-4xl mb-2">
                                {{ $game->icon === 'kotosh' ? '🏛️' : ($game->icon === 'huallaga' ? '🌊' : ($game->icon === 'mercado' ? '🏪' : '🛤️')) }}
                            </div>
                            <h3 class="font-bold text-yachay-text mb-1">{{ $game->title }}</h3>
                            <p class="text-sm text-gray-600 mb-2">{{ $game->location }}</p>
                            @if($game->type === 'mathematics')
                                <span class="yachay-badge-blue">Matematica</span>
                            @elseif($game->type === 'literacy')
                                <span class="yachay-badge-green">Lectoescritura</span>
                            @else
                                <span class="yachay-badge-purple">Memoria</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- Achievements --}}
            @if($student->achievements->count() > 0)
                <div class="yachay-card mt-8">
                    <h3 class="text-xl font-bold yachay-heading mb-4">🏆 Logros Desbloqueados</h3>
                    <div class="flex flex-wrap gap-3">
                        @foreach($student->achievements as $achievement)
                            <div class="yachay-badge-orange px-4 py-2 text-base flex items-center gap-2">
                                <span class="text-2xl">🎖️</span>
                                <span class="font-medium">{{ $achievement->title }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </main>
    </div>
@endsection
