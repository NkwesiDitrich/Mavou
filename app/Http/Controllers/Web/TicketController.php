<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Registration;

class TicketController extends Controller
{
    /**
     * Show the ticket for a single registration
     */
    public function show($registrationId)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $registration = Registration::with('event')
            ->where('id', $registrationId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return view('tickets.show', compact('registration'));
    }

    /**
     * Attendee event dashboard
     */
    public function dashboard()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $registrations = Registration::with('event')
            ->where('user_id', $user->id)
            ->get();

        return view('tickets.dashboard', compact('registrations'));
    }
}
