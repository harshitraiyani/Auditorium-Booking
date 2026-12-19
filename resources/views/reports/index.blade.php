@extends('layouts.app')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Booking Report</h4>
    <div class="no-print d-flex gap-2">
        <a href="{{ route('reports.export', request()->query()) }}" class="btn btn-success"><i class="bi bi-file-earmark-excel me-1"></i>Download Excel (CSV)</a>
        <button type="button" onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer me-1"></i>Print / Save as PDF</button>
    </div>
</div>

<form method="GET" action="{{ route('reports.index') }}" class="row g-3 mb-4 no-print">
    <div class="col-md-3">
        <label class="form-label">From</label>
        <input type="date" name="from" value="{{ request('from') }}"
               class="form-control @error('from') is-invalid @enderror">
        @error('from')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label">To</label>
        <input type="date" name="to" value="{{ request('to') }}"
               class="form-control @error('to') is-invalid @enderror">
        @error('to')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            <option value="">All</option>
            @foreach(['pending', 'confirmed', 'cancelled'] as $s)
                <option value="{{ $s }}" @selected(request('status') == $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 d-flex align-items-end">
        <button class="btn btn-primary me-2">Show</button>
        <a href="{{ route('reports.index') }}" class="btn btn-secondary">Reset</a>
    </div>
</form>

<table class="table table-bordered table-sm">
    <thead><tr>
        <th>#</th><th>Date</th><th>Customer</th><th>Auditorium</th><th>Event Type</th>
        <th>Status</th><th>Amount</th><th>Paid</th><th>Balance</th>
    </tr></thead>
    <tbody>
    @forelse($bookings as $b)
        <tr>
            <td>{{ $b->id }}</td>
            <td>{{ $b->event_date }}</td>
            <td>{{ $b->customer->name }}</td>
            <td>{{ $b->auditorium->name }}</td>
            <td>{{ $b->eventType->name }}</td>
            <td>{{ ucfirst($b->status) }}</td>
            <td>{{ number_format($b->total_amount, 2) }}</td>
            <td>{{ number_format($b->paid_amount, 2) }}</td>
            <td>{{ number_format($b->balance, 2) }}</td>
        </tr>
    @empty
        <tr><td colspan="9" class="text-center">No bookings found</td></tr>
    @endforelse
    </tbody>
    <tfoot>
        <tr class="fw-bold">
            <td colspan="6" class="text-end">Total ({{ $bookings->count() }} bookings)</td>
            <td>{{ number_format($totalAmount, 2) }}</td>
            <td>{{ number_format($totalPaid, 2) }}</td>
            <td>{{ number_format($totalAmount - $totalPaid, 2) }}</td>
        </tr>
    </tfoot>
</table>
@endsection
