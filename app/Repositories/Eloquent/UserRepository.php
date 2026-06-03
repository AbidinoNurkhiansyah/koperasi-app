<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class UserRepository implements UserRepositoryInterface
{
    public function getAllOrderedByUsername(): Collection
    {
        return User::orderBy('username')->get();
    }

    public function findByUsername(string $username): ?User
    {
        return User::find($username);
    }

    public function create(array $data): User
    {
        return User::create($data);
    }

    public function delete(string $username): bool
    {
        $user = $this->findByUsername($username);
        return $user->delete();
    }
}
