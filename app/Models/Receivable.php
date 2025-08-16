<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Receivable extends Model
{
    protected $fillable = [
        'party_id',
        'issue_date',
        'due_date',
        'amount_total',
        'status',
        'reference',
        'notes',
    ];

    protected $casts = [
        'party_id' => 'integer',
        'issue_date' => 'date',
        'due_date' => 'date',
        'amount_total' => 'decimal:2',
        'status' => 'string',
        'reference' => 'string',
        'notes' => 'string',
    ];

    public function party(): BelongsTo
    {
        return $this->belongsTo(Party::class);
    }

    public function receipts(): HasMany
    {
        return $this->hasMany(ReceivableReceipt::class);
    }

    // Helpers
    public function getAmountReceivedAttribute(): string
    {
        return number_format($this->receipts()->sum('amount_applied'), 2, '.', '');
    }

    public function getBalanceAttribute(): string
    {
        return number_format($this->amount_total - $this->receipts()->sum('amount_applied'), 2, '.', '');
    }
}
