<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReceivableReceipt extends Model
{
    protected $fillable = ['receivable_id', 'transaction_id', 'amount_applied'];

    protected $casts = [
        'receivable_id' => 'integer',
        'transaction_id' => 'integer',
        'amount_applied' => 'decimal:2',
    ];

    public function receivable(): BelongsTo
    {
        return $this->belongsTo(Receivable::class);
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }
}
