<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Displacement extends Model
{
    protected $fillable = [
        'household_id',
        'origin_province',
        'origin_territory',
        'origin_locality',
        'destination_province',
        'destination_territory',
        'destination_locality',
        'displacement_date',
        'people_affected',
        'status',
        'priority_needs',
        'reason',
        'reported_by',
    ];

    protected function casts(): array
    {
        return [
            'displacement_date' => 'date',
            'people_affected' => 'integer',
        ];
    }

    /**
     * Household concerned by this displacement.
     */
    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    /**
     * User who reported the displacement.
     */
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
}
