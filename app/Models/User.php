<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public function isPemilik(): bool
    {
        return $this->role === 'pemilik';
    }

    public function isStaf(): bool
    {
        return $this->role === 'staf';
    }

    public function isPelanggan(): bool
    {
        return $this->role === 'pelanggan';
    }

    public function customer(): HasOne
    {
        return $this->hasOne(Customer::class);
    }

    public function ensureCustomerProfile(?string $phone = null, ?string $address = null): Customer
    {
        if ($this->customer) {
            return $this->customer;
        }

        $cleanPhone = $phone ? trim($phone) : null;
        if ($cleanPhone && $cleanPhone !== '-') {
            $unclaimed = Customer::whereNull('user_id')->where('phone', $cleanPhone)->first();
            if ($unclaimed) {
                $unclaimed->update([
                    'user_id' => $this->id,
                    'name' => $this->name,
                    'address' => $address ?? $unclaimed->address,
                ]);

                return $unclaimed;
            }
        }

        return $this->customer()->firstOrCreate(
            ['user_id' => $this->id],
            [
                'name' => $this->name,
                'phone' => $cleanPhone ?: '-',
                'address' => $address,
            ]
        );
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
