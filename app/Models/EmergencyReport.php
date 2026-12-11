<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmergencyReport extends Model
{
    public const STATUSES = [
        'submitted',
        'under_review',
        'accepted',
        'assigned',
        'in_progress',
        'resolved',
        'rejected',
        'cancelled',
    ];

    protected $fillable = [
        'reference',
        'household_id',
        'beneficiary_id',
        'reported_by',
        'category',
        'title',
        'description',
        'priority',
        'status',
        'province',
        'territory',
        'locality',
        'location_source',
        'location_shared_at',
        'location_precision_m',
        'reported_at',
    ];

    protected function casts(): array
    {
        return [
            'location_shared_at' => 'datetime',
            'reported_at' => 'datetime',
        ];
    }

    /**
     * Household concerned by this report.
     */
    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    /**
     * Beneficiary concerned by this report.
     */
    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(Beneficiary::class);
    }

    /**
     * User who submitted the report.
     */
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    /**
     * Interventions created in response to this report.
     */
    public function interventions(): HasMany
    {
        return $this->hasMany(Intervention::class);
    }
}
