<?php

namespace App\Http\Controllers;

use App\Models\Auditorium;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $today = date('Y-m-d');
        $year = date('Y');

        $revenue = (float) Booking::where('status', '!=', 'cancelled')->sum('total_amount');
        $paid = (float) Payment::whereHas('booking', fn ($q) => $q->where('status', '!=', 'cancelled'))->sum('amount');

        $stats = [
            'pending'     => Booking::where('status', 'pending')->count(),
            'today'       => Booking::where('event_date', $today)->where('status', '!=', 'cancelled')->count(),
            'upcoming'    => Booking::where('event_date', '>=', $today)->where('status', 'confirmed')->count(),
            'customers'   => Customer::count(),
            'auditoriums' => Auditorium::count(),
            'revenue'     => $revenue,
            'paid'        => $paid,
            'balance'     => round($revenue - $paid, 2),
        ];

        $pending = Booking::with(['customer', 'auditorium'])
            ->where('status', 'pending')
            ->orderBy('event_date')->orderBy('start_time')
            ->limit(5)->get();

        $upcoming = Booking::with(['customer', 'auditorium'])
            ->where('status', 'confirmed')->where('event_date', '>=', $today)
            ->orderBy('event_date')->orderBy('start_time')
            ->limit(5)->get();

        // Bookings (not cancelled) of every month of this year
        $perMonth = array_fill(1, 12, 0);
        $dates = Booking::where('status', '!=', 'cancelled')
            ->whereBetween('event_date', ["$year-01-01", "$year-12-31"])
            ->pluck('event_date');
        foreach ($dates as $d) {
            $perMonth[(int) substr($d, 5, 2)]++;
        }

        return view('dashboard', compact('stats', 'pending', 'upcoming', 'perMonth', 'year'));
    }
}
