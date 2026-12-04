<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkOrder extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'work_order_code',
        'maintenance_request_id',
        'technician_id',
        'created_by',
        'verified_by',
        'title',
        'description',
        'status',
        'scheduled_start_at',
        'started_at',
        'completed_at',
        'verified_at',
        'estimated_cost',
        'actual_cost',
        'completion_notes',
        'before_image_path',
        'after_image_path',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_start_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'verified_at' => 'datetime',
            'estimated_cost' => 'decimal:2',
            'actual_cost' => 'decimal:2',
        ];
    }

    public function maintenanceRequest(): BelongsTo
    {
        return $this->belongsTo(MaintenanceRequest::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(Technician::class)->withTrashed();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function sparePartUsages(): HasMany
    {
        return $this->hasMany(SparePartUsage::class);
    }

    public function maintenanceLogs(): HasMany
    {
        return $this->hasMany(MaintenanceLog::class);
    }

    public function sparePartTransactions(): HasMany
    {
        return $this->hasMany(SparePartTransaction::class);
    }
}