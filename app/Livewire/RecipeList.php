<?php

namespace App\Livewire;

use App\Models\Recipe;
use Livewire\Component;

class RecipeList extends Component
{
    public array $categories = ['Street Food', 'Plats Signature', 'Desserts'];
    public ?string $activeCategory = null;
    public string $sort = 'date'; // 'date' | 'popular'

    public function filterByCategory($category): void
    {
        $this->activeCategory = $category ?: null;
    }

    public function updatedSort(): void
    {
        // No-op, triggers re-render
    }

    public function render()
    {
        $query = Recipe::query();

        if ($this->activeCategory) {
            $query->where('category', $this->activeCategory);
        }

        if ($this->sort === 'popular') {
            $query->orderByDesc('is_featured')->orderByDesc('created_at');
        } else {
            $query->orderByDesc('created_at');
        }

        $recipes = $query->get();

        $this->dispatch('recipes-updated');

        return view('livewire.recipe-list', [
            'recipes' => $recipes,
        ]);
    }
}
