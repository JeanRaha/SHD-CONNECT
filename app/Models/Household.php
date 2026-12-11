<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Household extends Model
{
    protected $fillable = [
        'reference',
        'responsible_name',
        'contact_phone',
        'country',
        'province',
        'territory',
        'locality',
        'current_locality',
        'latitude',
        'longitude',
        'location_source',
        'location_updated_at',
        'registration_method',
        'status',
        'created_by',
        'verification_status',
        'declared_needs',
        'verified_at',
        'verified_by',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'location_updated_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function beneficiaries(): HasMany
    {
        return $this->hasMany(Beneficiary::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Historical displacements of this household.
     */
    public function displacements(): HasMany
    {
        return $this->hasMany(Displacement::class);
    }

    /**
     * Emergency reports associated with this household.
     */
    public function emergencyReports(): HasMany
    {
        return $this->hasMany(EmergencyReport::class);
    }
}
