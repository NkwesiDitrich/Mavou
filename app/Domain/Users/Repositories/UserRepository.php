<?php

namespace App\Domain\Users\Repositories;

use App\Domain\Users\Entities\User;

interface UserRepository
{
    public function save(User $user): User;
    public function findById(string $id): ?User;
    public function findByEmail(string $email): ?User;
}
