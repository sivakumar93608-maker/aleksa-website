<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::where('published', true)
            ->where('event_date', '>=', now())
            ->latest()
            ->paginate(9);

        $pastEvents = Event::where('published', true)
            ->where('event_date', '<', now())
            ->latest()
            ->limit(3)
            ->get();

        return view('events.index', compact('events', 'pastEvents'));
    }

    public function show(Event $event): View
    {
        if (!$event->published) {
            abort(404);
        }

        $registrationCount = $event->registrations()->count();

        return view('events.show', compact('event', 'registrationCount'));
    }
}
