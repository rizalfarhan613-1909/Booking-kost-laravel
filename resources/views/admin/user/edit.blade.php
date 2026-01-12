@extends('layouts.admin')

@section('title','Edit User')

@section('content')
<div class="container mt-5" style="max-width:600px">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-dark text-white text-center">
            <h4>✏️ Edit Data Pengguna</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.user.update',$user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="full_name" class="form-control"
                        value="{{ $user->full_name }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                        value="{{ $user->email }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control"
                        value="{{ $user->username }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" name="phone" class="form-control"
                        value="{{ $user->phone }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select">
                        <option value="user" {{ $user->role=='user'?'selected':'' }}>User</option>
                        <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
                    </select>
                </div>

                <div class="text-center">
                    <button class="btn btn-success px-4">💾 Simpan</button>
                    <a href="{{ route('admin.user.index') }}" class="btn btn-secondary px-4">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
