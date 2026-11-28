@extends('layouts.app')
@section('content')
<h4>Edit Event Type</h4>
<form action="{{ route('event-types.update', $eventType) }}" method="POST">
    @csrf @method('PUT')
    @include('event_types._form')
</form>
@endsection
