@extends('layouts.app')
@section('content')
<h4>Edit Booking</h4>
<form action="{{ route('bookings.update', $booking) }}" method="POST">
    @csrf @method('PUT')
    @include('bookings._form')
</form>
@endsection
