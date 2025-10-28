<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event; // N'oublie pas d'importer le modèle
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // On importe Storage pour plus tard

class EventController extends Controller
{
    /**
     * Affiche la liste de tous les événements.
     */
    public function index()
    {
        // On récupère tous les événements, en triant par la date de création la plus récente
        $events = Event::latest()->get();

        return view('admin.events.index', compact('events'));
    }

    /**
     * Affiche le formulaire de création d'un nouvel événement.
     */
    public function create()
    {
        // On retourne la vue qui appelle notre composant Livewire
        return view('admin.events.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Cette logique est maintenant gérée par notre composant Livewire
        // On laisse cette méthode vide pour l'instant
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        // On charge les relations pour être sûr d'avoir toutes les données
        $event->load('schedules', 'galleryImages');

        return view('events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function destroy(Event $event)
    {
        // Supprimer l'image principale
        Storage::disk('public')->delete($event->main_image_path);

        // Supprimer l'événement (les schedules seront supprimés en cascade)
        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Événement supprimé avec succès.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        // On ajoutera la logique pour la mise à jour ici plus tard
    }

    /**
     * Remove the specified resource from storage.
     */

}
