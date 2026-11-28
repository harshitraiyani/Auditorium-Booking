@extends('layouts.portal')
@section('content')
<h4 class="mb-3">Check Availability</h4>
<form method="GET" action="{{ route('portal.availability') }}" class="row g-3 mb-4">
    <div class="col-md-5">
        <label class="form-label">Auditorium</label>
        <select name="auditorium_id" class="form-select @error('auditorium_id') is-invalid @enderror">
            <option value="">-- Select --</option>
            @foreach($auditoriums as $a)
                <option value="{{ $a->id }}" @selected(request('auditorium_id') == $a->id)>{{ $a->name }}</option>
            @endforeach
        </select>
        @error('auditorium_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Date</label>
        <input type="date" name="date" value="{{ request('date') }}"
               class="form-control @error('date') is-invalid @enderror">
        @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3 d-flex align-items-end">
        <button class="btn btn-primary">Check</button>
    </div>
</form>

@if(! is_null($booked))
    @if($booked->isEmpty())
        <div class="alert alert-success">The auditorium is free for the whole day.</div>
    @else
        <p>Already booked time slots on {{ request('date') }}:</p>
        <table class="table table-bordered w-50">
            <thead><tr><th>Time</th><th>Status</th></tr></thead>
            <tbody>
            @foreach($booked as $b)
                <tr>
                    <td>{{ substr($b->start_time, 0, 5) }} - {{ substr($b->end_time, 0, 5) }}</td>
                    <td>{{ ucfirst($b->status) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
@endif
@endsection
