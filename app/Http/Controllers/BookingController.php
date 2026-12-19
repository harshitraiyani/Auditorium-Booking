<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Mail\BookingStatusChanged;
use App\Models\Auditorium;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\EventType;
use App\Support\MailSender;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::with(['customer', 'auditorium', 'eventType', 'payments'])
            ->when($request->q, fn ($query, $q) => $query->where(function ($w) use ($q) {
                $w->where('event_name', 'like', "%$q%")
                  ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%$q%"));
            }))
            ->when($request->status, fn ($query, $v) => $query->where('status', $v))
            ->when($request->auditorium_id, fn ($query, $v) => $query->where('auditorium_id', $v))
            ->when($request->from, fn ($query, $v) => $query->where('event_date', '>=', $v))
            ->when($request->to, fn ($query, $v) => $query->where('event_date', '<=', $v))
            ->orderBy('event_date', 'desc')
            ->orderBy('start_time')
            ->paginate(10)
            ->withQueryString();

        $auditoriums = Auditorium::orderBy('name')->get();

        return view('bookings.index', compact('bookings', 'auditoriums'));
    }

    public function create()
    {
        return view('bookings.create', $this->formData());
    }

    public function store(BookingRequest $request)
    {
        $data = $this->prepare($request->validated());
        $data['status'] = 'pending';          // every new booking starts as Pending

        Booking::create($data);

        return redirect()->route('bookings.index')->with('success', 'Booking added successfully.');
    }

    public function edit(Booking $booking)
    {
        return view('bookings.edit', $this->formData() + compact('booking'));
    }

    public function update(BookingRequest $request, Booking $booking)
    {
        $data = $this->prepare($request->validated());
        $oldStatus = $booking->status;

        $booking->update($data);

        if ($booking->status !== $oldStatus) {
            MailSender::send($booking->customer->email, new BookingStatusChanged($booking));
        }

        return redirect()->route('bookings.index')->with('success', 'Booking updated successfully.');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();   // its payments are deleted automatically (cascade)

        return redirect()->route('bookings.index')->with('success', 'Booking deleted successfully.');
    }

    // One-click decision for a pending request
    public function approve(Booking $booking)
    {
        return $this->decide($booking, 'confirmed', 'Booking approved.');
    }

    public function reject(Booking $booking)
    {
        return $this->decide($booking, 'cancelled', 'Booking rejected.');
    }

    private function decide(Booking $booking, string $status, string $message)
    {
        if ($booking->status !== 'pending') {
            return back()->with('error', 'Only a pending booking can be approved or rejected.');
        }

        $booking->update(['status' => $status]);
        MailSender::send($booking->customer->email, new BookingStatusChanged($booking));

        return back()->with('success', $message);
    }

    private function formData(): array
    {
        return [
            'customers'   => Customer::orderBy('name')->get(),
            'auditoriums' => Auditorium::orderBy('name')->get(),
            'eventTypes'  => EventType::orderBy('name')->get(),
        ];
    }

    // Times are saved as HH:MM:SS and the amount is calculated from them
    private function prepare(array $data): array
    {
        $data['start_time'] .= ':00';
        $data['end_time'] .= ':00';
        $data['total_amount'] = $this->amount($data);

        return $data;
    }

    private function amount(array $data): float
    {
        $auditorium = Auditorium::findOrFail($data['auditorium_id']);

        return Booking::calculateAmount($auditorium, $data['start_time'], $data['end_time']);
    }
}
