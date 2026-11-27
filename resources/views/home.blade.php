@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
{{-- HERO --}}
<section class="hero">
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-7 fade-up">
                <span class="hero-badge"><i class="bi bi-stars"></i> Layanan Pengaduan Online 24 Jam</span>
                <h1>Suara Anda, <br>Perubahan untuk Desa Kita.</h1>
                <p class="lead mt-3 mb-4">Laporkan jalan rusak, lampu mati, sampah, hingga masalah lingkungan. Pantau perkembangannya secara transparan sampai tuntas.</p>

                <div class="d-flex flex-wrap gap-2 mb-4">
                    <a href="{{ auth()->check() ? route('complaints.create') : route('register') }}" class="btn btn-warning fw-semibold rounded-3 px-4 py-2">
                        <i class="bi bi-pencil-square"></i> Buat Pengaduan
                    </a>
                    <a href="#cara-kerja" class="btn btn-outline-light rounded-3 px-4 py-2">Cara Kerja</a>
                </div>

                <form action="{{ route('track') }}" method="GET" class="track-box">
                    <input type="text" name="ticket" class="form-control" placeholder="Masukkan nomor tiket, mis. ADU-20261011-AB12">
                    <button class="btn btn-primary-app"><i class="bi bi-search"></i> Lacak</button>
                </form>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-center fade-up delay-2">
                <i class="bi bi-buildings" style="font-size: 12rem; opacity: .85;"></i>
            </div>
        </div>
    </div>
</section>

{{-- STATISTIK --}}
<section class="stats-wrap">
    <div class="container">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon bg-soft-teal"><i class="bi bi-inbox-fill"></i></div>
                    <div><div class="stat-number">{{ $stats['total'] }}</div><div class="stat-label">Total Pengaduan</div></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon bg-soft-blue"><i class="bi bi-gear-wide-connected"></i></div>
                    <div><div class="stat-number">{{ $stats['diproses'] }}</div><div class="stat-label">Sedang Diproses</div></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon bg-soft-amber"><i class="bi bi-patch-check-fill"></i></div>
                    <div><div class="stat-number">{{ $stats['selesai'] }}</div><div class="stat-label">Telah Selesai</div></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- KATEGORI --}}
<section class="container mt-5 pt-4">
    <div class="text-center mb-4">
        <h2 class="section-title">Apa yang Ingin Anda Laporkan?</h2>
        <p class="section-sub">Pilih kategori yang sesuai agar laporan cepat ditangani.</p>
    </div>
    <div class="row g-3">
        @foreach($categories as $cat)
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ auth()->check() ? route('complaints.create', ['category' => $cat->id]) : route('login') }}" class="text-decoration-none text-reset">
                    <div class="category-card">
                        <i class="bi {{ $cat->icon }}"></i>
                        <div class="fw-semibold mt-2 small">{{ $cat->name }}</div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</section>

{{-- CARA KERJA --}}
<section class="container mt-5 pt-4" id="cara-kerja">
    <div class="text-center mb-4">
        <h2 class="section-title">Cara Kerja</h2>
        <p class="section-sub">Hanya 4 langkah mudah.</p>
    </div>
    <div class="row g-4">
        @foreach([
            ['Daftar & Masuk', 'Buat akun warga dengan email Anda.'],
            ['Tulis Pengaduan', 'Isi judul, lokasi, uraian, dan lampirkan foto.'],
            ['Diverifikasi Admin', 'Petugas desa meninjau dan menindaklanjuti.'],
            ['Pantau Hasilnya', 'Lihat status & tanggapan sampai selesai.'],
        ] as $i => $step)
            <div class="col-md-6 col-lg-3">
                <div class="step-card">
                    <div class="step-number">{{ $i + 1 }}</div>
                    <h6 class="fw-bold">{{ $step[0] }}</h6>
                    <p class="text-muted small mb-0">{{ $step[1] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- PENGADUAN TERBARU --}}
<section class="container mt-5 pt-4">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h2 class="section-title mb-1">Pengaduan Terbaru</h2>
            <p class="section-sub mb-0">Transparansi laporan warga.</p>
        </div>
    </div>
    <div class="row g-3">
        @forelse($latest as $item)
            <div class="col-md-6 col-lg-4">
                <div class="complaint-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="status-badge {{ $item->status_class }}">{{ $item->status_label }}</span>
                        <span class="text-muted small">{{ $item->created_at->diffForHumans() }}</span>
                    </div>
                    <h6>{{ $item->title }}</h6>
                    <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> {{ $item->location }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small"><i class="bi {{ $item->category->icon }}"></i> {{ $item->category->name }}</span>
                        <span class="ticket-code">{{ $item->ticket }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="empty-state"><i class="bi bi-inbox"></i><p class="mt-2">Belum ada pengaduan.</p></div></div>
        @endforelse
    </div>
</section>
@endsection
