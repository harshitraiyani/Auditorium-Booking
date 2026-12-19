@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>My Bookings</h4>
    <a href="{{ route('portal.bookings.create') }}" class="btn btn-primary">+ Request Booking</a>
</div>
<div class="table-responsive">
<table class="table table-bordered table-sm align-middle">
    <thead><tr>
        <th>#</th><th>Auditorium</th><th>Event</th><th>Date</th><th>Time</th>
        <th>Amount</th><th>Paid</th><th>Balance</th><th>Status</th><th>Action</th>
    </tr></thead>
    <tbody>
    @forelse($bookings as $b)
        <tr>
            <td>{{ $b->id }}</td>
            <td>{{ $b->auditorium->name }}</td>
            <td>{{ $b->event_name }}<br><small class="text-muted">{{ $b->eventType->name }}</small></td>
            <td>{{ $b->event_date }}</td>
            <td>{{ substr($b->start_time, 0, 5) }} - {{ substr($b->end_time, 0, 5) }}</td>
            <td>{{ number_format($b->total_amount, 2) }}</td>
            <td>{{ number_format($b->paid_amount, 2) }}</td>
            <td>{{ number_format($b->balance, 2) }}</td>
            <td>
                <span class="badge {{ ['pending' => 'bg-warning text-dark', 'confirmed' => 'bg-success', 'cancelled' => 'bg-secondary'][$b->status] }}">
                    {{ $b->status == 'pending' ? 'Pending (waiting for admin)' : ucfirst($b->status) }}
                </span>
            </td>
            <td>
                @if($b->status === 'confirmed')
                    <a href="{{ route('portal.bookings.confirmation', $b) }}" class="btn btn-sm btn-outline-secondary mb-1"><i class="bi bi-printer"></i> Confirmation</a>
                @endif
                @if(in_array($b->status, ['pending', 'confirmed']) && $b->event_date >= date('Y-m-d'))
                    <form action="{{ route('portal.bookings.cancel', $b) }}" method="POST"
                          onsubmit="return confirm('Cancel this booking?')">
                        @csrf
                        <button class="btn btn-sm btn-danger">Cancel</button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="10" class="text-center">You have no bookings yet</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
