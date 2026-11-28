@php
    $fields = [
        ['name', 'Name', 'text'],
        ['email', 'Email', 'email'],
        ['phone', 'Phone', 'text'],
        ['address', 'Address', 'text'],
        ['password', 'Portal Password (optional, min 6)', 'password'],
    ];
@endphp

<div class="row g-3">
    @foreach($fields as [$field, $label, $type])
        <div class="col-md-6">
            <label class="form-label">{{ $label }}</label>
            <input type="{{ $type }}" name="{{ $field }}" step="any"
                   class="form-control @error($field) is-invalid @enderror"
                   @if($type !== 'password') value="{{ old($field, $customer->$field ?? '') }}" @endif>
            @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    @endforeach
</div>
<button class="btn btn-success mt-3">Save</button>
<a href="{{ route('customers.index') }}" class="btn btn-secondary mt-3">Back</a>
