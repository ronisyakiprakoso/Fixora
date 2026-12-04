<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Building extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'building_code',
        'name',
        'address',
        'status',
        'description',
    ];

    public function locations(): HasMany
    {
        return $this->hasMany(Location::class);
    }
}