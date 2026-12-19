<?php

namespace App\Mail;

use App\Models\Payment;
use Illuminate\Mail\Mailable;

class PaymentReceived extends Mailable
{
    public function __construct(public Payment $payment)
    {
        $this->payment->loadMissing(['booking.customer', 'booking.auditorium']);
    }

    public function build()
    {
        return $this->subject('Payment received for booking #' . $this->payment->booking_id)
            ->view('emails.payment_received');
    }
}
