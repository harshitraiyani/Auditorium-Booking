@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>All Bookings</h4>
    <a href="{{ route('bookings.create') }}" class="btn btn-primary">+ New Booking</a>
</div>
<form method="GET" action="{{ route('bookings.index') }}" class="card card-body mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small mb-1">Search</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Customer or event name">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">Status</label>
            <select name="status" class="form-select">
                <option value="">All</option>
                @foreach(['pending', 'confirmed', 'cancelled'] as $s)
                    <option value="{{ $s }}" @selected(request('status') == $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">Auditorium</label>
            <select name="auditorium_id" class="form-select">
                <option value="">All</option>
                @foreach($auditoriums as $a)
                    <option value="{{ $a->id }}" @selected(request('auditorium_id') == $a->id)>{{ $a->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">From</label>
            <input type="date" name="from" value="{{ request('from') }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">To</label>
            <input type="date" name="to" value="{{ request('to') }}" class="form-control">
        </div>
        <div class="col-md-1 d-grid">
            <button class="btn btn-primary"><i class="bi bi-search"></i></button>
        </div>
    </div>
    @if(request()->hasAny(['q', 'status', 'auditorium_id', 'from', 'to']))
        <div class="mt-2"><a href="{{ route('bookings.index') }}" class="small">Clear filters</a></div>
    @endif
</form>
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
                <span class="badge {{ ['pending' => 'bg-warning text-dark', 'confirmed' => 'bg-success', 'cancelled' => 'bg-secondary'][$b->status] }}">
                    {{ ucfirst($b->status) }}
                </span>
            </td>
            <td class="text-nowrap">
                @if($b->status === 'pending')
                    @include('bookings._decision', ['booking' => $b])
                @endif
                @if($b->status === 'confirmed')
                    <a href="{{ route('bookings.confirmation', $b) }}" class="btn btn-sm btn-outline-secondary" title="Confirmation slip"><i class="bi bi-printer"></i> Slip</a>
                @endif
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
