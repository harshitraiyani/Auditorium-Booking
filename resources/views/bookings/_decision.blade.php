{{-- Approve / Reject buttons of a pending booking --}}
<form action="{{ route('bookings.approve', $booking) }}" method="POST" class="d-inline">
    @csrf
    <button class="btn btn-sm btn-success" title="Approve"><i class="bi bi-check-lg"></i> Approve</button>
</form>
<form action="{{ route('bookings.reject', $booking) }}" method="POST" class="d-inline"
      onsubmit="return confirm('Reject this booking request?')">
    @csrf
    <button class="btn btn-sm btn-outline-danger" title="Reject"><i class="bi bi-x-lg"></i> Reject</button>
</form>
