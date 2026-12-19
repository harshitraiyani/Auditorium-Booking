@extends('layouts.app')
@section('content')
<style>
    .cal td { height: 115px; width: 14.28%; vertical-align: top; padding: .3rem; }
    .cal .day-no { font-size: .8rem; color: var(--bs-secondary-color); }
    .cal .today { outline: 2px solid var(--brand-1); outline-offset: -2px; }
    .cal .empty { background: var(--bs-tertiary-bg); }
    .pill { display: block; font-size: .7rem; border-radius: .4rem; padding: 1px 5px; margin-top: 2px; line-height: 1.25; }
    .pill-confirmed { background: #198754; color: #fff; }
    .pill-pending { background: #ffc107; color: #000; }
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h4 class="mb-0"><i class="bi bi-calendar3 me-2"></i>Calendar - {{ $first->format('F Y') }}</h4>
    <form method="GET" action="{{ route($route) }}" class="d-flex gap-2">
        <input type="hidden" name="month" value="{{ $first->format('Y-m') }}">
        <select name="auditorium_id" class="form-select" onchange="this.form.submit()">
            <option value="">All auditoriums</option>
            @foreach($auditoriums as $a)
                <option value="{{ $a->id }}" @selected(request('auditorium_id') == $a->id)>{{ $a->name }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="d-flex gap-2 mb-3 align-items-center">
    <a class="btn btn-outline-primary btn-sm" href="{{ route($route, ['month' => $prev, 'auditorium_id' => request('auditorium_id')]) }}"><i class="bi bi-chevron-left"></i> Previous</a>
    <a class="btn btn-outline-primary btn-sm" href="{{ route($route, ['auditorium_id' => request('auditorium_id')]) }}">Today</a>
    <a class="btn btn-outline-primary btn-sm" href="{{ route($route, ['month' => $next, 'auditorium_id' => request('auditorium_id')]) }}">Next <i class="bi bi-chevron-right"></i></a>
    <span class="ms-auto small"><span class="pill pill-confirmed d-inline px-2">Confirmed</span> <span class="pill pill-pending d-inline px-2">Pending</span></span>
</div>

<div class="table-responsive">
<table class="table table-bordered cal mb-0">
    <thead><tr>@foreach(['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $d)<th class="text-center">{{ $d }}</th>@endforeach</tr></thead>
    <tbody>
    @foreach($weeks as $week)
        <tr>
        @foreach($week as $cell)
            @if(is_null($cell))
                <td class="empty"></td>
            @else
                <td class="{{ $cell['today'] ? 'today' : '' }}">
                    <div class="day-no">{{ $cell['day'] }}</div>
                    @foreach($cell['items'] as $b)
                        <span class="pill pill-{{ $b->status }}">
                            {{ substr($b->start_time, 0, 5) }}-{{ substr($b->end_time, 0, 5) }}
                            @if($admin)
                                {{ $b->event_name }} ({{ $b->customer->name }})
                            @else
                                {{ $b->auditorium->name }}
                            @endif
                        </span>
                    @endforeach
                </td>
            @endif
        @endforeach
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection
