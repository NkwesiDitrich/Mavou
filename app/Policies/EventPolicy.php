<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EventPolicy
{

    public function manage(User $user, Event $event)
{
    return $user->id === $event->organizer_id || $user->global_role === 'admin';
}

public function register(User $user, Event $event)
    {
        // Already registered?
        $alreadyRegistered = $event->registrations->contains('user_id', $user->id);
        return $user->global_role === 'member' && !$alreadyRegistered;
    }

    /**
     * Determine whether the user can view attendees.
     * Only organizer or admin.
     */
    public function viewAttendees(User $user, Event $event)
    {
        return $user->id === $event->organizer_id || $user->global_role === 'admin';
    }
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Event $event): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Event $event): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Event $event): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Event $event): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Event $event): bool
    {
        return false;
    }
}
