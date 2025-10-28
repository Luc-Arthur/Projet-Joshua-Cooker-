<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Recipe;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // On récupère les statistiques
        $recipeCount = Recipe::count();
        $upcomingEventCount = Event::where('status', 'upcoming')->count();

        // On passe les données à la vue
        return view('admin.dashboard', compact('recipeCount', 'upcomingEventCount'));
    }
}
