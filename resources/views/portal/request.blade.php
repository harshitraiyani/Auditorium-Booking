@extends('layouts.portal')
@section('content')
<h4>Request a Booking</h4>
<p class="text-muted">The amount is calculated from the hours and the price per hour. Your request stays
    <b>Pending</b> until the admin confirms it.</p>
<form action="{{ route('portal.bookings.store') }}" method="POST">
    @csrf
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Auditorium</label>
            <select name="auditorium_id" class="form-select @error('auditorium_id') is-invalid @enderror">
                <option value="">-- Select --</option>
                @foreach($auditoriums as $a)
                    <option value="{{ $a->id }}" @selected(old('auditorium_id', request('auditorium_id')) == $a->id)>
                        {{ $a->name }} (capacity {{ $a->capacity }}, {{ number_format($a->price_per_hour, 2) }} per hour)</option>
                @endforeach
            </select>
            @error('auditorium_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Event Type</label>
            <select name="event_type_id" class="form-select @error('event_type_id') is-invalid @enderror">
                <option value="">-- Select --</option>
                @foreach($eventTypes as $t)
                    <option value="{{ $t->id }}" @selected(old('event_type_id') == $t->id)>{{ $t->name }}</option>
                @endforeach
            </select>
            @error('event_type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Event Name</label>
            <input type="text" name="event_name" value="{{ old('event_name') }}"
                   class="form-control @error('event_name') is-invalid @enderror">
            @error('event_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Event Date</label>
            <input type="date" name="event_date" value="{{ old('event_date') }}"
                   class="form-control @error('event_date') is-invalid @enderror">
            @error('event_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Start Time</label>
            <input type="time" name="start_time" value="{{ old('start_time') }}"
                   class="form-control @error('start_time') is-invalid @enderror">
            @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">End Time</label>
            <input type="time" name="end_time" value="{{ old('end_time') }}"
                   class="form-control @error('end_time') is-invalid @enderror">
            @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Attendees</label>
            <input type="number" name="attendees" value="{{ old('attendees') }}"
                   class="form-control @error('attendees') is-invalid @enderror">
            @error('attendees')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label">Notes</label>
            <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <button class="btn btn-success mt-3">Send Request</button>
    <a href="{{ route('portal.home') }}" class="btn btn-secondary mt-3">Back</a>
</form>
@endsection
