<div>
    {{-- Catégories en pilules --}}
    <div class="flex flex-wrap items-center gap-2 justify-center mb-10">
        <button wire:click="setCategory(null)"
            class="px-4 py-2 rounded-full border {{ $selectedCategory ? 'border-white/20 text-cream-white hover:bg-white/10' : 'bg-persil-green text-deep-black border-persil-green' }} transition">Toutes</button>
        @foreach ($this->categories as $cat)
            <button wire:click="setCategory('{{ $cat }}')"
                class="px-4 py-2 rounded-full border {{ $selectedCategory === $cat ? 'bg-persil-green text-deep-black border-persil-green' : 'border-white/20 text-cream-white hover:bg-white/10' }} transition">{{ $cat }}</button>
        @endforeach
    </div>

    {{-- Grille dynamique avec carte en avant --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-12">
        @if ($highlight)
            <div class="recipe-card md:col-span-2 lg:col-span-2 bg-white rounded-2xl shadow overflow-hidden relative">
                <div class="aspect-[16/9] overflow-hidden">
                    <img src="{{ asset('storage/' . $highlight->image_path) }}" alt="{{ $highlight->title }}"
                        class="w-full h-full object-cover">
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 text-sm text-neutral-600">
                        @if ($highlight->duration_minutes)
                            <span
                                class="inline-flex items-center gap-1"><span>⏱️</span>{{ $highlight->duration_minutes }}
                                min</span>
                        @endif
                        @if ($highlight->difficulty)
                            <span
                                class="inline-flex items-center gap-1"><span>🔥</span>{{ $highlight->difficulty }}</span>
                        @endif
                        @if ($highlight->category)
                            <span
                                class="px-2 py-0.5 rounded-full bg-neutral-100 border text-neutral-700">{{ $highlight->category }}</span>
                        @endif
                    </div>
                    <h3 class="mt-3 text-2xl font-bold">{{ $highlight->title }}</h3>
                    @if ($highlight->description)
                        <p class="mt-2 text-neutral-700">{{ $highlight->description }}</p>
                    @endif
                    <div class="mt-4">
                        <a href="{{ route('recipes.show', $highlight) }}"
                            class="inline-block px-5 py-2.5 rounded-lg bg-persil-green text-deep-black font-semibold hover:bg-persil-green/90 transition">Voir
                            la recette</a>
                    </div>
                </div>
            </div>
        @endif

        @foreach ($recipes as $recipe)
            <div class="recipe-card group relative tilt-card bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-hidden">
                    <img src="{{ asset('storage/' . $recipe->image_path) }}" alt="{{ $recipe->title }}"
                        class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-5">
                    <h4 class="font-montserrat text-xl font-bold">{{ $recipe->title }}</h4>
                    <p class="mt-1 text-neutral-600 line-clamp-2">{{ $recipe->description }}</p>
                    <div
                        class="mt-3 flex items-center gap-3 text-sm text-neutral-600 opacity-0 group-hover:opacity-100 transition-opacity">
                        @if ($recipe->duration_minutes)
                            <span class="inline-flex items-center gap-1"><span>⏱️</span>{{ $recipe->duration_minutes }}
                                min</span>
                        @endif
                        @if ($recipe->difficulty)
                            <span
                                class="inline-flex items-center gap-1"><span>🔥</span>{{ $recipe->difficulty }}</span>
                        @endif
                    </div>
                    <a href="{{ route('recipes.show', $recipe) }}"
                        class="inline-block mt-3 text-persil-green font-bold hover:underline">Voir la recette →</a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-12 flex justify-center">
        {{ $pagination->links() }}
    </div>
</div>

