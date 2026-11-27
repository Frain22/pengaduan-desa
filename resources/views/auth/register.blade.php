@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div class="container auth-wrap">
    <div class="card-app auth-card fade-up" style="max-width: 540px;">
        <div class="text-center mb-4">
            <div class="auth-icon"><i class="bi bi-person-plus-fill"></i></div>
            <h3 class="fw-bold mb-1">Buat Akun Warga</h3>
            <p class="text-muted">Daftar gratis dan mulai laporkan masalah di desa Anda.</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">No. HP <span class="text-muted fw-normal">(opsional)</span></label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Alamat <span class="text-muted fw-normal">(opsional)</span></label>
                    <input type="text" name="address" value="{{ old('address') }}" class="form-control" placeholder="RT/RW, Dusun">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
            </div>
            <button class="btn btn-primary-app w-100">Daftar</button>
        </form>

        <p class="text-center mt-4 mb-0 small">Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Masuk</a>        </p>
    </div>
</div>
@endsection
