<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Security-Policy" content="img-src 'self' https:;">
    <title>Joshua Cooker - Chef Créateur</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <!-- Fonts Google : Montserrat pour les titres, Roboto pour le texte -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;900&family=Roboto:wght@400;500&display=swap"
        rel="stylesheet">

    @stack('styles')

    <style>
        /* CSS additionnel pour des effets spécifiques */
        .hero-bg {
            /* Remplacez par une photo pro du Poulet Persil */
            background-image: url('https://images.unsplash.com/photo-1598515213692-5f282436d49d?q=80&w=2940&auto=format&fit=crop');
        }

        .text-shadow {
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.6);
        }
    </style>

</head>

<body class="bg-cream-white text-deep-black font-roboto">

    <!-- =========== Navbar (sera un composant Blade <x-navbar />) =========== -->
    <x-navbar />
    <!-- ====================================================================== -->


    <main>
        @yield('content')
    </main>



    <x-footer />

    <!-- Audio global du site (remplacez le src par votre piste musicale) -->
    <audio id="site-audio" src="{{ asset('sounds/click-soft.mp3') }}" loop preload="auto"></audio>
    <button id="enable-audio-btn" type="button"
        class="fixed bottom-5 right-5 z-50 px-4 py-2 rounded-xl bg-persil-green text-deep-black font-semibold shadow-md hover:bg-persil-green/90 focus:ring focus:ring-persil-green/30 transition hidden">
        Activer la musique
    </button>
    <div id="audio-controls"
        class="fixed bottom-5 right-5 z-50 items-center gap-2 bg-white/80 backdrop-blur-md border border-white/60 rounded-xl shadow-md px-2 py-1 hidden">
        <button id="audio-toggle-play" type="button"
            class="px-3 py-1.5 rounded-lg bg-deep-black text-cream-white font-medium hover:bg-black/80 transition">
            Pause
        </button>
        <button id="audio-toggle-mute" type="button"
            class="px-3 py-1.5 rounded-lg bg-deep-black text-cream-white font-medium hover:bg-black/80 transition">
            Muet
        </button>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

    <!-- NOTRE NOUVEAU SCRIPT D'ANIMATION UNIFIÉ -->
    <script src="{{ asset('js/app-animations.js') }}" defer></script>
    @livewireScripts



</body>

</html>
