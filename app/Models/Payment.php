<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'contract_id',
        'total_price',
        'penalty_fee',
        'net_amount',
        'paid_amount',
        'balance',
        'payment_status',
    ];

    protected $casts = [
        'total_price' => 'decimal:2',
        'penalty_fee' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'balance' => 'decimal:2',
    ];

    /**
     * Get the contract that owns the payment.
     */
    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    /**
     * Calculate the balance for the payment.
     * Balance = net_amount - paid_amount
     */
    public function calculateBalance(): float
    {
        if ($this->net_amount === null || $this->paid_amount === null) {
            return 0;
        }

        return $this->net_amount - $this->paid_amount;
    }
}
