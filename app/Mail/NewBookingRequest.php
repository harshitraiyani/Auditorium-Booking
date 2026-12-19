<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Mail\Mailable;

class NewBookingRequest extends Mailable
{
    public function __construct(public Booking $booking)
    {
        $this->booking->loadMissing(['customer', 'auditorium', 'eventType']);
    }

    public function build()
    {
        return $this->subject('New booking request - #' . $this->booking->id)->view('emails.new_request');
    }
}
