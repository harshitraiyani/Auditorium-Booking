@extends('layouts.app')
@section('content')
<h4>New Auditorium</h4>
<form action="{{ route('auditoriums.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('auditoriums._form')
</form>
@endsection
