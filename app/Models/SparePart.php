<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SparePart extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'part_code',
        'name',
        'category',
        'unit',
        'stock_quantity',
        'minimum_stock',
        'unit_cost',
        'storage_location',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'stock_quantity' => 'integer',
            'minimum_stock' => 'integer',
            'unit_cost' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function usages(): HasMany
    {
        return $this->hasMany(SparePartUsage::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(SparePartTransaction::class);
    }
}