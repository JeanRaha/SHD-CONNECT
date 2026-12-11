<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NeedsAssessment extends Model
{
    public const CATEGORIES = [
        'food',
        'shelter',
        'health',
        'protection',
        'water_sanitation',
        'education',
        'social_support',
        'other',
    ];

    protected $fillable = [
        'household_id',
        'beneficiary_id',
        'emergency_report_id',
        'assessed_by',
        'category',
        'source',
        'priority',
        'details',
        'status',
        'assessed_at',
    ];

    protected function casts(): array
    {
        return ['assessed_at' => 'datetime'];
    }

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(Beneficiary::class);
    }

    public function assessor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assessed_by');
    }
}
