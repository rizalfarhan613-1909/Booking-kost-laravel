@extends('layouts.admin')

@section('content')
<div class="container-fluid mt-4">
  <div class="card shadow-lg border-0">

    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
      <h4 class="mb-0">📦 Daftar Pemesanan Kost</h4>
    </div>

    <div class="card-body bg-light">
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Kode</th>
              <th>Nama Penyewa</th>
              <th>Kamar</th>
              <th>Check-In</th>
              <th>Check-Out</th>
              <th>Total</th>
              <th>Status Booking</th>
              <th>Status Pembayaran</th>
              <th>Aksi</th>
            </tr>
          </thead>

          <tbody>
            @forelse($bookings as $b)
            <tr>
              <td>{{ $b->id }}</td>
              <td>{{ $b->booking_code }}</td>
              <td>{{ $b->user->full_name ?? '-' }}</td>
              <td>{{ $b->room->room_name ?? '-' }}</td>
              <td>{{ $b->check_in }}</td>
              <td>{{ $b->check_out }}</td>
              <td>Rp {{ number_format($b->total_price,0,',','.') }}</td>

              {{-- Status Booking --}}
              <td>
                @php
                  $badge = match($b->status){
                    'pending'=>'bg-warning text-dark',
                    'confirmed'=>'bg-primary',
                    'completed'=>'bg-success',
                    'cancelled'=>'bg-danger',
                    default=>'bg-secondary'
                  };
                @endphp
                <span class="badge {{ $badge }}">{{ ucfirst($b->status) }}</span>
              </td>

              {{-- Status Pembayaran --}}
              <td>
                @php
                  $pay = $b->payment?->status ?? 'unpaid';
                  $pbadge = match($pay){
                    'paid'=>'bg-success',
                    'unpaid'=>'bg-warning text-dark',
                    'refunded'=>'bg-secondary',
                    default=>'bg-light text-dark'
                  };
                @endphp
                <span class="badge {{ $pbadge }}">{{ ucfirst($pay) }}</span>
              </td>

              <td>
                <a href="{{ route('admin.booking.edit',$b->id) }}" class="btn btn-sm btn-info">✏️</a>

                <form action="{{ route('admin.booking.destroy',$b->id) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Yakin hapus booking ini?')">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-danger">🗑️</button>
                </form>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="10" class="text-center text-muted">
                Data booking belum tersedia
              </td>
            </tr>
            @endforelse
          </tbody>

        </table>
      </div>
    </div>

  </div>
</div>
@endsection
