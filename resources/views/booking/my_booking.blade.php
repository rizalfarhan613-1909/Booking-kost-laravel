@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">💳 Pemesanan Saya</h4>
            </div>
            <div class="card-body">

                @if ($bookings->isEmpty())
                    <div class="alert alert-info text-center">Belum ada pemesanan kamar.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>Kode Booking</th>
                                    <th>Nama Kamar</th>
                                    <th>Check-in</th>
                                    <th>Durasi</th>
                                    <th>Total Harga</th>
                                    <th>Status Booking</th>
                                    <th>Status Payment</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bookings as $b)
                                    <tr>
                                        <td>{{ $b->booking_code }}</td>
                                        <td>{{ $b->room->room_name ?? '-' }}</td>
                                        <td>{{ $b->check_in }}</td>
                                        <td>{{ $b->duration_months }} bulan</td>
                                        <td>Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>

                                        <td>
                                            <span
                                                class="badge
                      {{ match ($b->status) {
                          'pending' => 'bg-warning text-dark',
                          'confirmed' => 'bg-info text-dark',
                          'booked' => 'bg-secondary',
                          'completed' => 'bg-success',
                          'cancelled' => 'bg-danger',
                          default => 'bg-light text-dark',
                      } }}">
                                                {{ ucfirst($b->status) }}
                                            </span>
                                        </td>

                                        <td>
                                            <span
                                                class="badge {{ $b->payment_status == 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                                {{ $b->payment_status ?? 'unpaid' }}
                                            </span>
                                        </td>

                                        <td>
                                            @if (in_array($b->status, ['pending', 'confirmed']) && $b->payment_status !== 'paid')
                                                <a href="{{ route('payment.upload',$b->id) }}" class="btn btn-success btn-sm">💰 Bayar</a>
                                                <a href="{{ route('booking.cancel', $b->id) }}"
                                                    onclick="return confirm('Yakin ingin membatalkan?')"
                                                    class="btn btn-danger btn-sm">❌</a>
                                            @elseif ($b->status === 'cancelled')
                                                <span class="badge bg-secondary">Dibatalkan</span>
                                            @elseif ($b->payment_status === 'paid')
                                                <span class="badge bg-success">Sudah Dibayar</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        </div>
    </div>
@endsection
