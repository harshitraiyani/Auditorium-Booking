<div class="row g-4">
    @foreach($auditoriums as $a)
        <div class="col-md-6">
            <div class="card h-100 hover-lift overflow-hidden">
                @if($a->imageUrl())
                    <img src="{{ $a->imageUrl() }}" class="card-img-top" alt="{{ $a->name }}" style="height: 190px; object-fit: cover;">
                @else
                    <div class="card-img-top d-flex align-items-center justify-content-center text-white" style="height: 190px; background: linear-gradient(135deg, var(--brand-1), var(--brand-2));"><i class="bi bi-building fs-1"></i></div>
                @endif
                <div class="card-body">
                    <h5 class="card-title mb-3"><i class="bi bi-building text-primary me-2"></i>{{ $a->name }}</h5>
                    <p class="card-text mb-1"><i class="bi bi-people me-2"></i>Capacity: <b>{{ $a->capacity }}</b> people</p>
                    <p class="card-text mb-1"><i class="bi bi-cash-coin me-2"></i>Price: <b>{{ number_format($a->price_per_hour, 2) }}</b> per hour</p>
                    @if($a->location)<p class="card-text mb-1"><i class="bi bi-geo-alt me-2"></i>Location: {{ $a->location }}</p>@endif
                    @if($a->facilityList())
                        <p class="mb-1">@foreach($a->facilityList() as $f)<span class="badge bg-body-secondary text-body border me-1">{{ $f }}</span>@endforeach</p>
                    @endif
                    @if($a->description)<p class="card-text text-body-secondary mt-2">{{ $a->description }}</p>@endif
                    <div class="mt-3">
                        <a href="{{ route('portal.availability', ['auditorium_id' => $a->id]) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-calendar-check me-1"></i>Check availability</a>
                        @unless(auth()->check())
                            <a href="{{ route('portal.bookings.create', ['auditorium_id' => $a->id]) }}" class="btn btn-sm btn-primary"><i class="bi bi-bookmark-plus me-1"></i>Book this auditorium</a>
                        @endunless
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
