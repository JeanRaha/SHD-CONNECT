<?php

namespace App\Policies;

use App\Models\EmergencyReport;
use App\Models\User;

class EmergencyReportPolicy
{
    public function view(User $user, EmergencyReport $report): bool
    {
        return $user->isOperationalStaff()
            || $report->reported_by === $user->id
            || $report->household?->created_by === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, EmergencyReport $report): bool
    {
        return $user->isOperationalStaff();
    }
}
