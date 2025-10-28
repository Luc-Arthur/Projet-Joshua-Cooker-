<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Admin</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;900&family=Roboto:wght@400;500&display=swap"
        rel="stylesheet">

    <!-- Scripts (Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Livewire Styles -->
    @livewireStyles
</head>

<body class="font-roboto antialiased bg-deep-black text-gray-300">
    <div class="flex min-h-screen bg-gradient-to-b from-deep-black via-black to-gray-900">

        {{-- On inclut notre nouvelle navigation admin personnalisée (Sidebar) --}}
        @include('layouts.partials.admin-navigation')

        {{-- Contenu principal --}}
        <div class="flex-1 flex flex-col">

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-black/20 shadow-lg">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main class="flex-1">
                {{ $slot }}
            </main>
        </div>
    </div>

    <!-- Livewire Scripts -->
    @livewireScripts
</body>

</html>
