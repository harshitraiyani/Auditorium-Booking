@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>All Payments</h4>
    <a href="{{ route('payments.create') }}" class="btn btn-primary">+ New Payment</a>
</div>
<table class="table table-bordered align-middle">
    <thead><tr>
        <th>#</th><th>Booking</th><th>Customer</th><th>Amount</th><th>Date</th><th>Method</th><th>Action</th>
    </tr></thead>
    <tbody>
    @forelse($payments as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>#{{ $p->booking->id }} - {{ $p->booking->event_name }}</td>
            <td>{{ $p->booking->customer->name }}</td>
            <td>{{ number_format($p->amount, 2) }}</td>
            <td>{{ $p->payment_date }}</td>
            <td>{{ ucfirst(str_replace('_', ' ', $p->method)) }}</td>
            <td>
                <a href="{{ route('payments.edit', $p) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('payments.destroy', $p) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this payment?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center">No payments found</td></tr>
    @endforelse
    </tbody>
</table>
{{ $payments->links() }}
@endsection
