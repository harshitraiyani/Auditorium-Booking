@extends('layouts.app')
@section('content')
<h4 class="mb-3">My Payments</h4>
<table class="table table-bordered align-middle">
    <thead><tr><th>#</th><th>Booking</th><th>Amount</th><th>Date</th><th>Method</th><th></th></tr></thead>
    <tbody>
    @forelse($payments as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>#{{ $p->booking->id }} - {{ $p->booking->event_name }}</td>
            <td>{{ number_format($p->amount, 2) }}</td>
            <td>{{ $p->payment_date }}</td>
            <td>{{ ucfirst(str_replace('_', ' ', $p->method)) }}</td>
            <td><a href="{{ route('portal.payments.receipt', $p) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer"></i> Receipt</a></td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center">No payments yet. Payments are recorded by the admin.</td></tr>
    @endforelse
    </tbody>
</table>
@endsection
