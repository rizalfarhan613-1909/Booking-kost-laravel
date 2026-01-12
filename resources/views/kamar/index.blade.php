@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h3 class="text-center mb-4">🏠 Daftar Kamar Kost Tersedia</h3>

        <div class="row">

            @forelse($rooms as $room)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">

                        {{-- Foto --}}
                        @if ($room->photo)
                            <img src="{{ asset('storage/kamar/' . $room->photo) }}" class="card-img-top"
                                style="height:180px; object-fit:cover;">
                        @else
                            <img src="{{ asset('assets/no-image.png') }}" class="card-img-top">
                        @endif

                        <div class="card-body">
                            <h5 class="card-title">{{ $room->room_name }}</h5>
                            <p class="card-text text-muted">{{ $room->facilities }}</p>
                            <p class="fw-bold text-success">
                                Harga: Rp {{ number_format($room->price_per_month, 0, ',', '.') }}/bulan
                            </p>

                            {{-- Badge status --}}
                            @php
                                $badge = match ($room->status) {
                                    'available' => 'bg-success',
                                    'booked' => 'bg-secondary',
                                    'maintenance' => 'bg-danger',
                                    default => 'bg-dark',
                                };

                                $label = match ($room->status) {
                                    'available' => 'Tersedia',
                                    'booked' => 'Sudah Dihuni',
                                    'maintenance' => 'Perbaikan',
                                    default => 'Tidak Diketahui',
                                };
                            @endphp

                            <span class="badge {{ $badge }}">{{ $label }}</span>
                        </div>

                        <div class="card-footer text-center">
                            @if (Auth::check() && Auth::user()->role == 'user')
                                <a href="{{ route('booking.create', $room->id) }}" class="btn btn-success">Pesan</a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-outline-primary">Login untuk pesan</a>
                                <button class="btn btn-secondary btn-sm" disabled>Tidak Tersedia</button>
                            @endif
                        </div>

                    </div>
                </div>
            @empty
                <p class="text-center text-muted">Belum ada kamar tersedia.</p>
            @endforelse

        </div>
    </div>
@endsection
