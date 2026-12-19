@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>All Auditoriums</h4>
    <a href="{{ route('auditoriums.create') }}" class="btn btn-primary">+ New Auditorium</a>
</div>
@include('partials.search', ['action' => route('auditoriums.index'), 'placeholder' => 'Search by name or location'])
<table class="table table-bordered">
    <thead><tr><th>#</th><th>Name</th><th>Capacity</th><th>Location</th><th>Price / Hour</th><th>Bookings</th><th>Action</th></tr></thead>
    <tbody>
    @forelse($auditoriums as $auditorium)
        <tr>
            <td>{{ $auditorium->id }}</td>
            <td>{{ $auditorium->name }}</td>
            <td>{{ $auditorium->capacity }}</td>
            <td>{{ $auditorium->location }}</td>
            <td>{{ number_format($auditorium->price_per_hour, 2) }}</td>
            <td>{{ $auditorium->bookings_count }}</td>
            <td>
                <a href="{{ route('auditoriums.edit', $auditorium) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('auditoriums.destroy', $auditorium) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this record?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center">No records found</td></tr>
    @endforelse
    </tbody>
</table>
{{ $auditoriums->links() }}
@endsection
