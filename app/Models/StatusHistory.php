<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StatusHistory extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'subject_type',
        'subject_id',
        'changed_by',
        'from_status',
        'to_status',
        'note',
    ];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function changer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
