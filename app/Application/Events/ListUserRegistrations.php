<?php

namespace App\Application\Events;

use App\Domain\Events\Repositories\RegistrationRepository;

class ListUserRegistrations
{
    protected RegistrationRepository $registrations;

    public function __construct(RegistrationRepository $registrations)
    {
        $this->registrations = $registrations;
    }

    public function execute(string $userId)
    {
        return $this->registrations->findByUser($userId);
    }
}
