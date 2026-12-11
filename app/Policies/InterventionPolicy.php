<?php

namespace App\Policies;

use App\Models\Intervention;
use App\Models\User;

class InterventionPolicy
{
    public function view(User $user, Intervention $intervention): bool
    {
        return $user->hasRole(['coordinator', 'supervisor', 'organization_admin', 'system_admin'])
            || $intervention->assigned_to === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['coordinator', 'supervisor', 'organization_admin', 'system_admin']);
    }

    public function update(User $user, Intervention $intervention): bool
    {
        return $user->hasRole(['coordinator', 'supervisor', 'organization_admin', 'system_admin'])
            || $intervention->assigned_to === $user->id;
    }
}
