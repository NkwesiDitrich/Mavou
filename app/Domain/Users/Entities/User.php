<?php

namespace App\Domain\Users\Entities;

class User
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
        public string $role = 'member'
    ) {}
}
