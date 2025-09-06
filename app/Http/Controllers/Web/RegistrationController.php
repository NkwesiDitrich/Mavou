<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Application\Events\RegisterForEvent;
use App\Application\Events\ListUserRegistrations;
use Illuminate\Support\Facades\Auth; // Use this for type safety

class RegistrationController extends Controller
{
    /**
     * Register the authenticated user for an event
     */
    public function store($eventId, RegisterForEvent $registerForEvent)
    {
        // Ensure we have a User instance
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'You must be logged in to register.');
        }

        $data = [
            'event_id' => $eventId,
            'user_id' => $user->id, // Intelephense happy
        ];

        $registerForEvent->execute($data);

        return redirect()->route('events.show', $eventId)
            ->with('success', 'You registered successfully!');
    }

    /**
     * Display all events registered by the authenticated user
     */
    public function myRegistrations(ListUserRegistrations $listUserRegistrations)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'You must be logged in.');
        }

        $registrations = $listUserRegistrations->execute($user->id);

        return view('registrations.my', compact('registrations'));
    }
    
}
