<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResourceMovement extends Model
{
    protected $fillable = [
        'organization_id',
        'resource_stock_id',
        'intervention_id',
        'recorded_by',
        'type',
        'quantity',
        'note',
    ];

    protected function casts(): array
    {
        return ['quantity' => 'decimal:2'];
    }

    public function stock(): BelongsTo
    {
        return $this->belongsTo(ResourceStock::class, 'resource_stock_id');
    }
}
