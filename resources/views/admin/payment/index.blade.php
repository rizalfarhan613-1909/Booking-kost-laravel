@extends('layouts.admin')

@section('content')
<div class="container mt-4">
  <div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
      <h4 class="mb-0">💳 Verifikasi Pembayaran</h4>
    </div>
    <div class="card-body">

      @if ($payments->isEmpty())
        <div class="alert alert-info text-center">Belum ada pembayaran masuk.</div>
      @else
        <div class="table-responsive">
          <table class="table table-hover align-middle text-center">
            <thead class="table-dark">
              <tr>
                <th>Kode Booking</th>
                <th>Nama User</th>
                <th>Jumlah</th>
                <th>Metode</th>
                <th>Status</th>
                <th>Bukti</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($payments as $p)
                <tr>
                  <td>{{ $p->booking->booking_code }}</td>
                  <td>{{ $p->booking->user->full_name }}</td>
                  <td>Rp {{ number_format($p->amount,0,',','.') }}</td>
                  <td>{{ ucfirst($p->method) }}</td>
                  <td>
                    <span class="badge 
                      {{ match($p->status){
                        'unpaid'=>'bg-warning text-dark',
                        'paid'=>'bg-success',
                        'refunded'=>'bg-danger',
                        default=>'bg-secondary'
                      } }}">
                      {{ ucfirst($p->status) }}
                    </span>
                  </td>
                  <td>
                    @if($p->receipt)
                      <a href="{{ asset('storage/'.$p->receipt) }}" target="_blank" class="btn btn-sm btn-primary">Lihat Bukti</a>
                    @else
                      <span class="text-muted">Tidak ada</span>
                    @endif
                  </td>
                  <td>
                    @if ($p->status === 'unpaid')
                      <a href="{{ route('admin.payment.verify',[$p->id,'approve']) }}" class="btn btn-sm btn-success">✔️ Setujui</a>
                      <a href="{{ route('admin.payment.verify',[$p->id,'reject']) }}" class="btn btn-sm btn-danger">❌ Tolak</a>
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
