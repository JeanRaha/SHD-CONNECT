<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Beneficiary extends Model
{
    protected $fillable = [
        'household_id',
        'user_id',
        'first_name',
        'last_name',
        'date_of_birth',
        'gender',
        'relationship_to_head',
        'has_disability',
        'vulnerability_notes',
        'status',
        'consent_recorded_at',
        'registered_by',
        'photo_path',
        'reference',
        'approximate_age',
        'verification_status',
        'declared_needs',
        'verified_at',
        'verified_by',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'has_disability' => 'boolean',
            'consent_recorded_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function registrar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    /**
     * Emergency reports concerning this beneficiary.
     */
    public function emergencyReports(): HasMany
    {
        return $this->hasMany(EmergencyReport::class);
    }
}
