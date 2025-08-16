<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    protected $fillable = ['name', 'type'];

    protected $casts = [
        'name' => 'string',
        'type' => 'string',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    // Helper saldo (sum in - out)
    public function getBalanceAttribute(): string
    {
        $in  = $this->transactions()->where('type', 'in')->sum('amount');
        $out = $this->transactions()->where('type', 'out')->sum('amount');
        return number_format($in - $out, 2, '.', '');
    }
}
