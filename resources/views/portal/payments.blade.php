@extends('layouts.portal')
@section('content')
<h4 class="mb-3">My Payments</h4>
<table class="table table-bordered align-middle">
    <thead><tr><th>#</th><th>Booking</th><th>Amount</th><th>Date</th><th>Method</th></tr></thead>
    <tbody>
    @forelse($payments as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>#{{ $p->booking->id }} - {{ $p->booking->event_name }}</td>
            <td>{{ number_format($p->amount, 2) }}</td>
            <td>{{ $p->payment_date }}</td>
            <td>{{ ucfirst(str_replace('_', ' ', $p->method)) }}</td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center">No payments yet. Payments are recorded by the admin.</td></tr>
    @endforelse
    </tbody>
</table>
@endsection
