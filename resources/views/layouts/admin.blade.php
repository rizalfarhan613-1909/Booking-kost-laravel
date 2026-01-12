<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Kost Booking</title>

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

    {{-- SIDEBAR --}}
<div class="sidebar p-3 position-fixed">
    <h4 class="text-white text-center mb-4">
        🏠 Kost Admin
    </h4>

    <ul class="nav flex-column gap-1">
        {{-- DASHBOARD --}}
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" 
               class="nav-link px-3 {{ request()->is('admin') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>

        {{-- KAMAR --}}
        <li class="nav-item">
            <a href="{{ route('admin.kamar.index') }}" 
               class="nav-link px-3 {{ request()->is('admin/kamar*') ? 'active' : '' }}">
                <i class="bi bi-door-open me-2"></i> Kamar
            </a>
        </li>

        {{-- BOOKING (Ikon diubah ke Kalender) --}}
        <li class="nav-item">
            <a href="{{ route('admin.booking.index') }}" 
               class="nav-link px-3 {{ request()->is('admin/booking*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check me-2"></i> Booking
            </a>
        </li>

        {{-- PAYMENT (Ikon diubah ke Kartu/Uang) --}}
        <li class="nav-item">
            <a href="{{ route('admin.payment.index') }}" 
               class="nav-link px-3 {{ request()->is('admin/payment*') ? 'active' : '' }}">
                <i class="bi bi-credit-card me-2"></i> Payment
            </a>
        </li>

        {{-- USERS --}}
        <li class="nav-item">
            <a href="{{ route('admin.user.index') }}" 
            class="nav-link px-3 {{ request()->is('admin/user*') ? 'active' : '' }}">
                <i class="bi bi-people me-2"></i> Users
            </a>
        </li>

        <hr class="text-secondary">

        {{-- LOGOUT --}}
        <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-link nav-link px-3 text-start">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </button>
            </form>
        </li>
    </ul>
</div>
    {{-- CONTENT --}}
    <div class="content w-100">
        @yield('content')
    </div>

</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
