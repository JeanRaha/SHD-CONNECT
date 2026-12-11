<?php

namespace App\Policies;

use App\Models\Household;
use App\Models\User;

class HouseholdPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Household $household): bool
    {
        return $user->isOperationalStaff()
            || $household->created_by === $user->id
            || $household->beneficiaries()->where('user_id', $user->id)->exists();
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['population', 'field_agent', 'organization_admin', 'system_admin']);
    }

    public function update(User $user, Household $household): bool
    {
        return $user->isOperationalStaff() || $household->created_by === $user->id;
    }

    public function delete(User $user, Household $household): bool
    {
        return $user->hasRole(['system_admin', 'supervisor']);
    }
}
