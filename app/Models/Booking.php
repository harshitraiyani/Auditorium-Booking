<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $fillable = [
        'customer_id', 'auditorium_id', 'event_type_id', 'event_name',
        'event_date', 'start_time', 'end_time', 'attendees',
        'total_amount', 'status', 'notes',
    ];

    // Allowed status changes: current status => statuses it can change to
    public const TRANSITIONS = [
        'pending'   => ['pending', 'confirmed', 'cancelled'],
        'confirmed' => ['confirmed', 'cancelled'],
        'cancelled' => ['cancelled', 'pending'],
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function auditorium(): BelongsTo
    {
        return $this->belongsTo(Auditorium::class);
    }

    public function eventType(): BelongsTo
    {
        return $this->belongsTo(EventType::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    // Total amount = number of hours x price per hour of the auditorium
    public static function calculateAmount(Auditorium $auditorium, string $start, string $end): float
    {
        $hours = (strtotime($end) - strtotime($start)) / 3600;

        return round($auditorium->price_per_hour * $hours, 2);
    }

    // True when another booking of the same auditorium (not cancelled) overlaps the given time
    public static function isSlotTaken(int $auditoriumId, string $date, string $start, string $end, ?int $ignoreId = null): bool
    {
        return static::where('auditorium_id', $auditoriumId)
            ->where('event_date', $date)
            ->where('status', '!=', 'cancelled')
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('start_time', '<', $end . ':00')
            ->where('end_time', '>', $start . ':00')
            ->exists();
    }

    public function getPaidAmountAttribute(): float
    {
        return (float) $this->payments->sum('amount');
    }

    public function getBalanceAttribute(): float
    {
        return round($this->total_amount - $this->paid_amount, 2);
    }
}
