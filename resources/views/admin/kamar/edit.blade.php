@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">✏️ Edit Data Kamar</h4>
        </div>

        <div class="card-body bg-light">
            <form 
                action="{{ route('admin.kamar.update', $kamar->id) }}" 
                method="POST" 
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')

                {{-- Nama Kamar --}}
                <div class="mb-3">
                    <label class="form-label">Nama Kamar</label>
                    <input 
                        type="text" 
                        name="room_name" 
                        class="form-control"
                        value="{{ old('room_name', $kamar->room_name) }}"
                        required
                    >
                </div>

                {{-- Fasilitas --}}
                <div class="mb-3">
                    <label class="form-label">Fasilitas</label>
                    <textarea 
                        name="facilities" 
                        class="form-control"
                        rows="3"
                        required
                    >{{ old('facilities', $kamar->facilities) }}</textarea>
                </div>

                {{-- Harga --}}
                <div class="mb-3">
                    <label class="form-label">Harga per Bulan (Rp)</label>
                    <input 
                        type="number" 
                        name="price_per_month" 
                        class="form-control"
                        value="{{ old('price_per_month', $kamar->price_per_month) }}"
                        required
                    >
                </div>

                {{-- Status --}}
                <div class="mb-3">
                    <label class="form-label">Status Kamar</label>
                    <select name="status" class="form-select" required>
                        <option value="available" {{ $kamar->status == 'available' ? 'selected' : '' }}>
                            Tersedia
                        </option>
                        <option value="booked" {{ $kamar->status == 'booked' ? 'selected' : '' }}>
                            Dihuni
                        </option>
                        <option value="maintenance" {{ $kamar->status == 'maintenance' ? 'selected' : '' }}>
                            Perbaikan
                        </option>
                    </select>
                </div>

                {{-- Foto --}}
                <div class="mb-3">
                    <label class="form-label">Foto Kamar (kosongkan jika tidak diubah)</label>
                    <input type="file" name="photo" class="form-control">

                    @if ($kamar->photo)
                        <div class="mt-2">
                            <img 
                                src="{{ asset('storage/kamar/' . $kamar->photo) }}" 
                                width="120" 
                                class="rounded shadow-sm"
                            >
                        </div>
                    @endif
                </div>

                {{-- Tombol --}}
                <div class="text-end">
                    <a href="{{ route('admin.kamar.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
