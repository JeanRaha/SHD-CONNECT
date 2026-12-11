<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Intervention extends Model
{
    public const STATUSES = [
        'pending',
        'assigned',
        'in_progress',
        'completed',
        'cancelled',
        'failed',
    ];

    protected $fillable = [
        'reference',
        'emergency_report_id',
        'assigned_to',
        'type',
        'title',
        'description',
        'resources_provided',
        'status',
        'people_assisted',
        'started_at',
        'completed_at',
        'outcome',
    ];

    protected function casts(): array
    {
        return [
            'people_assisted' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Emergency report that triggered this intervention.
     */
    public function emergencyReport(): BelongsTo
    {
        return $this->belongsTo(EmergencyReport::class);
    }

    /**
     * Agent assigned to this intervention.
     */
    public function assignedAgent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
