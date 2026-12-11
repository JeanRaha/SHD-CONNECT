<?php

namespace App\Policies;

use App\Models\Displacement;
use App\Models\User;

class DisplacementPolicy
{
    public function view(User $user, Displacement $displacement): bool
    {
        return $user->isOperationalStaff()
            || $displacement->reported_by === $user->id
            || $displacement->household?->created_by === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Displacement $displacement): bool
    {
        return $user->isOperationalStaff() || $displacement->reported_by === $user->id;
    }
}
