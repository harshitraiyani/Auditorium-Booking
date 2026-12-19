<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Auditorium Booking</title>
    <script>
        // Use the saved theme (or the computer's theme) before the page is drawn
        (function () {
            var saved = localStorage.getItem('theme');
            var dark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.setAttribute('data-bs-theme', saved || (dark ? 'dark' : 'light'));
        })();
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --brand-1: #4f46e5; --brand-2: #7c3aed; }
        [data-bs-theme=light] body { background: #f3f5fb; }
        [data-bs-theme=dark] body { background: #14171c; }

        .app-navbar { background: linear-gradient(90deg, var(--brand-1), var(--brand-2)); box-shadow: 0 2px 12px rgba(0, 0, 0, .2); }
        .app-navbar .nav-link { color: rgba(255, 255, 255, .9); border-radius: .5rem; padding: .4rem .55rem; white-space: nowrap; }
        .app-navbar .btn { white-space: nowrap; }
        .app-navbar .navbar-text { white-space: nowrap; }
        @media (max-width: 1399.98px) and (min-width: 1200px) { .app-navbar .nav-link i { display: none; } }
        .app-navbar .nav-link:hover { color: #fff; background: rgba(255, 255, 255, .18); }
        [data-bs-theme=dark] .btn-outline-primary { --bs-btn-color: #a5b4fc; --bs-btn-border-color: #a5b4fc; --bs-btn-hover-color: #fff; }

        .card { border: 0; border-radius: 1rem; box-shadow: 0 .25rem 1rem rgba(0, 0, 0, .07); }
        [data-bs-theme=dark] .card { box-shadow: 0 .25rem 1rem rgba(0, 0, 0, .45); }
        .card-header { border-radius: 1rem 1rem 0 0 !important; font-weight: 600; }
        .hover-lift { transition: transform .15s ease, box-shadow .15s ease; }
        .hover-lift:hover { transform: translateY(-4px); box-shadow: 0 .6rem 1.6rem rgba(0, 0, 0, .18); }

        .btn, .form-control, .form-select { border-radius: .6rem; }
        .btn-primary { --bs-btn-bg: var(--brand-1); --bs-btn-border-color: var(--brand-1); --bs-btn-hover-bg: #4338ca; --bs-btn-hover-border-color: #4338ca; --bs-btn-active-bg: #3730a3; }
        .btn-outline-primary { --bs-btn-color: var(--brand-1); --bs-btn-border-color: var(--brand-1); --bs-btn-hover-bg: var(--brand-1); --bs-btn-hover-border-color: var(--brand-1); }

        .hero { background: linear-gradient(135deg, var(--brand-1), var(--brand-2)); color: #fff; border-radius: 1.25rem; padding: 2.5rem 1.5rem; box-shadow: 0 .5rem 1.5rem rgba(79, 70, 229, .35); }

        main h4 { font-weight: 600; }
        .table { background: var(--bs-body-bg); }
        .table thead th { font-size: .75rem; text-transform: uppercase; letter-spacing: .05em; color: var(--bs-secondary-color); }
        footer { color: var(--bs-secondary-color); }

        @media print {
            .app-navbar, footer, .no-print, .alert { display: none !important; }
            body { background: #fff !important; }
            .card { box-shadow: none !important; border: 1px solid #ccc !important; }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-xl navbar-dark app-navbar mb-4">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('home') }}"><i class="bi bi-building me-2"></i>Auditorium Booking</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            @if(auth()->check())
                {{-- Admin menu --}}
                <ul class="navbar-nav me-auto ms-xl-3 mb-2 mb-xl-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('bookings.index') }}"><i class="bi bi-calendar-event me-1"></i>Bookings</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('calendar') }}"><i class="bi bi-calendar3 me-1"></i>Calendar</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('payments.index') }}"><i class="bi bi-cash-coin me-1"></i>Payments</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('reports.index') }}"><i class="bi bi-bar-chart me-1"></i>Reports</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="bi bi-gear me-1"></i>Manage</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('customers.index') }}"><i class="bi bi-people me-2"></i>Customers</a></li>
                            <li><a class="dropdown-item" href="{{ route('auditoriums.index') }}"><i class="bi bi-building me-2"></i>Auditoriums</a></li>
                            <li><a class="dropdown-item" href="{{ route('event-types.index') }}"><i class="bi bi-tags me-2"></i>Event Types</a></li>
                        </ul>
                    </li>
                </ul>
                <span class="navbar-text text-white me-xl-3 mb-2 mb-xl-0"><i class="bi bi-shield-lock me-1"></i>Admin</span>
            @elseif(auth('customer')->check())
                {{-- Customer menu --}}
                <ul class="navbar-nav me-auto ms-xl-3 mb-2 mb-xl-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('portal.home') }}"><i class="bi bi-calendar-event me-1"></i>My Bookings</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('portal.auditoriums') }}"><i class="bi bi-building me-1"></i>Auditoriums</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('portal.availability') }}"><i class="bi bi-calendar-check me-1"></i>Availability</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('portal.calendar') }}"><i class="bi bi-calendar3 me-1"></i>Calendar</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('portal.bookings.create') }}"><i class="bi bi-plus-circle me-1"></i>Request Booking</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('portal.payments') }}"><i class="bi bi-cash-coin me-1"></i>My Payments</a></li>
                </ul>
                <a class="navbar-text text-white text-decoration-none me-xl-3 mb-2 mb-xl-0" href="{{ route('portal.profile') }}" title="My profile"><i class="bi bi-person-circle me-1"></i>{{ auth('customer')->user()->name }}</a>
            @else
                {{-- Visitor menu --}}
                <ul class="navbar-nav me-auto ms-xl-3 mb-2 mb-xl-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}"><i class="bi bi-building me-1"></i>Auditoriums</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('portal.availability') }}"><i class="bi bi-calendar-check me-1"></i>Check Availability</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('portal.calendar') }}"><i class="bi bi-calendar3 me-1"></i>Calendar</a></li>
                </ul>
                <ul class="navbar-nav me-xl-3 mb-2 mb-xl-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right me-1"></i>Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}"><i class="bi bi-person-plus me-1"></i>Register</a></li>
                </ul>
            @endif

            <div class="d-flex align-items-center gap-2">
                <button id="themeToggle" type="button" class="btn btn-sm btn-outline-light" title="Change theme">
                    <i class="bi bi-moon-stars-fill"></i>
                </button>
                @if(auth()->check() || auth('customer')->check())
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button class="btn btn-sm btn-light"><i class="bi bi-box-arrow-right me-1"></i>Logout</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</nav>

