<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Panel — MiNegocioPe</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        @include('components.sidebar')

        <!-- Main -->
        <div class="flex-1 flex flex-col">

            <!-- Header -->
            @include('components.panel-header')

            <!-- Content -->
            <main class="p-4 md:p-6">
                @if(session('success'))
                    <x-toast type="success" :message="session('success')" />
                @endif

                @if(session('error'))
                    <x-toast type="error" :message="session('error')" />
                @endif

                @if(session('warning'))
                    <x-toast type="warning" :message="session('warning')" />
                @endif

                @auth
                    @if(auth()->user()->store?->subscription)
                        <x-subscription-alert :status="auth()->user()->store->subscription->status" />
                    @endif
                @endauth

                @yield('content')
            </main>

        </div>

    </div>

    @stack('scripts')
</body>

</html>