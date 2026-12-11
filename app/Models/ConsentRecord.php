<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsentRecord extends Model
{
    protected $fillable = [
        'beneficiary_id',
        'household_id',
        'recorded_by',
        'purpose',
        'basis',
        'status',
        'language',
        'information_version',
        'given_at',
        'withdrawn_at',
    ];

    protected function casts(): array
    {
        return [
            'given_at' => 'datetime',
            'withdrawn_at' => 'datetime',
        ];
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
