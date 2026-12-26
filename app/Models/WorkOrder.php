<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkOrder extends Model
{
    public const STATUSES = [
        'Booking',
        'Dibongkar',
        'Pengerjaan',
        'Selesai',
        'Test Ride',
        'Dibayar',
    ];

    protected $fillable = [
        'customer_id',
        'motorcycle_id',
        'user_id',
        'status',
        'machining_fee',
        'total_amount',
        'notes',
        'booking_date',
        'paid_at',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'paid_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function motorcycle(): BelongsTo
    {
        return $this->belongsTo(Motorcycle::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function services(): HasMany
    {
        return $this->hasMany(WorkOrderService::class);
    }

    public function spareparts(): HasMany
    {
        return $this->hasMany(WorkOrderSparepart::class);
    }

    public function recalculateTotal(): void
    {
        $servicesTotal = $this->services()->sum('price');
        $sparepartsTotal = $this->spareparts()->get()->sum(fn ($item) => $item->price * $item->qty);

        $this->total_amount = $servicesTotal + $this->machining_fee + $sparepartsTotal;
        $this->save();
    }
}
