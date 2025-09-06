<?php

namespace App\Domain\Events\Repositories;

use App\Domain\Events\Entities\Registration;

interface RegistrationRepository
{
    public function register(array $data): Registration;
    public function findByUserAndEvent(string $userId, string $eventId): ?Registration;
    public function findByUser(string $userId): array;
}
