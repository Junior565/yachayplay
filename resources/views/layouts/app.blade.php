<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Docente - YachayPlay</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>



<body class="bg-[#F6F8F8] min-h-screen">



    <div class="flex min-h-screen">

        @include('partials.header')

        <main class="flex-1">

            @yield('content')

        </main>

    </div>





</body>

</html>