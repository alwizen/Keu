<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable = [
        'wallet_id',
        'category_id',
        'type',
        'amount',
        'date',
        'reference',
        'description',
    ];

    protected $casts = [
        'wallet_id' => 'integer',
        'category_id' => 'integer',
        'type' => 'string', // in | out
        'amount' => 'decimal:2',
        'date' => 'date',
        'reference' => 'string',
        'description' => 'string',
    ];

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Alokasi ke hutang yang dibayar oleh transaksi (jika type=out)
    public function payablePayments(): HasMany
    {
        return $this->hasMany(PayablePayment::class);
    }

    // Alokasi ke piutang yang diterima oleh transaksi (jika type=in)
    public function receivableReceipts(): HasMany
    {
        return $this->hasMany(ReceivableReceipt::class);
    }

    // Scope helper
    public function scopeIn($q)
    {
        return $q->where('type', 'in');
    }
    public function scopeOut($q)
    {
        return $q->where('type', 'out');
    }
}
