<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'cmnd_cccd',
        'phone',
        'address',
        'credit_score',
    ];

    protected $casts = [
        'credit_score' => 'integer',
    ];

    /**
     * Get all deposits for the customer.
     */
    public function deposits(): HasMany
    {
        return $this->hasMany(CustomerDeposit::class);
    }

    /**
     * Get all rent orders for the customer.
     */
    public function rentOrders(): HasMany
    {
        return $this->hasMany(RentOrder::class);
    }
}
