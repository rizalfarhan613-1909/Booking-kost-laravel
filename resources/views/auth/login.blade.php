@extends('layouts.app')

@section('content')
    <div class="container mt-5" style="max-width: 400px;">
        <div class="card shadow-lg">
            <div class="card-body">
                <h4 class="text-center mb-4">🔑 Login Kost Pak Mono</h4>

                {{-- Error login --}}
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Validation error --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.process') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email/Username</label>
                        <input type="text" name="login" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
            <div class="text-center mt-3">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar</a>
            </div>
        </div>
    </div>
@endsection
