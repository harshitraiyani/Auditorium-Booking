<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Models\Auditorium;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\EventType;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['customer', 'auditorium', 'eventType', 'payments'])
            ->orderBy('event_date', 'desc')
            ->orderBy('start_time')
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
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

        $booking->update($data);

        return redirect()->route('bookings.index')->with('success', 'Booking updated successfully.');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();   // its payments are deleted automatically (cascade)

        return redirect()->route('bookings.index')->with('success', 'Booking deleted successfully.');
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
