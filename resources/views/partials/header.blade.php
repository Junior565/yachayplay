<aside class="w-64 bg-white flex flex-col shrink-0 h-screen overflow-y-auto shadow-lg">

    <div class="p-6 border-b border-gray-200">

        <h1 class="text-2xl font-bold text-indigo-600">YachayPlay</h1>

        <p class="text-sm text-gray-500">Panel Docente</p>

    </div>

    <nav class="flex-1 px-4 sm:px-6 py-6">

        <ul class="space-y-2">

            <li>

                <a href="{{ route('yachayplay.teacher.dashboard') }}" 

                   class="flex items-center gap-3 px-4 py-3 rounded-lg bg-indigo-50 text-indigo-700 font-medium">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>

                    </svg>

                    Dashboard

                </a>

            </li>

            <li>

                <a href="{{ route('yachayplay.students.index') }}" 

                class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-100 text-gray-700 transition-colors">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>

                    </svg>

                    Estudiantes

                </a>

            </li>

            <li>

                <a href="#" 

                class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-100 text-gray-700 transition-colors">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>

                    </svg>

                    Juegos

                </a>

            </li>

            <li>

                <a href="#" 

                class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-100 text-gray-700 transition-colors">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>

                    </svg>

                    Preguntas

                </a>

            </li>

        </ul>

        

        <div class="border-t border-gray-200 mt-6 pt-6">

            <p class="text-xs text-gray-500 mb-3 px-4">ACCIONES</p>

            <ul class="space-y-2">

                <li>

                    <a href="{{ route('yachayplay.teacher.students.create') }}" 

                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-green-50 text-green-700 transition-colors">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>

                        </svg>

                        Agregar Estudiante

                    </a>

                </li>

                <li>

                    <a href="{{ route('yachayplay.teacher.games.create') }}" 

                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-green-50 text-green-700 transition-colors">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>

                        </svg>

                        Agregar Juego

                    </a>

                </li>

                <li>

                    <a href="{{ route('yachayplay.teacher.questions.create') }}" 

                    class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-green-50 text-green-700 transition-colors">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>

                        </svg>

                        Agregar Pregunta

                    </a>

                </li>

            </ul>

        </div>

    </nav>



    <div class="p-4 border-t border-gray-200">

        <a href="{{ route('yachayplay.home') }}"

        class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-red-50 text-red-700 transition-colors">

            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>

            </svg>

            Salir

        </a>

    </div>

</aside>