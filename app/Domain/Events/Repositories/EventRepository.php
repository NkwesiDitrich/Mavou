<?php

namespace App\Domain\Events\Repositories;

use App\Domain\Events\Entities\Event;
use App\Domain\Events\Entities\Registration;

interface EventRepository
{
    public function save(Event $event): Event;
    public function findById(string $id): ?Event;
    public function findAll(): array;
    public function findByCategory(string $category): array; // Added
    public function delete(string $id): void;
    public function register(array $data): Registration;
    public function findByUserAndEvent(string $userId, string $eventId): ?Registration;
    public function findByUser(string $userId): array;
}
