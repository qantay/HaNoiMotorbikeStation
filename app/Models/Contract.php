<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Contract extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'contract_number',
        'signed_date',
        'pdf_path',
    ];

    protected $casts = [
        'signed_date' => 'datetime',
    ];

    /**
     * Get the rent order that owns the contract.
     */
    public function rentOrder(): BelongsTo
    {
        return $this->belongsTo(RentOrder::class, 'order_id');
    }

    /**
     * Get the handover report for the contract.
     */
    public function handoverReport(): HasOne
    {
        return $this->hasOne(HandoverReport::class);
    }

    /**
     * Get all payments for the contract.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
