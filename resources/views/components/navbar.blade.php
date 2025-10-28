{{--
    File: resources/views/components/navbar.blade.php
    Description: Barre de navigation "Signature" avec comportement "auto-hiding".
--}}
<nav x-data="{
    open: false,
    scrolled: false,
    showNav: true,
    lastScrollY: 0
}" x-init="// Surveille la variable 'open' pour bloquer/débloquer le scroll du body
$watch('open', value => document.body.classList.toggle('overflow-y-hidden', value));

// Logique pour cacher/montrer la navbar au scroll
window.addEventListener('scroll', () => {
    const currentScrollY = window.scrollY;

    scrolled = (currentScrollY > 20); // Pour le style de fond

    if (currentScrollY <= 20) {
        // Si on est tout en haut, on montre toujours la nav
        showNav = true;
    } else if (currentScrollY > lastScrollY) {
        // Si on descend, on cache la nav
        showNav = false;
    } else {
        // Si on monte, on montre la nav
        showNav = true;
    }

    lastScrollY = currentScrollY;
});"
    :class="{
        '-translate-y-full': !showNav && !open, // Cache la nav si on scroll vers le bas ET que le menu n'est pas ouvert
        'scrolled': scrolled || open
    }"
    id="main-nav" class="fixed top-0 left-0 right-0 z-50 transition-transform duration-300" {{-- On utilise transition-transform --}}
    aria-label="Navigation principale">
    <div class="container mx-auto px-6">
        <div class="flex items-center justify-between py-4">

            {{-- Logo / Titre --}}
            <a href="/"
                class="font-montserrat text-2xl font-bold tracking-wider text-cream-white z-50 transition-colors duration-300 hover:text-persil-green">
                JOSHUA COOKER
            </a>

            {{-- Menu Desktop --}}
            <div class="hidden md:flex items-center space-x-6 text-cream-white">
                <a href="{{ route('joshua.index') }}"
                    class="relative px-2 py-1 transition-colors duration-200 {{ request()->routeIs('joshua.*') ? 'text-persil-green font-semibold' : 'hover:text-persil-green' }}">
                    Joshua
                </a>
                <a href="{{ route('recipes.index') }}"
                    class="relative px-2 py-1 transition-colors duration-200 {{ request()->routeIs('recipes.*') ? 'text-persil-green font-semibold' : 'hover:text-persil-green' }}">
                    Recettes
                </a>
                <a href="{{ route('events.index') }}"
                    class="relative px-2 py-1 transition-colors duration-200 {{ request()->routeIs('events.*') ? 'text-persil-green font-semibold' : 'hover:text-persil-green' }}">
                    Événements
                </a>
                <a href="{{ route('contact.index') }}"
                    class="relative px-2 py-1 transition-colors duration-200 {{ request()->routeIs('contact.*') ? 'text-persil-green font-semibold' : 'hover:text-persil-green' }}">
                    Contact
                </a>
                <a href="{{ route('login') }}"
                    class="relative px-2 py-1 transition-colors duration-200 {{ request()->routeIs('login') ? 'text-persil-green font-semibold' : 'hover:text-persil-green' }}">
                    Connexion
                </a>
            </div>

            {{-- Bouton Hamburger Animé --}}
            <button @click="open = !open"
                class="md:hidden flex flex-col justify-center items-center w-8 h-8 focus:outline-none relative z-50"
                aria-label="Ouvrir ou fermer le menu">
                <span :class="{ 'rotate-45 translate-y-[5px]': open }"
                    class="block w-6 h-0.5 bg-cream-white transition-transform duration-300 ease-in-out"></span>
                <span :class="{ 'opacity-0': open }"
                    class="block w-6 h-0.5 bg-cream-white my-1 transition-opacity duration-300 ease-in-out"></span>
                <span :class="{ '-rotate-45 -translate-y-[5px]': open }"
                    class="block w-6 h-0.5 bg-cream-white transition-transform duration-300 ease-in-out"></span>
            </button>
        </div>
    </div>

    {{-- Menu Mobile Overlay Immersif --}}
    <div x-cloak x-show="open" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-40 bg-black/80 backdrop-blur-xl flex items-center justify-center"
        @click.self="open = false" {{-- Ferme le menu si on clique sur le fond, mais pas sur les liens --}}>
        <nav class="flex flex-col items-center text-center space-y-8 text-2xl font-semibold">
            <a href="{{ route('joshua.index') }}" @click="open = false"
                class="text-cream-white hover:text-persil-green transition-transform transform hover:scale-110">Joshua</a>
            <a href="{{ route('recipes.index') }}" @click="open = false"
                class="text-cream-white hover:text-persil-green transition-transform transform hover:scale-110">Recettes</a>
            <a href="{{ route('events.index') }}" @click="open = false"
                class="text-cream-white hover:text-persil-green transition-transform transform hover:scale-110">Événements</a>
            <a href="{{ route('contact.index') }}" @click="open = false"
                class="text-cream-white hover:text-persil-green transition-transform transform hover:scale-110">Contact</a>
            <a href="{{ route('login') }}" @click="open = false"
                class="text-cream-white hover:text-persil-green transition-transform transform hover:scale-110">Connexion</a>
        </nav>
    </div>
</nav>

{{-- On ajoute un @push pour les styles spécifiques à la navbar, c'est plus propre --}}
@push('styles')
    <style>
        /* Style initial de la navbar (flottante) */
        #main-nav {
            background-color: transparent;
            backdrop-filter: none;
        }

        /* Style de la navbar quand on a scrollé OU que le menu mobile est ouvert */
        #main-nav.scrolled {
            background-color: rgba(31, 31, 31, 0.8);
            /* deep-black/80 */
            backdrop-filter: blur(8px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }
    </style>
@endpush

{{--
    NOTE POUR LE LAYOUT `site.blade.php` :
    Assure-toi d'avoir un `@stack('styles')` dans la section `<head>` pour que ces styles soient injectés.
--}}
