<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Mail\Mailable;

class BookingRequestReceived extends Mailable
{
    public function __construct(public Booking $booking)
    {
        $this->booking->loadMissing(['customer', 'auditorium', 'eventType']);
    }

    public function build()
    {
        return $this->subject('Booking request received - #' . $this->booking->id)->view('emails.request_received');
    }
}
