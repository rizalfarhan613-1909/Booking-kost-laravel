@extends('layouts.app')

@section('content')
    <div class="container mt-4" style="max-width:700px">

        <div class="card">
            <div class="card-body">

                <h4>Upload Bukti Pembayaran</h4>

                @if ($bookings->isEmpty())
                    <div class="alert alert-info">
                        Tidak ada booking yang perlu dibayar.
                    </div>
                @else
                    <form method="POST" action="{{ route('payment.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label>Pilih Booking</label>
                            <select name="booking_id" class="form-select" required>
                                <option value="">-- pilih --</option>
                                @foreach ($bookings as $b)
                                    <option value="{{ $b->id }}">
                                        {{ $b->booking_code }} —
                                        Rp {{ number_format($b->total_price, 0, ',', '.') }}
                                        ({{ $b->status }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Jumlah (Rp)</label>
                            <input type="number" name="amount" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Metode Pembayaran</label>
                            <select name="method" class="form-select" required>
                                <option value="transfer">Transfer</option>
                                <option value="cash">Tunai</option>
                                <option value="e-wallet">E-Wallet</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Upload Bukti</label>
                            <input type="file" name="receipt" accept="image/*" class="form-control">
                        </div>

                        <button class="btn btn-success w-100">Kirim Pembayaran</button>

                    </form>
                @endif

            </div>
        </div>
    </div>
@endsection
