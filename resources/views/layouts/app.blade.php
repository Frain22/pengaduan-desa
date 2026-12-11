<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') - SuaraDesa</title>

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-app sticky-top">
    <div class="container">
        <a class="navbar-brand brand" href="{{ route('home') }}">
            <span class="brand-icon"><i class="bi bi-megaphone-fill"></i></span> SuaraDesa
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <i class="bi bi-list fs-2"></i>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto ms-lg-4 gap-lg-1">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('track') ? 'active' : '' }}" href="{{ route('track') }}">Lacak Pengaduan</a></li>

                @auth
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.complaints.*') ? 'active' : '' }}" href="{{ route('admin.complaints.index') }}">Kelola Pengaduan</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.history') ? 'active' : '' }}" href="{{ route('admin.history') }}">Riwayat</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">Kategori</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('complaints.index') || request()->routeIs('complaints.show') ? 'active' : '' }}" href="{{ route('complaints.index') }}">Pengaduan Saya</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('complaints.create') ? 'active' : '' }}" href="{{ route('complaints.create') }}">Buat Pengaduan</a></li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-2">
                @auth
                    <span class="text-muted small d-none d-lg-inline"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-outline-app btn-sm"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-app btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary-app btn-sm">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main>
    @if(session('success') || session('error'))
        <div class="container mt-4">
            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm rounded-4 d-flex align-items-center gap-2 alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill fs-5"></i> <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger border-0 shadow-sm rounded-4 d-flex align-items-center gap-2 alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i> <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
    @endif

    @yield('content')
</main>

<footer class="footer-app">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
        <div><i class="bi bi-megaphone-fill text-info"></i> <strong class="text-white">SuaraDesa</strong> &mdash; Sistem Pengaduan Masyarakat</div>
        <div>&copy; {{ date('Y') }} Pemerintah Desa. Dibuat dengan Laravel.</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
