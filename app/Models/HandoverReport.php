<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HandoverReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'contract_id',
        'handover_date',
        'start_condition',
        'end_condition',
    ];

    protected $casts = [
        'handover_date' => 'datetime',
    ];

    /**
     * Get the contract that owns the handover report.
     */
    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }
}
