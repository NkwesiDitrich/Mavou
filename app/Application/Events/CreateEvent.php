<?php

namespace App\Application\Events;

use App\Domain\Events\Entities\Event;
use App\Domain\Events\Repositories\EventRepository;
use Illuminate\Support\Str;

class CreateEvent
{
    public function __construct(private EventRepository $repository) {}

    public function execute(array $data): Event
    {
        $event = new Event(
            id: Str::uuid()->toString(),
            organizerId: $data['organizer_id'],
            name: $data['name'],
            slogan: $data['slogan'],
            description: $data['description'],
            location: $data['location'],
            category: $data['category'],
            date: $data['date'],
            startTime: $data['start_time'],
            endTime: $data['end_time']
        );

        return $this->repository->save($event);
    }
}
