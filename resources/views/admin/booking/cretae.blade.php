@extends('layouts.admin')

@section('content')
<div class="container mt-5">
    <h3 class="mb-4">➕ Tambah Pemesanan Baru</h3>

    <form action="{{ route('admin.booking.store') }}" method="POST" class="shadow p-4 rounded bg-light">
        @csrf

        <div class="mb-3">
            <label class="form-label">Kode Pemesanan</label>
            <input type="text" name="booking_code" class="form-control"
                   value="BK-{{ date('Ymd-His') }}" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">ID User</label>
            <input type="number" name="user_id" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">ID Kamar</label>
            <input type="number" name="room_id" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Masuk</label>
            <input type="date" name="check_in" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Keluar</label>
            <input type="date" name="check_out" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Durasi (bulan)</label>
            <input type="number" name="duration_months" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Total Harga</label>
            <input type="number" name="total_price" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="pending">Pending</option>
                <option value="confirmed">Confirmed</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Simpan Pemesanan</button>
        <a href="{{ route('admin.booking.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
