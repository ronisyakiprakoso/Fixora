<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceSchedule extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'asset_id',
        'created_by',
        'assigned_technician_id',
        'title',
        'description',
        'frequency',
        'start_date',
        'next_due_date',
        'last_completed_at',
        'status',
        'reminder_days',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'next_due_date' => 'date',
            'last_completed_at' => 'date',
        ];
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignedTechnician(): BelongsTo
    {
        return $this->belongsTo(
            Technician::class,
            'assigned_technician_id'
        );
    }
}