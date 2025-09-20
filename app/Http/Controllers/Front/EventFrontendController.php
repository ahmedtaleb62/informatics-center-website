<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventFrontendController extends Controller
{
    // Afficher la liste des événements à venir
    public function index()
    {
        $events = Event::where('date', '>=', now())
            ->orderBy('date', 'asc')
            ->get();

        return view('frontend.events.index', compact('events'));
    }

    // Afficher les détails d’un événement
    public function show($id)
    {
        $event = Event::findOrFail($id);
        return view('frontend.events.show', compact('event'));
    }
}
