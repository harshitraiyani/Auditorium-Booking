@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>All Customers</h4>
    <a href="{{ route('customers.create') }}" class="btn btn-primary">+ New Customer</a>
</div>
@include('partials.search', ['action' => route('customers.index'), 'placeholder' => 'Search by name, email or phone'])
<table class="table table-bordered">
    <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Bookings</th><th>Action</th></tr></thead>
    <tbody>
    @forelse($customers as $customer)
        <tr>
            <td>{{ $customer->id }}</td>
            <td>{{ $customer->name }}</td>
            <td>{{ $customer->email }}</td>
            <td>{{ $customer->phone }}</td>
            <td>{{ $customer->bookings_count }}</td>
            <td>
                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this record?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center">No records found</td></tr>
    @endforelse
    </tbody>
</table>
{{ $customers->links() }}
@endsection
