<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class OrganizerEventController extends Controller
{
    // Include the AuthorizesRequests trait
    use AuthorizesRequests;

    // List all events organized by this user
    public function index()
    {
        $events = Event::where('organizer_id', Auth::id())->get();
        return view('organizer.events.index', compact('events'));
    }

    public function create()
    {
        return view('organizer.events.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slogan' => 'nullable|string|max:255',
            'description' => 'required|string',
            'category' => 'nullable|string|max:100',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'location' => 'required|string|max:255',
        ]);

        $data['organizer_id'] = Auth::id();

        Event::create($data);

        return redirect()->route('organizer.events.index')->with('success', 'Event created successfully!');
    }

    public function edit(Event $event)
    {
        $this->authorize('manage', $event); // now works
        return view('organizer.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $this->authorize('manage', $event);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slogan' => 'nullable|string|max:255',
            'description' => 'required|string',
            'category' => 'nullable|string|max:100',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'location' => 'required|string|max:255',
        ]);

        $event->update($data);

        return redirect()->route('organizer.events.index')->with('success', 'Event updated successfully!');
    }

    public function destroy(Event $event)
    {
        $this->authorize('manage', $event);
        $event->delete();

        return redirect()->route('organizer.events.index')->with('success', 'Event deleted successfully!');
    }

    // Attendee management
    public function attendees(Event $event)
    {
        $this->authorize('manage', $event);

        $attendees = $event->registrations()->with('user')->get();

        return view('organizer.events.attendees', compact('event', 'attendees'));
    }

    public function checkin(Event $event, $registrationId)
    {
        $this->authorize('manage', $event);

        $registration = $event->registrations()->where('id', $registrationId)->firstOrFail();
        $registration->checked_in = true;
        $registration->save();

        return back()->with('success', 'Attendee checked in successfully!');
    }

    public function removeAttendee(Event $event, $registrationId)
    {
        $this->authorize('manage', $event);

        $registration = $event->registrations()->where('id', $registrationId)->firstOrFail();
        $registration->delete();

        return back()->with('success', 'Attendee removed successfully!');
    }
}
