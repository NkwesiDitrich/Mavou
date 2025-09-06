<?php

namespace App\Domain\Tickets\Entities;

class Ticket
{
    public function __construct(
        public string $id,
        public string $userId,
        public string $eventId,
        public string $ticketNumber
    ) {}
}
