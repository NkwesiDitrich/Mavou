<?php

namespace App\Application\Events;

use App\Domain\Events\Repositories\EventRepository;

class DeleteEvent
{
    public function __construct(private EventRepository $repository) {}

    public function execute(string $id): void
    {
        $this->repository->delete($id);
    }
}
