<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'from'   => 'nullable|date',
            'to'     => 'nullable|date|after_or_equal:from',
            'status' => 'nullable|in:pending,confirmed,cancelled',
        ]);

        $bookings = Booking::with(['customer', 'auditorium', 'eventType', 'payments'])
            ->when($request->from, fn ($q, $v) => $q->where('event_date', '>=', $v))
            ->when($request->to, fn ($q, $v) => $q->where('event_date', '<=', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->orderBy('event_date')
            ->get();

        $totalAmount = $bookings->sum('total_amount');
        $totalPaid = $bookings->sum(fn ($b) => $b->payments->sum('amount'));

        return view('reports.index', compact('bookings', 'totalAmount', 'totalPaid'));
    }
}
