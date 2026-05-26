<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MiNegocioPe</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">

    @include('components.navbar')

    <main class="min-h-screen p-4">
        @yield('content')
    </main>

    @include('components.footer')

</body>
</html>
