<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Events\Entities\Event as DomainEvent;
use App\Domain\Events\Repositories\EventRepository;
use App\Models\Event as EloquentEvent;

class EloquentEventRepository implements EventRepository
{
    public function save(DomainEvent $event): DomainEvent
    {
        $eloquentEvent = EloquentEvent::updateOrCreate(
            ['id' => $event->id ?? null],
            [
                'organizer_id' => $event->organizerId,
                'name' => $event->name,
                'slogan' => $event->slogan,
                'description' => $event->description,
                'location' => $event->location,
                'category' => $event->category,
                'date' => $event->date,
                'start_time' => $event->startTime,
                'end_time' => $event->endTime,
            ]
        );

        return new DomainEvent(
            $eloquentEvent->id,
            $eloquentEvent->organizer_id,
            $eloquentEvent->name,
            $eloquentEvent->slogan,
            $eloquentEvent->description,
            $eloquentEvent->location,
            $eloquentEvent->category,
            $eloquentEvent->date,
            $eloquentEvent->start_time,
            $eloquentEvent->end_time
        );
    }

    public function findById(string $id): ?DomainEvent
    {
        $eloquentEvent = EloquentEvent::find($id);
        if (!$eloquentEvent) {
            return null;
        }
        return new DomainEvent(
            $eloquentEvent->id,
            $eloquentEvent->organizer_id,
            $eloquentEvent->name,
            $eloquentEvent->slogan,
            $eloquentEvent->description,
            $eloquentEvent->location,
            $eloquentEvent->category,
            $eloquentEvent->date,
            $eloquentEvent->start_time,
            $eloquentEvent->end_time
        );
    }

    public function findAll(): array
    {
        return EloquentEvent::all()->map(function ($event) {
            return new DomainEvent(
                $event->id,
                $event->organizer_id,
                $event->name,
                $event->slogan,
                $event->description,
                $event->location,
                $event->category,
                $event->date,
                $event->start_time,
                $event->end_time
            );
        })->toArray();
    }

    public function findByCategory(string $category): array
    {
        return EloquentEvent::where('category', $category)->get()->map(function ($event) {
            return new DomainEvent(
                $event->id,
                $event->organizer_id,
                $event->name,
                $event->slogan,
                $event->description,
                $event->location,
                $event->category,
                $event->date,
                $event->start_time,
                $event->end_time
            );
        })->toArray();
    }

    public function delete(string $id): void
    {
        EloquentEvent::destroy($id);
    }
}
