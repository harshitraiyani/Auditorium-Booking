<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Customer extends Authenticatable
{
    protected $fillable = ['name', 'email', 'phone', 'address', 'password'];

    protected $hidden = ['password', 'remember_token'];

    // Password is saved in hashed form (works in Laravel 10 and 11)
    protected $casts = ['password' => 'hashed'];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
