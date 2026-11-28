@extends('layouts.app')
@section('content')
<h4>Edit Customer</h4>
<form action="{{ route('customers.update', $customer) }}" method="POST">
    @csrf @method('PUT')
    @include('customers._form')
</form>
@endsection
