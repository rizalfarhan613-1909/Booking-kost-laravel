@extends('layouts.admin')

@section('title','Daftar User')

@section('content')
<div class="container mt-5">
    <h3 class="mb-4">👥 Daftar Pengguna Sistem</h3>

    <div class="table-responsive">
        <table class="table table-striped table-bordered shadow">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Nama Lengkap</th>
                    <th>No. Telepon</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td class="text-center">{{ $user->id }}</td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->full_name }}</td>
                    <td>{{ $u->phone ?? '-' }}</td>
                    <td>{{ $user->email }}</td>
                    <td class="text-center">
                        <span class="badge bg-info">{{ $user->role }}</span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('admin.user.edit',$user->id) }}" 
                           class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('admin.user.destroy',$user->id) }}" 
                              method="POST" 
                              class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach

                @if($users->count()==0)
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        Belum ada user terdaftar
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
