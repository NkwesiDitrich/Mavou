<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Event;

class AdminController extends Controller
{
    // List all users
    public function users()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    // Delete a user
    public function destroyUser(User $user)
    {
        $user->delete();
        return back()->with('success', 'User deleted successfully!');
    }

    // List all events
    public function events()
    {
        $events = Event::all();
        return view('admin.events.index', compact('events'));
    }

    // Delete an event
    public function destroyEvent(Event $event)
    {
        $event->delete();
        return back()->with('success', 'Event deleted successfully!');
    }
}
