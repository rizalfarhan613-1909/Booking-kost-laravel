@extends('layouts.admin')

@section('title', 'Daftar Kamar Kost')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@section('content')
<div class="container-fluid mt-4">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">🏠 Daftar Kamar Kost</h4>
            <a href="{{ route('admin.kamar.create') }}" class="btn btn-success btn-sm">
                + Tambah Kamar
            </a>
        </div>

        <div class="card-body bg-light">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nama Kamar</th>
                            <th>Fasilitas</th>
                            <th>Harga / Bulan</th>
                            <th>Status</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kamars as $kamar)
                            <tr>
                                <td>{{ $kamar->id }}</td>

                                <td><strong>{{ $kamar->room_name }}</strong></td>

                                <td>{{ $kamar->facilities }}</td>

                                <td class="fw-bold text-success">
                                    Rp {{ number_format($kamar->price_per_month, 0, ',', '.') }}
                                </td>

                                {{-- STATUS --}}
                                <td>
                                    @php
                                        $badgeClass = match($kamar->status) {
                                            'available' => 'bg-success',
                                            'booked' => 'bg-warning text-dark',
                                            'maintenance' => 'bg-danger',
                                            default => 'bg-secondary'
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">
                                        {{ ucfirst($kamar->status) }}
                                    </span>
                                </td>

                                {{-- FOTO --}}
                                <td>
                                    @if ($kamar->photo)
                                        <!-- Thumbnail -->
                                        <img 
                                            src="{{ asset('storage/kamar/' . $kamar->photo) }}" 
                                            width="80"
                                            class="rounded shadow-sm"
                                            style="cursor:pointer"
                                            data-bs-toggle="modal"
                                            data-bs-target="#fotoModal{{ $kamar->id }}"
                                        >

                                        <!-- Modal -->
                                        <div 
                                            class="modal fade" 
                                            id="fotoModal{{ $kamar->id }}" 
                                            tabindex="-1"
                                            aria-hidden="true"
                                        >
                                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                                <div class="modal-content border-0 bg-transparent">
                                                    <div class="modal-body text-center">
                                                        <img 
                                                            src="{{ asset('storage/kamar/' . $kamar->photo) }}" 
                                                            class="img-fluid rounded shadow-lg"
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                    </td>


                                {{-- AKSI --}}
                                <td>
                                    <a href="{{ route('admin.kamar.edit', $kamar->id) }}"
                                        class="btn btn-sm btn-warning me-1">✏️</a>

                                <form action="{{ route('admin.kamar.destroy', $kamar->id) }}" 
                                    method="POST" 
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        🗑
                                    </button>
                                </form>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">
                                    Belum ada data kamar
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
