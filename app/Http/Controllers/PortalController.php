<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerBookingRequest;
use App\Models\Auditorium;
use App\Models\Booking;
use App\Models\EventType;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortalController extends Controller
{
    private function customer()
    {
        return Auth::guard('customer')->user();
    }

    // Public home page: the auditoriums
    public function welcome()
    {
        return view('home', ['auditoriums' => Auditorium::orderBy('name')->get()]);
    }

    // My bookings
    public function home()
    {
        $bookings = $this->customer()->bookings()
            ->with(['auditorium', 'eventType', 'payments'])
            ->orderBy('event_date', 'desc')
            ->get();

        return view('portal.home', ['customer' => $this->customer(), 'bookings' => $bookings]);
    }

    public function auditoriums()
    {
        return view('portal.auditoriums', ['auditoriums' => Auditorium::orderBy('name')->get()]);
    }

    // Shows the booked time slots of an auditorium on a date
    public function availability(Request $request)
    {
        $request->validate([
            'auditorium_id' => 'nullable|exists:auditoriums,id',
            'date'          => 'nullable|date',
        ]);

        $booked = null;
        if ($request->filled('auditorium_id') && $request->filled('date')) {
            $booked = Booking::where('auditorium_id', $request->auditorium_id)
                ->where('event_date', $request->date)
                ->where('status', '!=', 'cancelled')
                ->orderBy('start_time')
                ->get();
        }

        return view('portal.availability', [
            'auditoriums' => Auditorium::orderBy('name')->get(),
            'booked'      => $booked,
        ]);
    }

    public function create()
    {
        return view('portal.request', [
            'auditoriums' => Auditorium::orderBy('name')->get(),
            'eventTypes'  => EventType::orderBy('name')->get(),
        ]);
    }

    public function store(CustomerBookingRequest $request)
    {
        $data = $request->validated();
        $data['customer_id'] = $this->customer()->id;
        $data['status'] = 'pending';                  // the admin confirms the request
        $data['start_time'] .= ':00';
        $data['end_time'] .= ':00';
        $data['total_amount'] = Booking::calculateAmount(
            Auditorium::findOrFail($data['auditorium_id']), $data['start_time'], $data['end_time']
        );

        Booking::create($data);

        return redirect()->route('portal.home')
            ->with('success', 'Booking request sent. It will be confirmed by the admin.');
    }

    public function cancel(Booking $booking)
    {
        abort_unless($booking->customer_id === $this->customer()->id, 404);

        if (! in_array($booking->status, ['pending', 'confirmed']) || $booking->event_date < date('Y-m-d')) {
            return back()->with('error', 'This booking cannot be cancelled.');
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking cancelled.');
    }

    public function payments()
    {
        $payments = Payment::with('booking')
            ->whereIn('booking_id', $this->customer()->bookings()->pluck('id'))
            ->orderBy('payment_date', 'desc')
            ->get();

        return view('portal.payments', compact('payments'));
    }
}
