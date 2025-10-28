<?php

namespace App\Http\Controllers;

use App\Models\Recipe;

class RecipePageController extends Controller
{
    public function index()
    {
        $recipes = Recipe::orderByDesc('created_at')->paginate(12);
        return view('recipes.index', compact('recipes'));
    }

    public function show(Recipe $recipe)
    {
        return view('recipes.show', compact('recipe'));
    }
}