<main class="container flex-grow-1">
    @if(auth('customer')->check() && ! auth('customer')->user()->hasVerifiedEmail())
        <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span><i class="bi bi-envelope-exclamation me-1"></i>Your email is not verified yet. Please open the link we sent to your email.</span>
            <form action="{{ route('verification.send') }}" method="POST" class="m-0">
                @csrf
                <button class="btn btn-sm btn-warning">Send the link again</button>
            </form>
        </div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>

<footer class="text-center small py-4 mt-5">Auditorium Booking Management System</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Light / dark mode button (the choice is remembered in the browser)
    (function () {
        var html = document.documentElement;
        var btn = document.getElementById('themeToggle');
        var icon = btn.querySelector('i');
        function apply(theme) {
            html.setAttribute('data-bs-theme', theme);
            localStorage.setItem('theme', theme);
            icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
            btn.title = theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode';
        }
        apply(html.getAttribute('data-bs-theme'));
        // Always print in light colours
        var before;
        window.addEventListener('beforeprint', function () { before = html.getAttribute('data-bs-theme'); html.setAttribute('data-bs-theme', 'light'); });
        window.addEventListener('afterprint', function () { html.setAttribute('data-bs-theme', before); });
        btn.addEventListener('click', function () {
            apply(html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark');
        });
    })();
</script>
</body>
</html>
