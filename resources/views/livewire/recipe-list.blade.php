<div>
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <button wire:click="filterByCategory(null)"
                class="rounded-full px-5 py-2 text-sm font-medium transition {{ $activeCategory ? 'border border-white/20 text-cream-white hover:bg-white/10' : 'bg-persil-green text-deep-black' }}">
                Toutes
            </button>
            @foreach ($categories as $cat)
                <button wire:click="filterByCategory('{{ $cat }}')"
                    class="rounded-full px-5 py-2 text-sm font-medium transition {{ $activeCategory === $cat ? 'bg-persil-green text-deep-black' : 'border border-white/20 text-cream-white hover:bg-white/10' }}">
                    {{ $cat }}
                </button>
            @endforeach
        </div>
        <div>
            <label class="sr-only" for="sort">Trier</label>
            <select id="sort" wire:model.live="sort"
                class="rounded-lg bg-white/10 text-cream-white px-3 py-2 text-sm border border-white/20 focus:ring-2 focus:ring-persil-green/40">
                <option value="date">Plus récentes</option>
                <option value="popular">Populaires</option>
            </select>
        </div>
    </div>

    <div class="grid md:grid-cols-3 gap-6 mt-10">
        @foreach ($recipes as $recipe)
            <div class="recipe-card tilt-card group hover:scale-105 hover:shadow-lg transition">
                <x-recipe-card :image="$recipe->image_path" :title="$recipe->title" :description="$recipe->description" :link="route('recipes.show', $recipe)" />
            </div>
        @endforeach
    </div>
</div>
