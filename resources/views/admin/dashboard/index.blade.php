@extends('layouts.admin')

@section('content')
<div class="container-fluid mt-4">

    <h2 class="mb-4">📊 Dashboard Admin</h2>

    {{-- Statistik --}}
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body text-center">
                    <h3>{{ $totalKamar }}</h3>
                    <p>Total Kamar</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white shadow-sm">
                <div class="card-body text-center">
                    <h3>{{ $totalUser }}</h3>
                    <p>Total Pengguna</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-dark shadow-sm">
                <div class="card-body text-center">
                    <h3>{{ $totalBooking }}</h3>
                    <p>Total Pemesanan</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-danger text-white shadow-sm">
                <div class="card-body text-center">
                    <h3>{{ $totalPending }}</h3>
                    <p>Menunggu Konfirmasi</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Aktivitas Terbaru --}}
    <div class="mt-5">
        <h4>📅 Aktivitas Terbaru</h4>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Kode Booking</th>
                        <th>Penyewa</th>
                        <th>Kamar</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentBookings as $booking)
                        <tr>
                            <td>{{ $booking->booking_code }}</td>
                            <td>{{ $booking->user->full_name ?? '-' }}</td>
                            <td>{{ $booking->room->room_name ?? '-' }}</td>
                            <td>
                                <span class="badge bg-{{ 
                                    $booking->status === 'pending' ? 'warning' : 
                                    ($booking->status === 'confirmed' ? 'success' : 'secondary') 
                                }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($booking->created_at)->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Belum ada aktivitas
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
