<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Customer</label>
        <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror">
            <option value="">-- Select --</option>
            @foreach($customers as $item)
                <option value="{{ $item->id }}"
                    @selected(old('customer_id', $booking->customer_id ?? '') == $item->id)>
                    {{ $item->name }}</option>
            @endforeach
        </select>
        @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Auditorium</label>
        <select name="auditorium_id" class="form-select @error('auditorium_id') is-invalid @enderror">
            <option value="">-- Select --</option>
            @foreach($auditoriums as $item)
                <option value="{{ $item->id }}"
                    @selected(old('auditorium_id', $booking->auditorium_id ?? '') == $item->id)>
                    {{ $item->name . ' (capacity ' . $item->capacity . ')' }}</option>
            @endforeach
        </select>
        @error('auditorium_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Event Type</label>
        <select name="event_type_id" class="form-select @error('event_type_id') is-invalid @enderror">
            <option value="">-- Select --</option>
            @foreach($eventTypes as $item)
                <option value="{{ $item->id }}"
                    @selected(old('event_type_id', $booking->event_type_id ?? '') == $item->id)>
                    {{ $item->name }}</option>
            @endforeach
        </select>
        @error('event_type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Event Name</label>
        <input type="text" name="event_name" class="form-control @error('event_name') is-invalid @enderror"
               value="{{ old('event_name', $booking->event_name ?? '') }}">
        @error('event_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Event Date</label>
        <input type="date" name="event_date" class="form-control @error('event_date') is-invalid @enderror"
               value="{{ old('event_date', $booking->event_date ?? '') }}">
        @error('event_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Start Time</label>
        <input type="time" name="start_time" class="form-control @error('start_time') is-invalid @enderror"
               value="{{ old('start_time', isset($booking) ? substr($booking->start_time, 0, 5) : '') }}">
        @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">End Time</label>
        <input type="time" name="end_time" class="form-control @error('end_time') is-invalid @enderror"
               value="{{ old('end_time', isset($booking) ? substr($booking->end_time, 0, 5) : '') }}">
        @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Attendees</label>
        <input type="number" name="attendees" class="form-control @error('attendees') is-invalid @enderror"
               value="{{ old('attendees', $booking->attendees ?? '') }}">
        @error('attendees')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    @isset($booking)
        <div class="col-md-4">
            <label class="form-label">Status</label>
            <select name="status" class="form-select @error('status') is-invalid @enderror">
                @foreach(['pending', 'confirmed', 'cancelled'] as $s)
                    <option value="{{ $s }}" @selected(old('status', $booking->status) == $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    @endisset
    <div class="col-12">
        <label class="form-label">Notes</label>
        <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $booking->notes ?? '') }}</textarea>
        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<button class="btn btn-success mt-3">Save</button>
<a href="{{ route('bookings.index') }}" class="btn btn-secondary mt-3">Back</a>
