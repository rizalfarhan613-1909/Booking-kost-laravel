@extends('layouts.app')

@section('content')
    <div class="container mt-5" style="max-width:500px;">
        <div class="card shadow">
            <div class="card-body">
                <h4 class="text-center mb-4">📝 Registrasi Akun</h4>

                <form method="POST" action="{{ route('register.process') }}">
                    @csrf

                    <div class="mb-3">
                        <input type="text" name="full_name" class="form-control" placeholder="Nama Lengkap" required>
                    </div>

                    <div class="mb-3">
                        <input type="text" name="username" class="form-control" placeholder="Username" required>
                    </div>

                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>

                    <div class="mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Daftar</button>

                    <div class="text-center mt-3">
                        Sudah punya akun? <a href="{{ route('login') }}">Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
