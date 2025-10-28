<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    
    public function index()
    {
        // On récupère TOUTES les recettes, triées par la plus récente
        $recipes = Recipe::latest()->get();

        // On retourne la vue et on lui passe les recettes
        return view('admin.recipes.index', [
            'recipes' => $recipes
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.recipes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validation des données
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            // On valide que c'est bien une image, avec les bons formats et une taille max
            'image_path' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_featured' => 'nullable',
        ]);

        // 2. On gère l'upload de l'image
        if ($request->hasFile('image_path')) {
            // On stocke l'image dans 'storage/app/public/recipes'
            // et on récupère le chemin généré.
            $path = $request->file('image_path')->store('recipes', 'public');

            // On met à jour le tableau des données validées avec le chemin de l'image.
            $validatedData['image_path'] = $path;
        }

        $validatedData['is_featured'] = $request->has('is_featured');

        // 3. Création de la recette avec le bon chemin d'image
        Recipe::create($validatedData);

        return redirect()->route('admin.recipes.index')->with('success', 'Recette créée avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Recipe $recipe)
    {
        return view('admin.recipes.edit', [
            'recipe' => $recipe,
        ]);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Recipe $recipe)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image_path' => 'sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // 'sometimes' = valider seulement si présent
            'is_featured' => 'nullable',
        ]);

        // On gère la mise à jour de l'image si une nouvelle a été envoyée
        if ($request->hasFile('image_path')) {
            // 1. Supprimer l'ancienne image pour ne pas surcharger le serveur
            Storage::disk('public')->delete($recipe->image_path);

            // 2. Uploader la nouvelle et récupérer le chemin
            $path = $request->file('image_path')->store('recipes', 'public');
            $validatedData['image_path'] = $path;
        }

        $validatedData['is_featured'] = $request->has('is_featured');

        // On met à jour la recette avec les données validées
        $recipe->update($validatedData);

        return redirect()->route('admin.recipes.index')->with('success', 'Recette modifiée avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Recipe $recipe)
    {
        // 1. On supprime l'image associée du stockage
        Storage::disk('public')->delete($recipe->image_path);

        // 2. On supprime la recette de la base de données
        $recipe->delete();

        // 3. On redirige avec un message de succès
        return redirect()->route('admin.recipes.index')->with('success', 'Recette supprimée avec succès.');
    }
}
