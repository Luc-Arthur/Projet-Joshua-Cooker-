@extends('layouts.site')

@section('content')
    {{-- Section Hero avec l'affiche de l'événement --}}
    <div class="relative bg-deep-black text-cream-white pt-32 pb-16 md:pt-40 md:pb-24">
        {{-- Dégradé pour améliorer la lisibilité du texte --}}
        <div class="absolute inset-0">
            <img src="{{ asset('storage/' . $event->main_image_path) }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/20 to-black/60"></div>
        </div>
        <div class="container mx-auto px-6 relative z-10 text-center">
            <h1 class="font-montserrat font-black text-4xl md:text-6xl text-shadow reveal-title">{{ $event->title }}</h1>
            <p class="mt-4 text-lg opacity-90">{{ $event->status === 'past' ? 'Un événement inoubliable' : 'Prochainement' }}</p>
        </div>
    </div>

    <div class="py-20 md:py-32 bg-cream-white">
        <div class="container mx-auto px-6">

            {{-- Titre dynamique selon le statut --}}
            <h2 class="font-montserrat font-bold text-4xl md:text-5xl reveal">
                {{ $event->status === 'past' && $event->galleryImages->isNotEmpty() ? 'Retour en Images' : 'Programme' }}
            </h2>
            <div class="w-24 h-1 bg-persil-green mt-4 mb-12 reveal-line"></div>

            @if ($event->status === 'past' && $event->galleryImages->isNotEmpty())
                {{-- Galerie pour événements passés --}}
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6 gallery-grid">
                    @foreach ($event->galleryImages as $image)
                        <a href="{{ asset('storage/' . $image->image_path) }}" 
                           data-fancybox="gallery" 
                           data-caption="{{ $image->caption ?? $event->title }}" 
                           class="block relative overflow-hidden rounded-lg shadow-lg gallery-item transform transition-transform duration-500 hover:scale-105">
                            <img src="{{ asset('storage/' . $image->image_path) }}" 
                                 alt="{{ $image->caption ?? '' }}" 
                                 class="w-full h-full object-cover aspect-square">
                            <div class="absolute inset-0 bg-deep-black/25 opacity-0 hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                    <path fill-rule="evenodd" d="M8 5a1 1 0 011 1v1h1a1 1 0 110 2H9v1a1 1 0 11-2 0V9H6a1 1 0 110-2h1V6a1 1 0 011-1z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                {{-- Programme pour événements à venir --}}
                @foreach($event->schedules as $schedule)
                    <div class="mb-6 text-lg">
                        <span class="font-bold">{{ $schedule->title }}:</span> le {{ $schedule->date->format('d/m/Y') }} à {{ $schedule->location_name }}.
                    </div>
                @endforeach
            @endif

        </div>
    </div>
@endsection

@push('scripts')
    {{-- Fancybox --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>

    <script>
        // Initialisation Fancybox avec animations
        Fancybox.bind("[data-fancybox='gallery']", {
            animated: true,
            showClass: "fancybox-fadeIn",
            hideClass: "fancybox-fadeOut"
        });

        // Animation GSAP pour la galerie
        document.addEventListener("DOMContentLoaded", () => {
            if (typeof gsap !== 'undefined') {
                gsap.from(".gallery-item", {
                    opacity: 0,
                    scale: 0.9,
                    y: 40,
                    duration: 0.6,
                    stagger: 0.08,
                    ease: "power3.out",
                    scrollTrigger: {
                        trigger: ".gallery-grid",
                        start: "top 80%"
                    }
                });
            }
        });
    </script>
@endpush
