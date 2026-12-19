@extends('layouts.app')
@section('content')
<h4>Edit Auditorium</h4>
<form action="{{ route('auditoriums.update', $auditorium) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('auditoriums._form')
</form>
@endsection
