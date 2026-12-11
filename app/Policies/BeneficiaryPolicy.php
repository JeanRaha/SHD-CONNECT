<?php

namespace App\Policies;

use App\Models\Beneficiary;
use App\Models\User;

class BeneficiaryPolicy
{
    public function view(User $user, Beneficiary $beneficiary): bool
    {
        return $user->isOperationalStaff()
            || $beneficiary->user_id === $user->id
            || $beneficiary->household?->created_by === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['population', 'field_agent', 'organization_admin', 'system_admin']);
    }

    public function update(User $user, Beneficiary $beneficiary): bool
    {
        return $user->isOperationalStaff()
            || $beneficiary->user_id === $user->id
            || $beneficiary->household?->created_by === $user->id;
    }

    public function delete(User $user, Beneficiary $beneficiary): bool
    {
        return $user->hasRole(['supervisor', 'system_admin']);
    }
}
