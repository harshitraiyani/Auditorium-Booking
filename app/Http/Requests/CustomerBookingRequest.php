<?php

namespace App\Http\Requests;

use App\Models\Auditorium;
use App\Models\Booking;
use Illuminate\Foundation\Http\FormRequest;

class CustomerBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'auditorium_id' => 'required|exists:auditoriums,id',
            'event_type_id' => 'required|exists:event_types,id',
            'event_name'    => 'required|string|max:150',
            'event_date'    => 'required|date|after_or_equal:today',
            'start_time'    => 'required|date_format:H:i',
            'end_time'      => 'required|date_format:H:i|after:start_time',
            'attendees'     => 'required|integer|min:1',
            'notes'         => 'nullable|string|max:500',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            $auditorium = Auditorium::find($this->auditorium_id);

            if ($this->attendees > $auditorium->capacity) {
                $v->errors()->add('attendees',
                    "This auditorium can hold only {$auditorium->capacity} people.");
            }

            if (Booking::isSlotTaken($auditorium->id, $this->event_date, $this->start_time, $this->end_time)) {
                $v->errors()->add('start_time',
                    'This auditorium is already booked for the selected time.');
            }
        });
    }
}
