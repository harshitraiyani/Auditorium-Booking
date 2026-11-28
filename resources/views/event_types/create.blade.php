@extends('layouts.app')
@section('content')
<h4>New Event Type</h4>
<form action="{{ route('event-types.store') }}" method="POST">
    @csrf
    @include('event_types._form')
</form>
@endsection
