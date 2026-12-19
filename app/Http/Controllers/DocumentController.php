<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

// Printable pages: payment receipt and booking confirmation slip
class DocumentController extends Controller
{
    // ----- admin -----
    public function adminReceipt(Payment $payment)
    {
        return $this->receipt($payment, route('payments.index'));
    }

    public function adminConfirmation(Booking $booking)
    {
        return $this->confirmation($booking, route('bookings.index'));
    }

    // ----- customer (only own records) -----
    public function customerReceipt(Payment $payment)
    {
        abort_unless($payment->booking->customer_id === Auth::guard('customer')->id(), 404);

        return $this->receipt($payment, route('portal.payments'));
    }

    public function customerConfirmation(Booking $booking)
    {
        abort_unless($booking->customer_id === Auth::guard('customer')->id(), 404);

        return $this->confirmation($booking, route('portal.home'));
    }

    private function receipt(Payment $payment, string $back)
    {
        $payment->load('booking.customer', 'booking.auditorium', 'booking.eventType', 'booking.payments');

        return view('documents.receipt', compact('payment', 'back'));
    }

    private function confirmation(Booking $booking, string $back)
    {
        if ($booking->status !== 'confirmed') {
            return redirect($back)->with('error', 'The confirmation slip is available only for confirmed bookings.');
        }

        $booking->load('customer', 'auditorium', 'eventType', 'payments');

        return view('documents.confirmation', compact('booking', 'back'));
    }
}
