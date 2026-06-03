<?php

namespace App\Repositories\Contracts;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface UserRepositoryInterface
{
    public function getAllOrderedByUsername(): Collection;
    public function findByUsername(string $username): ?User;
    public function create(array $data): User;
    public function delete(string $username): bool;
}
