<?php

namespace App\Application\Events;

use App\Domain\Events\Repositories\EventRepository;

class ListEvents
{
    public function __construct(private EventRepository $repository) {}

    public function execute(): array
    {
        return $this->repository->findAll();
    }
}
