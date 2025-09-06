<?php

namespace App\Application\Events;

use App\Domain\Events\Repositories\EventRepository;

class GetEventById
{
    public function __construct(private EventRepository $repository) {}

    public function execute(string $id)
    {
        return $this->repository->findById($id);
    }
}
