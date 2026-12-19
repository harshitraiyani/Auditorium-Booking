@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>All Event Types</h4>
    <a href="{{ route('event-types.create') }}" class="btn btn-primary">+ New Event Type</a>
</div>
@include('partials.search', ['action' => route('event-types.index'), 'placeholder' => 'Search by name'])
<table class="table table-bordered">
    <thead><tr><th>#</th><th>Name</th><th>Description</th><th>Bookings</th><th>Action</th></tr></thead>
    <tbody>
    @forelse($eventTypes as $eventType)
        <tr>
            <td>{{ $eventType->id }}</td>
            <td>{{ $eventType->name }}</td>
            <td>{{ $eventType->description }}</td>
            <td>{{ $eventType->bookings_count }}</td>
            <td>
                <a href="{{ route('event-types.edit', $eventType) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('event-types.destroy', $eventType) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this record?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center">No records found</td></tr>
    @endforelse
    </tbody>
</table>
{{ $eventTypes->links() }}
@endsection
