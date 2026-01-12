@extends('layouts.app')

@section('content')
    <div class="container mt-5" style="max-width:600px">

        <div class="card shadow-lg">
            <div class="card-body">

                <h3 class="text-center mb-4">📝 Form Pemesanan Kost</h3>

                <form method="POST" action="{{ route('booking.store') }}">
                    @csrf

                    <input type="hidden" name="room_id" value="{{ $kamar->id }}">

                    <div class="mb-3">
                        <label>Nama Kamar</label>
                        <input type="text" class="form-control" value="{{ $kamar->room_name }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label>Tanggal Masuk</label>
                        <input type="date" name="check_in" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Durasi (bulan)</label>
                        <input type="number" id="duration" name="duration_months" min="1" value="1"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Catatan</label>
                        <textarea name="notes" class="form-control" placeholder="Contoh: Mau sewa 2 kamar sekaligus..."></textarea>
                    </div>

                    <div class="alert alert-info">
                        Harga per bulan:
                        <strong>Rp {{ number_format($kamar->price_per_month, 0, ',', '.') }}</strong>
                    </div>

                    <div class="mb-3">
                        <label>Total Harga</label>
                        <input type="text" id="total" class="form-control fw-bold text-success" readonly>
                    </div>

                    <button class="btn btn-success w-100">Kirim Pemesanan</button>

                </form>

            </div>
        </div>
    </div>

    <script>
        function hitung() {
            let harga = {{ $kamar->price_per_month }};
            let durasi = document.getElementById('duration').value;
            document.getElementById('total').value =
                'Rp ' + (harga * durasi).toLocaleString('id-ID');
        }
        document.getElementById('duration').addEventListener('input', hitung);
        hitung();
    </script>
@endsection
