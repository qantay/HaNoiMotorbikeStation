<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerDeposit extends Model
{
    use HasFactory;

    protected $table = 'customer_deposit';

    protected $fillable = [
        'customer_id',
        'amount',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    /**
     * Get the customer that owns the deposit.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}