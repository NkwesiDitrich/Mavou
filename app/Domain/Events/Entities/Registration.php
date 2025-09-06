<?php

namespace App\Domain\Events\Entities;

class Registration
{
    public string $id;
    public string $event_id;
    public string $user_id;
    public string $ticket_number;
    public bool $checked_in;
    public string $created_at;

    public function __construct(array $attributes = [])
    {
        foreach ($attributes as $key => $value) {
            $this->{$key} = $value;
        }
    }
}
