<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'plate_number',
        'brand',
        'model',
        'color',
        'category',
        'status',
        'daily_price',
    ];

    protected $casts = [
        'daily_price' => 'decimal:2',
    ];

    /**
     * Get all images for the vehicle.
     */
    public function images(): HasMany
    {
        return $this->hasMany(VehicleImage::class);
    }

    /**
     * Get all maintenance records for the vehicle.
     */
    public function maintenance(): HasMany
    {
        return $this->hasMany(VehicleMaintenance::class);
    }

    /**
     * Get all rent orders for the vehicle.
     */
    public function rentOrders(): HasMany
    {
        return $this->hasMany(RentOrder::class);
    }

    /**
     * Scope a query to only include available vehicles.
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }
}
