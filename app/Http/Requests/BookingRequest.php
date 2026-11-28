<?php

namespace App\Http\Requests;

use App\Models\Auditorium;
use App\Models\Booking;
use Illuminate\Foundation\Http\FormRequest;

class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $booking = $this->route('booking');

        // A past date is accepted only when an existing booking keeps its old date
        $dateRule = 'required|date';
        if (! $booking || $booking->event_date !== $this->input('event_date')) {
            $dateRule .= '|after_or_equal:today';
        }

        return [
            'customer_id'   => 'required|exists:customers,id',
            'auditorium_id' => 'required|exists:auditoriums,id',
            'event_type_id' => 'required|exists:event_types,id',
            'event_name'    => 'required|string|max:150',
            'event_date'    => $dateRule,
            'start_time'    => 'required|date_format:H:i',
            'end_time'      => 'required|date_format:H:i|after:start_time',
            'attendees'     => 'required|integer|min:1',
            'status'        => 'sometimes|in:pending,confirmed,cancelled',
            'notes'         => 'nullable|string|max:500',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            $booking = $this->route('booking');
            $auditorium = Auditorium::find($this->auditorium_id);
            $status = $this->input('status', 'pending');

            // 1. Capacity check
            if ($this->attendees > $auditorium->capacity) {
                $v->errors()->add('attendees',
                    "This auditorium can hold only {$auditorium->capacity} people.");
            }

            // 2. Status change check (only while editing)
            if ($booking && ! in_array($status, Booking::TRANSITIONS[$booking->status])) {
                $v->errors()->add('status',
                    "Status cannot be changed from {$booking->status} to {$status}.");
            }

            // 3. Double booking check for the same auditorium
            if ($status !== 'cancelled') {
                $overlap = Booking::isSlotTaken(
                    $this->auditorium_id, $this->event_date, $this->start_time, $this->end_time, $booking?->id
                );

                if ($overlap) {
                    $v->errors()->add('start_time',
                        'This auditorium is already booked for the selected time.');
                }
            }
        });
    }
}
