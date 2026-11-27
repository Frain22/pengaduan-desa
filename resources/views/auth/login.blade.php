@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="container auth-wrap">
    <div class="card-app auth-card fade-up">
        <div class="text-center mb-4">
            <div class="auth-icon"><i class="bi bi-box-arrow-in-right"></i></div>
            <h3 class="fw-bold mb-1">Selamat Datang</h3>
            <p class="text-muted">Masuk untuk membuat & memantau pengaduan.</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required autofocus>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••" required>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small" for="remember">Ingat saya</label>
            </div>
            <button class="btn btn-primary-app w-100">Masuk</button>
        </form>

        <p class="text-center mt-4 mb-0 small">Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Daftar sekarang</a></p>

        <div class="mt-4 p-3 rounded-3 bg-light small text-muted">
            <strong>Akun demo:</strong><br>
            Admin: admin@desa.test / password<br>
            Warga: warga@desa.test / password
        </div>
    </div>
</div>
@endsection
