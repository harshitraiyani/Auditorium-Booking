<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Auditorium extends Model
{
    // Laravel would guess the table name as "auditoria", so it is given here
    protected $table = 'auditoriums';

    protected $fillable = ['name', 'capacity', 'location', 'price_per_hour', 'description', 'image', 'facilities'];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // "AC, Projector" => ['AC', 'Projector']
    public function facilityList(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->facilities))));
    }

    public function imageUrl(): ?string
    {
        return $this->image ? asset('uploads/auditoriums/' . $this->image) : null;
    }
}
