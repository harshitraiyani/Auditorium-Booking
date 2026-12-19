@extends('layouts.app')
@section('content')
<h4 class="mb-3"><i class="bi bi-speedometer2 me-2"></i>Dashboard</h4>

@php
    $cards = [
        ['Pending requests', $stats['pending'], 'bi-hourglass-split', 'warning'],
        ["Today's bookings", $stats['today'], 'bi-calendar-day', 'primary'],
        ['Upcoming confirmed', $stats['upcoming'], 'bi-calendar-check', 'success'],
        ['Customers', $stats['customers'], 'bi-people', 'info'],
    ];
    $money = [
        ['Total amount', $stats['revenue'], 'bi-cash-stack'],
        ['Paid', $stats['paid'], 'bi-check-circle'],
        ['Balance due', $stats['balance'], 'bi-exclamation-circle'],
    ];
@endphp

<div class="row g-3 mb-3">
    @foreach($cards as [$label, $value, $icon, $color])
        <div class="col-6 col-lg-3">
            <div class="card h-100"><div class="card-body d-flex align-items-center">
                <i class="bi {{ $icon }} fs-1 text-{{ $color }} me-3"></i>
                <div><div class="fs-3 fw-bold lh-1">{{ $value }}</div><div class="text-body-secondary small">{{ $label }}</div></div>
            </div></div>
        </div>
    @endforeach
</div>
<div class="row g-3 mb-4">
    @foreach($money as [$label, $value, $icon])
        <div class="col-md-4">
            <div class="card h-100"><div class="card-body d-flex align-items-center">
                <i class="bi {{ $icon }} fs-2 text-primary me-3"></i>
                <div><div class="fs-4 fw-bold lh-1">{{ number_format($value, 2) }}</div><div class="text-body-secondary small">{{ $label }}</div></div>
            </div></div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header">Pending requests</div>
            <div class="card-body p-0">
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th>#</th><th>Customer</th><th>Auditorium</th><th>Date</th><th>Time</th><th></th></tr></thead>
                    <tbody>
                    @forelse($pending as $b)
                        <tr>
                            <td>{{ $b->id }}</td>
                            <td>{{ $b->customer->name }}</td>
                            <td>{{ $b->auditorium->name }}</td>
                            <td>{{ $b->event_date }}</td>
                            <td>{{ substr($b->start_time, 0, 5) }}-{{ substr($b->end_time, 0, 5) }}</td>
                            <td class="text-nowrap">
                                @include('bookings._decision', ['booking' => $b])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-body-secondary py-3">No pending requests</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header">Upcoming confirmed bookings</div>
            <ul class="list-group list-group-flush">
                @forelse($upcoming as $b)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $b->event_name }}<br><small class="text-body-secondary">{{ $b->auditorium->name }} - {{ $b->customer->name }}</small></span>
                        <span class="text-end">{{ $b->event_date }}<br><small class="text-body-secondary">{{ substr($b->start_time, 0, 5) }}-{{ substr($b->end_time, 0, 5) }}</small></span>
                    </li>
                @empty
                    <li class="list-group-item text-center text-body-secondary">No upcoming bookings</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">Bookings per month ({{ $year }})</div>
    <div class="card-body">
        @php $max = max(max($perMonth), 1); @endphp
        <div class="d-flex align-items-end gap-2" style="height: 150px;">
            @foreach($perMonth as $m => $count)
                <div class="flex-fill text-center">
                    <div class="small text-body-secondary">{{ $count ?: '' }}</div>
                    <div class="rounded-top" style="height: {{ round($count / $max * 110) }}px; min-height: 2px; background: linear-gradient(180deg, var(--brand-2), var(--brand-1));"></div>
                </div>
            @endforeach
        </div>
        <div class="d-flex gap-2 mt-1">
            @foreach(['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'] as $name)
                <div class="flex-fill text-center small text-body-secondary">{{ $name }}</div>
            @endforeach
        </div>
    </div>
</div>
@endsection
