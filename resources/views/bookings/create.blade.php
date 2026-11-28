@extends('layouts.app')
@section('content')
<h4>New Booking</h4>
<form action="{{ route('bookings.store') }}" method="POST">
    @csrf
    @include('bookings._form')
</form>
@endsection
