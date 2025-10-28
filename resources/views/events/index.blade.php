@extends('layouts.site')

@section('content')
    <!-- HERO / TITRE -->
    <div class="bg-deep-black text-cream-white py-24 md:py-32">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-center font-montserrat font-bold text-5xl md:text-7xl reveal">
                Nos Événements
            </h1>
            <p class="text-center mt-4 text-lg opacity-80 max-w-2xl mx-auto reveal-title" style="--delay: 0.08s;">
                Découvrez nos rendez-vous passés et à venir. Des affiches pleinement visibles, comme dans la vraie vie.
            </p>
        </div>
    </div>

    <!-- CONTENU -->
    <div class="py-20 md:py-32 bg-cream-white">
        <div class="container mx-auto px-6">

            <!-- À VENIR -->
            <h2 class="font-montserrat font-bold text-4xl md:text-5xl reveal">À Venir</h2>
            <div class="w-24 h-1 bg-persil-green mt-4 mb-12 underline-animate"></div>

            @if ($upcomingEvents->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-12">
                    @foreach ($upcomingEvents as $event)
                        <article tabindex="0"
                            class="event-card group relative bg-white rounded-2xl overflow-visible shadow-lg transform-gpu will-change-transform">
                            <!-- poster wrapper: vertical aspect ratio, image fully visible -->
                            <div class="poster-wrapper bg-gray-50 flex items-center justify-center p-4">
                                <!-- Use object-contain so the entire image is visible -->
                                <img src="{{ asset('storage/' . $event->main_image_path) }}" alt="{{ $event->title }}"
                                    class="poster-image max-w-full max-h-[70vh] md:max-h-[60vh] object-contain transition-transform duration-700 will-change-transform">
                            </div>

                            <div class="p-6">
                                <h3 class="font-montserrat text-2xl font-bold mb-1">{{ $event->title }}</h3>
                                @if ($event->schedules->first())
                                    <p class="text-gray-600 text-sm mb-3">
                                        {{ $event->schedules->first()->date->format('d/m/Y') }}
                                        — {{ $event->schedules->first()->location_name }}
                                    </p>
                                @endif

                                <p class="text-sm text-gray-700 mb-4 line-clamp-3">
                                    {{ Str::limit($event->description ?? '', 120) }}</p>

                                <div class="flex items-center justify-between">
                                    <a href="#" class="text-persil-green font-bold">Voir les détails →</a>
                                    <button
                                        class="btn-book bg-persil-green text-deep-black font-bold px-4 py-2 rounded-full shadow-sm">
                                        Réserver
                                    </button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">Aucun événement programmé pour le moment. Restez connectés !</p>
            @endif

            <!-- PASSÉS -->
            <h2 class="font-montserrat font-bold text-4xl md:text-5xl mt-24 reveal">Événements Passés</h2>
            <div class="w-24 h-1 bg-persil-green mt-4 mb-12 underline-animate"></div>

            @if ($pastEvents->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-12">
                    @foreach ($pastEvents as $event)
                        <article tabindex="0"
                            class="event-card group relative bg-white rounded-2xl overflow-visible shadow-lg transform-gpu will-change-transform">
                            <div class="poster-wrapper bg-gray-50 flex items-center justify-center p-4">
                                <img src="{{ asset('storage/' . $event->main_image_path) }}" alt="{{ $event->title }}"
                                    class="poster-image max-w-full max-h-[56vh] md:max-h-[44vh] object-contain transition-transform duration-700 will-change-transform">
                            </div>

                            <div class="p-6">
                                <h3 class="font-montserrat text-2xl font-bold mb-2">{{ $event->title }}</h3>
                                <a href="{{ route('events.show', $event) }}" class="text-persil-green font-bold">Voir la galerie →</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">Nos archives sont en cours de construction.</p>
            @endif

        </div>
    </div>

    <!-- HELP CSS (move to tailwind if you prefer) -->
    <style>
        /* ensure posters are centered and full-visible with some breathing room */
        .poster-wrapper {
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(2, 6, 23, 0.06);
        }

        .poster-image {
            display: block;
            margin: 0 auto;
        }

        /* subtle focus outline */
        .event-card:focus-within {
            outline: 3px solid rgba(60, 179, 113, 0.08);
        }

        /* underline draw fallback */
        .underline-animate {
            overflow: hidden;
        }

        .underline-animate::after {
            content: '';
            display: block;
            height: 100%;
            width: 96px;
            background: transparent;
        }

        /* class toggled by JS for flyer lift */
        .lifted {
            box-shadow: 0 30px 80px rgba(2, 6, 23, 0.28) !important;
            transform-origin: center center;
        }
    </style>

   
@endsection
