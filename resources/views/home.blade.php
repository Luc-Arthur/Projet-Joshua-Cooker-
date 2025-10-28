@extends('layouts.site')

@section('content')
    <!-- ============================ -->
    <!--       SECTION HÉROS          -->
    <!-- ============================ -->
    <header class="h-screen min-h-[700px] flex items-center justify-center bg-cover bg-center bg-fixed hero-bg relative">
        <!-- Overlay sombre pour la lisibilité -->
        <div class="absolute inset-0 bg-deep-black/60"></div>

        <div class="relative text-center text-cream-white p-6 z-10">
            <h1
                class="font-montserrat font-black text-5xl md:text-7xl lg:text-8xl uppercase tracking-wider text-shadow reveal">
                La Signature Persil
            </h1>
            <p class="mt-4 max-w-2xl mx-auto text-lg md:text-xl text-shadow reveal" style="transition-delay:120ms">
                Découvrez le plat qui a tout commencé. Un équilibre parfait de saveurs audacieuses et de textures
                inoubliables.
            </p>
            <div class="mt-8 flex flex-col sm:flex-row justify-center items-center gap-4 reveal"
                style="transition-delay:240ms">
                <a href="#"
                    class="w-full sm:w-auto bg-persil-green text-deep-black font-bold font-montserrat uppercase px-8 py-4 rounded-full hover:bg-cream-white hover:scale-105 transition-all transform duration-300">
                    Commander sur WhatsApp
                </a>
                <a href="#"
                    class="w-full sm:w-auto border-2 border-cream-white text-cream-white font-bold font-montserrat uppercase px-8 py-4 rounded-full hover:bg-cream-white hover:text-deep-black hover:scale-105 transition-all transform duration-300">
                    Voir la recette
                </a>
            </div>
        </div>
    </header>

    <!-- ============================ -->
    <!--   SECTION RECETTES VEDETTE   -->
    <!-- ============================ -->
    <section class="py-20 md:py-32 bg-cream-white">
        <div class="container mx-auto px-6">
            <div class="reveal-section text-center">
                <h2 class="font-montserrat font-bold text-4xl md:text-5xl">Recettes en Vedette</h2>
                <div class="w-24 h-1 bg-persil-green mx-auto mt-4 mb-12 reveal-line"></div>
            </div>

            @if ($recipes->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-12">
                    @foreach ($recipes as $recipe)
                        {{-- On utilise le composant de carte de recette --}}
                        <div class="tilt-card">
                            <x-recipe-card image="{{ $recipe->image_path }}" title="{{ $recipe->title }}"
                                description="{{ $recipe->description }}" link="{{ route('recipes.show', $recipe) }}" />
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-center text-gray-600">Aucune recette en vedette pour le moment.</p>
            @endif
        </div>
    </section>

    <!-- ============================ -->
    <!--     SECTION ÉVÉNEMENT A VENIR     -->
    <!-- ============================ -->
    <section class="py-20 md:py-32 bg-deep-black text-cream-white">
        <div class="container mx-auto px-6">
            @if ($event)
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div class="reveal-section">
                        <img src="{{ asset('storage/' . $event->main_image_path) }}" alt="Image pour {{ $event->title }}"
                            class="rounded-lg shadow-2xl">
                    </div>
                    <div class="reveal-section" style="transition-delay:120ms">
                        <p class="font-montserrat text-persil-green font-bold tracking-widest">PROCHAINEMENT</p>
                        <h2 class="font-montserrat font-bold text-4xl md:text-5xl mt-2">{{ $event->title }}</h2>
                        @if ($event->description)
                            <p class="mt-4 text-lg opacity-80">{{ $event->description }}</p>
                        @endif
                        <div class="mt-6 border-t border-gray-700 pt-4">
                            @foreach ($event->schedules as $schedule)
                                <div class="mb-2">
                                    <span class="font-bold">{{ $schedule->title }}:</span> le
                                    {{ $schedule->date->format('d/m/Y') }} à {{ $schedule->location_name }}
                                </div>
                            @endforeach
                        </div>
                        @if ($event->schedules->first())
                            <div id="event-countdown"
                                data-event-date="{{ $event->schedules->first()->date->toDateString() }}"
                                class="bg-cream-white/10 px-4 py-3 rounded-lg text-center w-[90px] h-[70px] flex flex-col justify-center">
                                <span class="block font-bold text-2xl" id="count-days">--</span>
                                <span class="text-xs opacity-70 tracking-wider">jours</span>
                            </div>
                        @endif

                        {{-- BOÎTE POUR LE BOUTON D'ACTION --}}
                        <a href="{{ route('events.show', $event) }}"
                            class="bg-persil-green text-deep-black font-bold font-montserrat uppercase px-8 py-4 rounded-full hover:bg-cream-white hover:scale-105 transition-all transform duration-300 h-[70px] flex items-center">
                            Plus d'infos
                        </a>

                    </div>
                </div>
            @else
                <div class="text-center reveal-section">
                    <h2 class="font-montserrat font-bold text-4xl">Aucun événement à venir</h2>
                    <p class="mt-4 text-lg opacity-80">Suivez-nous sur les réseaux pour ne pas manquer les prochaines dates
                        !</p>
                </div>
            @endif
        </div>
    </section>

@endsection

{{--  --}}
