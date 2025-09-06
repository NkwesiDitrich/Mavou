<?php

namespace App\Application\Events;

use App\Domain\Events\Repositories\RegistrationRepository;
use Illuminate\Support\Str;

class RegisterForEvent
{
    protected RegistrationRepository $registrations;

    public function __construct(RegistrationRepository $registrations)
    {
        $this->registrations = $registrations;
    }

    public function execute(array $data)
    {
        // Prevent duplicate registration
        $existing = $this->registrations->findByUserAndEvent($data['user_id'], $data['event_id']);
        if ($existing) {
            return $existing;
        }

        $data['ticket_number'] = strtoupper(Str::random(10));
        return $this->registrations->register($data);
    }
}
