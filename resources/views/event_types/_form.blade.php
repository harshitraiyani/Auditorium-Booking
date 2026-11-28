@php
    $fields = [
        ['name', 'Name', 'text'],
        ['description', 'Description', 'text'],
    ];
@endphp

<div class="row g-3">
    @foreach($fields as [$field, $label, $type])
        <div class="col-md-6">
            <label class="form-label">{{ $label }}</label>
            <input type="{{ $type }}" name="{{ $field }}" step="any"
                   class="form-control @error($field) is-invalid @enderror"
                   value="{{ old($field, $eventType->$field ?? '') }}">
            @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    @endforeach
</div>
<button class="btn btn-success mt-3">Save</button>
<a href="{{ route('event-types.index') }}" class="btn btn-secondary mt-3">Back</a>
