<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Events\Entities\Event as DomainEvent;

use App\Domain\Events\Repositories\RegistrationRepository;
use App\Domain\Events\Repositories\EventRepository;
use App\Domain\Events\Entities\Registration;
use App\Models\Registration as RegistrationModel;
use App\Models\Event as EloquentEvent;

class EloquentEventRepository implements EventRepository
{

    public function register(array $data): Registration
    {
        $registration = RegistrationModel::create($data);
        return new Registration($registration->toArray());
    }

    public function findByUserAndEvent(string $userId, string $eventId): ?Registration
    {
        $registration = RegistrationModel::where('user_id', $userId)
            ->where('event_id', $eventId)
            ->first();

        return $registration ? new Registration($registration->toArray()) : null;
    }

    public function findByUser(string $userId): array
    {
        return RegistrationModel::where('user_id', $userId)
            ->get()
            ->map(fn($reg) => new Registration($reg->toArray()))
            ->toArray();
    }
    public function save(DomainEvent $event): DomainEvent
    {
        $eloquentEvent = EloquentEvent::updateOrCreate(
            ['id' => $event->id],
            [
                'organizer_id' => $event->organizerId,
                'name'         => $event->name,
                'slogan'       => $event->slogan,
                'description'  => $event->description,
                'location'     => $event->location,
                'category'     => $event->category,
                'date'         => $event->date,
                'start_time'   => $event->startTime,
                'end_time'     => $event->endTime,
            ]
        );

        return $this->mapToDomain($eloquentEvent);
    }

    public function findById(string $id): ?DomainEvent
    {
        $eloquentEvent = EloquentEvent::find($id);
        return $eloquentEvent ? $this->mapToDomain($eloquentEvent) : null;
    }

    public function findAll(): array
    {
        return EloquentEvent::all()->map(fn($event) => $this->mapToDomain($event))->toArray();
    }

    public function findByCategory(string $category): array
    {
        return EloquentEvent::where('category', $category)
            ->get()
            ->map(fn($event) => $this->mapToDomain($event))
            ->toArray();
    }

    public function delete(string $id): void
    {
        EloquentEvent::destroy($id);
    }

    private function mapToDomain(EloquentEvent $eloquentEvent): DomainEvent
    {
        return new DomainEvent(
            id: $eloquentEvent->id,
            organizerId: $eloquentEvent->organizer_id,
            name: $eloquentEvent->name,
            slogan: $eloquentEvent->slogan,
            description: $eloquentEvent->description,
            location: $eloquentEvent->location,
            category: $eloquentEvent->category,
            date: $eloquentEvent->date,
            startTime: $eloquentEvent->start_time,
            endTime: $eloquentEvent->end_time
        );
    }
}
