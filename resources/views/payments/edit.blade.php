@extends('layouts.app')
@section('content')
<h4>Edit Payment</h4>
<form action="{{ route('payments.update', $payment) }}" method="POST">
    @csrf @method('PUT')
    @include('payments._form')
</form>
@endsection
