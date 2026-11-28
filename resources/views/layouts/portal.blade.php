<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Auditorium Booking - Customer Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Auditorium Booking</a>
        @auth('customer')
            <ul class="navbar-nav flex-row flex-wrap gap-3 me-auto ms-4">
                <li class="nav-item"><a class="nav-link" href="{{ route('portal.home') }}">My Bookings</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('portal.auditoriums') }}">Auditoriums</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('portal.availability') }}">Check Availability</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('portal.bookings.create') }}">Request Booking</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('portal.payments') }}">My Payments</a></li>
            </ul>
            <span class="navbar-text me-3">{{ auth('customer')->user()->name }}</span>
            <form action="{{ route('portal.logout') }}" method="POST">
                @csrf
                <button class="btn btn-sm btn-outline-light">Logout</button>
            </form>
        @endauth
    </div>
</nav>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('content')
</div>
</body>
</html>
