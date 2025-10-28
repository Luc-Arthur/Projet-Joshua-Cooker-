@props(['image', 'title', 'description', 'link'])

<div
    class="bg-white rounded-lg shadow-lg overflow-hidden group transform hover:-translate-y-2 transition-all duration-300">
    <div class="overflow-hidden">
        {{-- On utilise asset() pour créer le bon lien public vers notre image stockée --}}
        <img src="{{ asset('storage/' . $image) }}" alt="Image pour {{ $title }}"
            class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500">
    </div>
    <div class="p-6">
        <h3 class="font-montserrat text-2xl font-bold">{{ $title }}</h3>
        <p class="mt-2 text-gray-600">{{ $description }}</p>
        <a href="{{ $link }}" class="inline-block mt-4 text-persil-green font-bold group-hover:underline">
            Voir la recette →
        </a>
    </div>
</div>
