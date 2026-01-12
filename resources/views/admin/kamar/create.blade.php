{{-- resources/views/admin/kamar/create.blade.php --}}

@extends('layouts.admin')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">➕ Tambah Kamar Kost</h4>
        </div>

        <div class="card-body p-4">

            {{-- ALERT ERROR VALIDATION --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

           <form action="{{ route('admin.kamar.store') }}" method="POST" enctype="multipart/form-data">
            
                @csrf

                {{-- Kode Kamar --}}
                <div class="mb-3">
                    <label class="form-label">Kode Kamar</label>
                    <input 
                        type="text" 
                        name="room_code" 
                        class="form-control"
                        placeholder="KM001"
                        value="{{ old('room_code') }}"
                        required
                    >
                </div>

                {{-- Nama Kamar --}}
                <div class="mb-3">
                    <label class="form-label">Nama Kamar</label>
                    <input 
                        type="text" 
                        name="room_name" 
                        class="form-control"
                        placeholder="Kamar A1"
                        value="{{ old('room_name') }}"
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
                        placeholder="Kasur, Lemari, Meja, Kamar Mandi Dalam"
                    >{{ old('facilities') }}</textarea>
                </div>

                {{-- Harga --}}
                <div class="mb-3">
                    <label class="form-label">Harga per Bulan (Rp)</label>
                    <input 
                        type="number" 
                        name="price_per_month" 
                        class="form-control"
                        placeholder="1500000"
                        value="{{ old('price_per_month') }}"
                        required
                    >
                </div>

                {{-- Status --}}
                <div class="mb-3">
                    <label class="form-label">Status Kamar</label>
                    <select name="status" class="form-select" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="available">Tersedia</option>
                        <option value="booked">Dibooking</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>

                {{-- Upload Foto --}}
                <div class="mb-3">
                    <label class="form-label">Foto Kamar</label>
                    <input 
                        type="file" 
                        name="photo" 
                        class="form-control"
                        accept="image/*"
                        onchange="previewImage(event)"
                    >
                    <div class="mt-3">
                        <img 
                            id="preview" 
                            class="img-fluid rounded shadow-sm"
                            style="display:none; max-height:250px;"
                        >
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('admin.kamar.index') }}">Kembali</a>

                    <button type="submit" class="btn btn-success px-4">
                        💾 Simpan Kamar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Preview Foto --}}
<script>
function previewImage(event) {
    const img = document.getElementById('preview');
    img.src = URL.createObjectURL(event.target.files[0]);
    img.style.display = 'block';
}
</script>
@endsection
