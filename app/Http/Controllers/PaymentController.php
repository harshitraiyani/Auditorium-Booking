<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('booking.customer')
            ->orderBy('payment_date', 'desc')
            ->paginate(10);

        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $bookings = Booking::with(['customer', 'payments'])
            ->where('status', '!=', 'cancelled')
            ->orderBy('event_date', 'desc')
            ->get();

        return view('payments.create', compact('bookings'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($this->exceedsBalance($data)) {
            return back()->withErrors(['amount' => 'Amount is more than the balance due for this booking.'])->withInput();
        }

        Payment::create($data);

        return redirect()->route('payments.index')->with('success', 'Payment added successfully.');
    }

    public function edit(Payment $payment)
    {
        $bookings = Booking::with(['customer', 'payments'])->orderBy('event_date', 'desc')->get();

        return view('payments.edit', compact('payment', 'bookings'));
    }

    public function update(Request $request, Payment $payment)
    {
        $data = $this->validated($request);

        if ($this->exceedsBalance($data, $payment)) {
            return back()->withErrors(['amount' => 'Amount is more than the balance due for this booking.'])->withInput();
        }

        $payment->update($data);

        return redirect()->route('payments.index')->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('payments.index')->with('success', 'Payment deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'booking_id'   => 'required|exists:bookings,id',
            'amount'       => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'method'       => 'required|in:cash,card,upi,bank_transfer',
            'notes'        => 'nullable|string|max:255',
        ]);
    }

    // Total of all payments must not be more than the booking amount
    private function exceedsBalance(array $data, ?Payment $payment = null): bool
    {
        $booking = Booking::findOrFail($data['booking_id']);

        $alreadyPaid = $booking->payments()
            ->when($payment, fn ($q) => $q->where('id', '!=', $payment->id))
            ->sum('amount');

        return round($alreadyPaid + $data['amount'], 2) > round($booking->total_amount, 2);
    }
}
