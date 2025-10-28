<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventPageController extends Controller
{
    public function index()
    {
        // On sépare les événements à venir et les événements passés
        $upcomingEvents = Event::with('schedules')->where('status', 'upcoming')->get();
        $pastEvents = Event::with('schedules')->where('status', 'past')->get();

        return view('events.index', compact('upcomingEvents', 'pastEvents'));
    }
    public function show(Event $event)
    {
        // On s'assure de charger toutes les relations nécessaires
        // pour ne pas faire de requêtes supplémentaires dans la vue.
        $event->load('schedules', 'galleryImages');

        return view('events.show', compact('event'));
    }
}
