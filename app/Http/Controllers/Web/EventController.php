<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Application\Events\CreateEvent;
use App\Application\Events\ListEvents;
use App\Application\Events\GetEventById;
use App\Application\Events\DeleteEvent;

class EventController extends Controller
{
    public function index(ListEvents $listEvents)
    {
        $events = $listEvents->execute();
        return view('events.index', compact('events'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request, CreateEvent $createEvent)
    {
        $validated = $request->validate([
            'organizer_id' => 'required|string',
            'name'         => 'required|string',
            'slogan'       => 'nullable|string',
            'description'  => 'nullable|string',
            'location'     => 'required|string',
            'category'     => 'required|string',
            'date'         => 'required|date',
            'start_time'   => 'required',
            'end_time'     => 'required',
        ]);

        $createEvent->execute($validated);

        return redirect()->route('events.index')->with('success', 'Event created successfully!');
    }

    public function show(string $id, GetEventById $getEventById)
    {
        $event = $getEventById->execute($id);
        return view('events.show', compact('event'));
    }

    public function destroy(string $id, DeleteEvent $deleteEvent)
    {
        $deleteEvent->execute($id);
        return redirect()->route('events.index')->with('success', 'Event deleted successfully!');
    }
}
