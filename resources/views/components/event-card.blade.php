@props(['event'])

{{-- On ajoute la classe "event-card" ici pour l'animation GSAP  --}}
<div class="bg-white p-6 rounded-2xl shadow-lg transition-shadow duration-300 hover:shadow-2xl event-card">
    <a href="{{ route('events.show', $event) }}" class="block">
        <img src="{{ asset('storage/' . $event->main_image_path) }}" alt="Affiche pour {{ $event->title }}" class="rounded-lg mb-4 w-full h-auto aspect-[4/3] object-cover">
        <h3 class="font-montserrat text-2xl font-bold text-deep-black">{{ $event->title }}</h3>
        
        
        @if($event->schedules->first())
        <p class="text-gray-600 mt-2">
            {{ $event->schedules->first()->date->format('d/m/Y') }} - {{ $event->schedules->first()->location_name }}
        </p>
        @endif
        
        <span class="inline-block mt-4 text-persil-green font-bold group-hover:underline">
            {{ $event->status === 'past' ? 'Voir la galerie →' : 'Voir les détails →' }}
        </span>
    </a>
</div>