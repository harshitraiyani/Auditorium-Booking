@extends('layouts.app')
@section('content')
<h4>New Payment</h4>
<form action="{{ route('payments.store') }}" method="POST">
    @csrf
    @include('payments._form')
</form>
@endsection
