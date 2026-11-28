<div class="row g-3">
    <div class="col-md-12">
        <label class="form-label">Booking</label>
        <select name="booking_id" class="form-select @error('booking_id') is-invalid @enderror">
            <option value="">-- Select --</option>
            @foreach($bookings as $b)
                <option value="{{ $b->id }}"
                    @selected(old('booking_id', $payment->booking_id ?? '') == $b->id)>
                    #{{ $b->id }} - {{ $b->customer->name }} - {{ $b->event_name }}
                    ({{ $b->event_date }}) | Total {{ number_format($b->total_amount, 2) }}
                    | Balance {{ number_format($b->balance, 2) }}</option>
            @endforeach
        </select>
        @error('booking_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Amount</label>
        <input type="number" step="0.01" name="amount" class="form-control @error('amount') is-invalid @enderror"
               value="{{ old('amount', $payment->amount ?? '') }}">
        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Payment Date</label>
        <input type="date" name="payment_date" class="form-control @error('payment_date') is-invalid @enderror"
               value="{{ old('payment_date', $payment->payment_date ?? date('Y-m-d')) }}">
        @error('payment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Method</label>
        <select name="method" class="form-select @error('method') is-invalid @enderror">
            @foreach(['cash', 'card', 'upi', 'bank_transfer'] as $m)
                <option value="{{ $m }}" @selected(old('method', $payment->method ?? 'cash') == $m)>
                    {{ ucfirst(str_replace('_', ' ', $m)) }}</option>
            @endforeach
        </select>
        @error('method')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label">Notes</label>
        <input type="text" name="notes" class="form-control @error('notes') is-invalid @enderror"
               value="{{ old('notes', $payment->notes ?? '') }}">
        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<button class="btn btn-success mt-3">Save</button>
<a href="{{ route('payments.index') }}" class="btn btn-secondary mt-3">Back</a>
