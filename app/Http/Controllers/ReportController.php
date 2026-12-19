<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $this->validateFilters($request);

        $bookings = $this->query($request)->get();

        $totalAmount = $bookings->sum('total_amount');
        $totalPaid = $bookings->sum(fn ($b) => $b->payments->sum('amount'));

        return view('reports.index', compact('bookings', 'totalAmount', 'totalPaid'));
    }

    // Excel (CSV) download of the same report
    public function export(Request $request)
    {
        $this->validateFilters($request);

        $bookings = $this->query($request)->get();

        return response()->streamDownload(function () use ($bookings) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");   // lets Excel read the file as UTF-8
            fputcsv($out, ['Booking ID', 'Event Date', 'Start', 'End', 'Customer', 'Auditorium', 'Event Type', 'Event Name', 'Status', 'Amount', 'Paid', 'Balance']);

            $total = $paid = 0;
            foreach ($bookings as $b) {
                $total += $b->total_amount;
                $paid += $b->paid_amount;
                fputcsv($out, array_map([$this, 'safe'], [
                    $b->id, $b->event_date, substr($b->start_time, 0, 5), substr($b->end_time, 0, 5),
                    $b->customer->name, $b->auditorium->name, $b->eventType->name, $b->event_name,
                    ucfirst($b->status), number_format($b->total_amount, 2, '.', ''),
                    number_format($b->paid_amount, 2, '.', ''), number_format($b->balance, 2, '.', ''),
                ]));
            }
            fputcsv($out, ['', '', '', '', '', '', '', 'Total (' . $bookings->count() . ' bookings)', '',
                number_format($total, 2, '.', ''), number_format($paid, 2, '.', ''), number_format($total - $paid, 2, '.', '')]);
            fclose($out);
        }, 'booking-report-' . date('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function validateFilters(Request $request): void
    {
        $request->validate([
            'from'   => 'nullable|date',
            'to'     => 'nullable|date|after_or_equal:from',
            'status' => 'nullable|in:pending,confirmed,cancelled',
        ]);
    }

    private function query(Request $request)
    {
        return Booking::with(['customer', 'auditorium', 'eventType', 'payments'])
            ->when($request->from, fn ($q, $v) => $q->where('event_date', '>=', $v))
            ->when($request->to, fn ($q, $v) => $q->where('event_date', '<=', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->orderBy('event_date');
    }

    // A cell that starts with = + - @ could run as a formula in Excel, so a quote is put in front
    private function safe($value)
    {
        $value = (string) $value;

        return ($value !== '' && strpbrk($value[0], '=+-@') !== false && ! is_numeric($value)) ? "'" . $value : $value;
    }
}
