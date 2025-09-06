<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Application\Events\CreateEvent;
use App\Application\Events\ListEvents;
use App\Application\Events\GetEventById;
use App\Application\Events\DeleteEvent;

class EventController extends Controller
{
    public function index(Request $request)
{
    $query = \App\Models\Event::query();

    if ($request->filled('search')) {
        $search = $request->input('search');
        $query->where('name', 'like', "%{$search}%")
              ->orWhere('category', 'like', "%{$search}%");
    }

    if ($request->filled('date')) {
        $query->where('date', $request->input('date'));
    }

    $events = $query->orderBy('date')->get();

    return view('events.index', compact('events'));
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

        $event = $createEvent->execute($validated);

        return response()->json($event, 201);
    }

    public function show(string $id, GetEventById $getEventById)
    {
        $event = $getEventById->execute($id);
        return $event ? response()->json($event) : response()->json(['message' => 'Not found'], 404);
    }

    public function destroy(string $id, DeleteEvent $deleteEvent)
    {
        $deleteEvent->execute($id);
        return response()->json(['message' => 'Deleted successfully']);
    }
}
