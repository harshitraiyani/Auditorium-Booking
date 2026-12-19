@php
    $fields = [
        ['name', 'Name', 'text'],
        ['capacity', 'Capacity', 'number'],
        ['location', 'Location', 'text'],
        ['price_per_hour', 'Price per Hour', 'number'],
        ['description', 'Description', 'text'],
        ['facilities', 'Facilities (comma separated, e.g. AC, Projector, Parking)', 'text'],
    ];
@endphp

<div class="row g-3">
    @foreach($fields as [$field, $label, $type])
        <div class="col-md-6">
            <label class="form-label">{{ $label }}</label>
            <input type="{{ $type }}" name="{{ $field }}" step="any"
                   class="form-control @error($field) is-invalid @enderror"
                   value="{{ old($field, $auditorium->$field ?? '') }}">
            @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    @endforeach
    <div class="col-md-6">
        <label class="form-label">Photo (jpg, png or webp, max 2 MB)</label>
        <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @isset($auditorium)
            @if($auditorium->imageUrl())
                <div class="mt-2">
                    <img src="{{ $auditorium->imageUrl() }}" alt="" style="height: 90px; border-radius: .5rem;">
                    <div class="form-check mt-1">
                        <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_image">
                        <label class="form-check-label" for="remove_image">Remove this photo</label>
                    </div>
                </div>
            @endif
        @endisset
    </div>
</div>
<button class="btn btn-success mt-3">Save</button>
<a href="{{ route('auditoriums.index') }}" class="btn btn-secondary mt-3">Back</a>
