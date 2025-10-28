<?php

use App\Http\Controllers\Admin\EventController;   // <-- IMPORTANT : On importe le EventController
use App\Http\Controllers\Admin\RecipeController; // <-- IMPORTANT : On importe le RecipeController
use App\Http\Controllers\ProfileController;
use App\Models\Recipe;
use App\Models\Event;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    // On récupère les recettes en vedette
    $featuredRecipes = Recipe::featured()->get();

    // On récupère le prochain événement à venir
    // en chargeant sa relation 'schedules' en même temps (avec ->with())
    $upcomingEvent = Event::with('schedules')->upcoming()->first();

    return view('home', [
        'recipes' => $featuredRecipes,
        'event' => $upcomingEvent
    ]);
});

Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===================================
//              ADMIN ROUTES
// ===================================
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {

    // Route pour le tableau de bord admin principal (on le créera plus tard)
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Routes pour la gestion des recettes (CRUD)
    Route::resource('recipes', RecipeController::class);

    // Routes pour la gestion des événements (CRUD) <-- LA LIGNE MANQUANTE EST ICI
    Route::resource('events', EventController::class);

    Route::resource('bio-photos', \App\Http\Controllers\Admin\BioPhotoController::class)->except(['show']);
    Route::resource('bibliographies', \App\Http\Controllers\Admin\BibliographyController::class)->except(['show']);

    Route::resource('bibliographies', \App\Http\Controllers\Admin\BibliographyController::class);
});
Route::get('/events', [\App\Http\Controllers\EventPageController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [\App\Http\Controllers\EventPageController::class, 'show'])->name('events.show');

// Recettes publiques
Route::get('/recipes', [\App\Http\Controllers\RecipePageController::class, 'index'])->name('recipes.index');
Route::get('/recipes/{recipe}', [\App\Http\Controllers\RecipePageController::class, 'show'])->name('recipes.show');

// Page de contact
Route::get('/contact', [\App\Http\Controllers\ContactPageController::class, 'index'])->name('contact.index');
Route::post('/contact', [\App\Http\Controllers\ContactPageController::class, 'send'])->name('contact.send');

// On va créer un contrôleur pour ça
Route::get('/joshua', [\App\Http\Controllers\JoshuaPageController::class, 'index'])->name('joshua.index');
require __DIR__ . '/auth.php';
