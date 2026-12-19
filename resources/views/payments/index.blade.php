@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>All Payments</h4>
    <a href="{{ route('payments.create') }}" class="btn btn-primary">+ New Payment</a>
</div>
<form method="GET" action="{{ route('payments.index') }}" class="card card-body mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small mb-1">Search</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Customer or event name">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-1">Method</label>
            <select name="method" class="form-select">
                <option value="">All</option>
                @foreach(['cash', 'card', 'upi', 'bank_transfer'] as $m)
                    <option value="{{ $m }}" @selected(request('method') == $m)>{{ ucfirst(str_replace('_', ' ', $m)) }}</option>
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
        <div class="col-md-2 d-grid">
            <button class="btn btn-primary"><i class="bi bi-search me-1"></i>Filter</button>
        </div>
    </div>
    @if(request()->hasAny(['q', 'method', 'from', 'to']))
        <div class="mt-2"><a href="{{ route('payments.index') }}" class="small">Clear filters</a></div>
    @endif
</form>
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
                <a href="{{ route('payments.receipt', $p) }}" class="btn btn-sm btn-outline-secondary" title="Receipt"><i class="bi bi-printer"></i> Receipt</a>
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
