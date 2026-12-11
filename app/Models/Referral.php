<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Referral extends Model
{
    protected $fillable = [
        'household_id',
        'beneficiary_id',
        'emergency_report_id',
        'from_organization_id',
        'to_organization_id',
        'created_by',
        'purpose',
        'minimal_information',
        'status',
        'response',
        'transmitted_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'transmitted_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function fromOrganization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'from_organization_id');
    }

    public function toOrganization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'to_organization_id');
    }
}
