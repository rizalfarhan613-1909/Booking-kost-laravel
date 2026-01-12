@extends('layouts.app')

@section('content')
<div class="container mt-5 mb-5">
  <div class="row">

    <div class="col-md-6">
      @if($kamar->photo)
        <img src="{{ asset('storage/kamar/'.$kamar->photo) }}"
             class="img-fluid rounded shadow">
      @else
        <img src="{{ asset('assets/no-image.png') }}"
             class="img-fluid rounded shadow">
      @endif
    </div>

    <div class="col-md-6">
      <h2>{{ $kamar->room_name }}</h2>
      <p class="text-muted">{{ $kamar->facilities }}</p>

      <h4 class="text-success mb-3">
        Rp {{ number_format($kamar->price_per_month,0,',','.') }} / bulan
      </h4>

      <span class="badge bg-info mb-3">
        Status: {{ ucfirst($kamar->status) }}
      </span>

      <div class="mt-4">
        @if($kamar->status == 'available')
          <a href="{{ route('booking.create',$kamar->id) }}"
             class="btn btn-primary btn-lg">Pesan Sekarang</a>
        @else
          <button class="btn btn-secondary btn-lg" disabled>
            Tidak Tersedia
          </button>
        @endif

        <a href="{{ route('home') }}"
           class="btn btn-outline-secondary btn-lg ms-2">Kembali</a>
      </div>
    </div>

  </div>
</div>
@endsection
