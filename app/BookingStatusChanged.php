<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Mail\Mailable;

class BookingStatusChanged extends Mailable
{
    public function __construct(public Booking $booking)
    {
        $this->booking->loadMissing(['customer', 'auditorium', 'eventType']);
    }

    public function build()
    {
        return $this->subject('Your booking #' . $this->booking->id . ' is ' . ucfirst($this->booking->status))->view('emails.status_changed');
    }
}
