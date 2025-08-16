<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Party extends Model
{
    protected $fillable = ['name', 'role', 'tax_id', 'notes'];

    protected $casts = [
        'name' => 'string',
        'role' => 'string', // vendor | customer | both
        'tax_id' => 'string',
        'notes' => 'string',
    ];

    public function payables(): HasMany
    {
        return $this->hasMany(Payable::class);
    }

    public function receivables(): HasMany
    {
        return $this->hasMany(Receivable::class);
    }
}
