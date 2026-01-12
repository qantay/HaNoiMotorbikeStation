<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class RentOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'vehicle_id',
        'rent_date',
        'return_date',
        'status',
    ];

    protected $casts = [
        'rent_date' => 'datetime',
        'return_date' => 'datetime',
    ];

    /**
     * Get the customer that owns the rent order.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the vehicle for the rent order.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Get the contract for the rent order.
     */
    public function contract(): HasOne
    {
        return $this->hasOne(Contract::class, 'order_id');
    }

    /**
     * Handle status transition from draft to confirmed.
     */
    public function confirm(): bool
    {
        if ($this->status !== 'draft') {
            return false;
        }

        $this->status = 'confirmed';
        return $this->save();
    }

    /**
     * Handle status transition from confirmed to completed.
     */
    public function complete(): bool
    {
        if ($this->status !== 'confirmed') {
            return false;
        }

        $this->status = 'completed';
        return $this->save();
    }
}
