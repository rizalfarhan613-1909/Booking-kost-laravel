@extends('layouts.admin')

@section('content')
<div class="container mt-5">
  <h3>✏️ Edit Status Pemesanan</h3>

  <form action="{{ route('admin.booking.update',$booking->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label class="form-label">Kode Pemesanan</label>
      <input type="text" class="form-control" value="{{ $booking->booking_code }}" readonly>
    </div>

    <div class="mb-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select" required>
        <option value="pending" {{ $booking->status=='pending'?'selected':'' }}>Pending</option>
        <option value="confirmed" {{ $booking->status=='confirmed'?'selected':'' }}>Confirmed</option>
        <option value="cancelled" {{ $booking->status=='cancelled'?'selected':'' }}>Cancelled</option>
        <option value="completed" {{ $booking->status=='completed'?'selected':'' }}>Completed</option>
      </select>
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('admin.booking.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
@endsection
