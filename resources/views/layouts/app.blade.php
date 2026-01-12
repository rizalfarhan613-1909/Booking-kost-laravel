<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kost Booking</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #62b9db;
        }
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #1f2650;
        }
        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
        }
        .sidebar a.active,
        .sidebar a:hover {
            background: #343a40;
            color: #fff;
        }
        .content {
            margin-left: 250px;
            padding: 20px;
        }
    </style>
</head>
<body>

<div class="d-flex">

{{-- SIDEBAR USER --}}
<div class="sidebar p-3 position-fixed">
    <h4 class="text-white text-center mb-4">
        🏠 Kost Booking
    </h4>

    <ul class="nav flex-column gap-1">

        {{-- KAMAR --}}
        <li class="nav-item">
            <a href="{{ route('home') }}"
               class="nav-link px-3 {{ request()->is('/') ? 'active' : '' }}">
                <i class="bi bi-door-open me-2"></i> Kamar
            </a>
        </li>

        {{-- MY BOOKING --}}
        @auth
        <li class="nav-item">
            <a href="{{ route('my.booking') }}"
               class="nav-link px-3 {{ request()->is('my-booking*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check me-2"></i> My Booking
            </a>
        </li>
        @endauth

        <hr class="text-secondary">

        {{-- LOGIN / LOGOUT --}}
        @guest
        <li class="nav-item">
            <a href="{{ route('login') }}" class="nav-link px-3">
                <i class="bi bi-box-arrow-in-right me-2"></i> Login
            </a>
        </li>
        @else
        <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-link nav-link px-3 text-start">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </button>
            </form>
        </li>
        @endguest

    </ul>
</div>

{{-- CONTENT --}}
<div class="content w-100">
    @yield('content')
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
