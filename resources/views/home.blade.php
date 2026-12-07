@extends('layouts.app')
@section('content')
<div class="hero text-center mb-5">
    <h1 class="fw-bold mb-2"><i class="bi bi-building me-2"></i>Auditorium Booking</h1>
    <p class="lead mb-4">See the auditoriums and their free time slots. Login is needed only when you want to book.</p>
    <a href="{{ route('portal.availability') }}" class="btn btn-light btn-lg"><i class="bi bi-calendar-check me-1"></i>Check Availability</a>
    @if(! auth()->check() && ! auth('customer')->check())
        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">Login</a>
        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">Register</a>
    @endif
</div>

<h4 class="mb-3">Our Auditoriums</h4>
@include('portal._auditorium_cards')
@endsection
