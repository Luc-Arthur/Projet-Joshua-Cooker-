<?php

namespace App\Livewire;

use App\Models\Recipe;
use Livewire\Component;
use Livewire\WithPagination;

class RecipesExplorer extends Component
{
    use WithPagination;

    public ?string $selectedCategory = null;

    protected $queryString = [
        'selectedCategory' => ['as' => 'category', 'except' => null],
    ];

    public function setCategory(?string $category): void
    {
        $this->resetPage();
        $this->selectedCategory = $category;
    }

    public function getCategoriesProperty()
    {
        return Recipe::query()
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');
    }

    public function render()
    {
        $query = Recipe::query()->orderByDesc('created_at');
        if ($this->selectedCategory) {
            $query->where('category', $this->selectedCategory);
        }

        $recipes = $query->paginate(12);

        // Met en avant soit une recette en vedette, sinon la plus récente
        $highlight = Recipe::when($this->selectedCategory, function ($q) {
            $q->where('category', $this->selectedCategory);
        })
            ->where('is_featured', true)
            ->orderByDesc('created_at')
            ->first() ?? ($recipes->first());

        // Évite la duplication dans la grille si déjà en highlight
        $gridRecipes = $recipes->getCollection()->filter(fn($r) => !$highlight || $r->id !== $highlight->id);

        $this->dispatch('recipes-updated');

        return view('livewire.recipes-explorer', [
            'recipes' => $gridRecipes,
            'pagination' => $recipes,
            'highlight' => $highlight,
        ]);
    }
}
