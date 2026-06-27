<aside class="yachay-sidebar">
    {{-- Mobile Close Button --}}
    <button id="mobile-close-btn" class="lg:hidden absolute top-4 right-4 p-2 text-gray-500 hover:text-yachay-orange">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>

    {{-- Branding --}}
    <div class="p-6 border-b-2 border-yachay-yellow">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-yachay-orange to-yachay-star flex items-center justify-center shadow-md">
                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 15l5-2.73v3.72z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-yachay-brown">YachayPlay</h1>
                <p class="text-xs text-yachay-orange-dark font-medium">Panel Docente</p>
            </div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 px-4 py-6">
        <ul class="space-y-1">
            <li>
                <a href="{{ route('yachayplay.teacher.dashboard') }}"
                   class="yachay-sidebar-link {{ request()->routeIs('yachayplay.teacher.dashboard') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('yachayplay.students.index') }}"
                   class="yachay-sidebar-link {{ request()->routeIs('yachayplay.students.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    Estudiantes
                </a>
            </li>
            <li>
                <a href="#"
                   class="yachay-sidebar-link">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                    </svg>
                    Juegos
                </a>
            </li>
            <li>
                <a href="#"
                   class="yachay-sidebar-link">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Preguntas
                </a>
            </li>
        </ul>

        {{-- Actions --}}
        <div class="border-t-2 border-yachay-yellow mt-6 pt-6">
            <p class="text-xs text-yachay-orange-dark font-bold mb-3 px-4 uppercase tracking-wider">Acciones</p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('yachayplay.teacher.students.create') }}"
                       class="yachay-sidebar-link text-yachay-green-dark hover:bg-green-50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Agregar Estudiante
                    </a>
                </li>
                <li>
                    <a href="{{ route('yachayplay.teacher.games.create') }}"
                       class="yachay-sidebar-link text-yachay-orange-dark hover:bg-orange-50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Agregar Juego
                    </a>
                </li>
                <li>
                    <a href="{{ route('yachayplay.teacher.questions.create') }}"
                       class="yachay-sidebar-link text-yachay-purple hover:bg-purple-50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Agregar Pregunta
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    {{-- Exit --}}
    <div class="p-4 border-t-2 border-yachay-yellow">
        <a href="{{ route('yachayplay.home') }}"
           class="yachay-sidebar-link text-red-500 hover:bg-red-50">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>
            Salir
        </a>
    </div>
</aside>
