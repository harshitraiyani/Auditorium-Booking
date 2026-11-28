@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>All Bookings</h4>
    <a href="{{ route('bookings.create') }}" class="btn btn-primary">+ New Booking</a>
</div>
<div class="table-responsive">
<table class="table table-bordered table-sm align-middle">
    <thead><tr>
        <th>#</th><th>Customer</th><th>Auditorium</th><th>Event</th><th>Date</th><th>Time</th>
        <th>Guests</th><th>Amount</th><th>Paid</th><th>Status</th><th>Action</th>
    </tr></thead>
    <tbody>
    @forelse($bookings as $b)
        <tr>
            <td>{{ $b->id }}</td>
            <td>{{ $b->customer->name }}</td>
            <td>{{ $b->auditorium->name }}</td>
            <td>{{ $b->event_name }}<br><small class="text-muted">{{ $b->eventType->name }}</small></td>
            <td>{{ $b->event_date }}</td>
            <td>{{ substr($b->start_time, 0, 5) }} - {{ substr($b->end_time, 0, 5) }}</td>
            <td>{{ $b->attendees }}</td>
            <td>{{ number_format($b->total_amount, 2) }}</td>
            <td>{{ number_format($b->paid_amount, 2) }}</td>
            <td>
                <span class="badge bg-{{ ['pending' => 'warning', 'confirmed' => 'success', 'cancelled' => 'secondary'][$b->status] }}">
                    {{ ucfirst($b->status) }}
                </span>
            </td>
            <td>
                <a href="{{ route('bookings.edit', $b) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('bookings.destroy', $b) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this booking and its payments?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="11" class="text-center">No bookings found</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $bookings->links() }}
@endsection
