<?php

namespace App\Http\Controllers;

use App\Models\Auditorium;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    // Admin calendar: shows event and customer names
    public function admin(Request $request)
    {
        return $this->render($request, true);
    }

    // Public calendar: shows only the booked times
    public function publicView(Request $request)
    {
        return $this->render($request, false);
    }

    private function render(Request $request, bool $admin)
    {
        $request->validate([
            'month'         => 'nullable|date_format:Y-m',
            'auditorium_id' => 'nullable|exists:auditoriums,id',
        ]);

        $month = $request->input('month', date('Y-m'));
        $first = Carbon::createFromFormat('Y-m-d', $month . '-01')->startOfDay();
        $last = $first->copy()->endOfMonth();

        $bookings = Booking::with(['customer', 'auditorium'])
            ->whereBetween('event_date', [$first->toDateString(), $last->toDateString()])
            ->where('status', '!=', 'cancelled')
            ->when($request->auditorium_id, fn ($q, $v) => $q->where('auditorium_id', $v))
            ->orderBy('start_time')
            ->get()
            ->groupBy('event_date');

        // Weeks of the month (Sunday first); empty days are null
        $weeks = [];
        $week = array_fill(0, $first->dayOfWeek, null);
        for ($day = 1; $day <= $first->daysInMonth; $day++) {
            $date = $first->copy()->day($day)->toDateString();
            $week[] = ['day' => $day, 'date' => $date, 'items' => $bookings->get($date, collect()), 'today' => $date === date('Y-m-d')];
            if (count($week) === 7) {
                $weeks[] = $week;
                $week = [];
            }
        }
        if ($week) {
            $weeks[] = array_pad($week, 7, null);
        }

        return view('calendar', [
            'admin'       => $admin,
            'first'       => $first,
            'weeks'       => $weeks,
            'prev'        => $first->copy()->subMonth()->format('Y-m'),
            'next'        => $first->copy()->addMonth()->format('Y-m'),
            'auditoriums' => Auditorium::orderBy('name')->get(),
            'route'       => $admin ? 'calendar' : 'portal.calendar',
        ]);
    }
}
