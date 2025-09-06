<?php

namespace App\Domain\Events\Entities;

class Event
{
    public function __construct(
        public string $id,
        public string $organizerId,
        public string $name,
        public string $slogan,
        public string $description,
        public string $location,
        public string $category,
        public string $date,        // main event date
        public string $startTime,   // e.g. "14:00"
        public string $endTime      // e.g. "18:00"
    ) {}
}
