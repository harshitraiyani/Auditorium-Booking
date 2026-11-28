@extends('layouts.app')
@section('content')
<h4>New Customer</h4>
<form action="{{ route('customers.store') }}" method="POST">
    @csrf
    @include('customers._form')
</form>
@endsection
