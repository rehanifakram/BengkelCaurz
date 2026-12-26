<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sparepart extends Model
{
    protected $fillable = ['name', 'type', 'stock', 'sell_price'];

    public function purchases(): HasMany
    {
        return $this->hasMany(SparepartPurchase::class);
    }

    public function isOil(): bool
    {
        return $this->type === 'oli';
    }
}
