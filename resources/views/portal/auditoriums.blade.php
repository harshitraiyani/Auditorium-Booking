@extends('layouts.portal')
@section('content')
<h4 class="mb-3">Auditoriums</h4>
<div class="row g-3">
    @foreach($auditoriums as $a)
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $a->name }}</h5>
                    <p class="card-text mb-1">Capacity: <b>{{ $a->capacity }}</b> people</p>
                    <p class="card-text mb-1">Price: <b>{{ number_format($a->price_per_hour, 2) }}</b> per hour</p>
                    @if($a->location)<p class="card-text mb-1">Location: {{ $a->location }}</p>@endif
                    @if($a->description)<p class="card-text text-muted">{{ $a->description }}</p>@endif
                    <a href="{{ route('portal.availability', ['auditorium_id' => $a->id]) }}" class="btn btn-sm btn-outline-primary">Check availability</a>
                    <a href="{{ route('portal.bookings.create', ['auditorium_id' => $a->id]) }}" class="btn btn-sm btn-primary">Request booking</a>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
