<?php

namespace App\Models;

use Illuminate\Auth\MustVerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail as MustVerifyEmailContract;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable implements MustVerifyEmailContract
{
    use MustVerifyEmail, Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'address', 'password', 'email_verified_at'];

    protected $hidden = ['password', 'remember_token'];

    // Password is saved in hashed form (works in Laravel 10 and 11)
    protected $casts = ['password' => 'hashed', 'email_verified_at' => 'datetime'];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
