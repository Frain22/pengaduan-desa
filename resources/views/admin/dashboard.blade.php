@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container py-5">
    <div class="admin-header mb-4 fade-up">
        <h3 class="fw-bold mb-1">Dashboard Admin</h3>
        <div class="opacity-75">Ringkasan pengaduan masyarakat hari ini, {{ now()->translatedFormat('l, d F Y') }}.</div>
    </div>

    {{-- Kartu statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg">
            <div class="stat-card"><div class="stat-icon bg-soft-teal"><i class="bi bi-inbox-fill"></i></div>
                <div><div class="stat-number">{{ $stats['total'] }}</div><div class="stat-label">Total</div></div></div>
        </div>
        <div class="col-6 col-lg">
            <div class="stat-card"><div class="stat-icon bg-soft-amber"><i class="bi bi-hourglass-split"></i></div>
                <div><div class="stat-number">{{ $stats['pending'] }}</div><div class="stat-label">Menunggu</div></div></div>
        </div>
        <div class="col-6 col-lg">
            <div class="stat-card"><div class="stat-icon bg-soft-blue"><i class="bi bi-gear-wide-connected"></i></div>
                <div><div class="stat-number">{{ $stats['diproses'] }}</div><div class="stat-label">Diproses</div></div></div>
        </div>
        <div class="col-6 col-lg">
            <div class="stat-card"><div class="stat-icon bg-soft-red"><i class="bi bi-patch-check-fill"></i></div>
                <div><div class="stat-number">{{ $stats['selesai'] }}</div><div class="stat-label">Selesai</div></div></div>
        </div>
        <div class="col-12 col-lg">
            <div class="stat-card"><div class="stat-icon bg-soft-purple"><i class="bi bi-people-fill"></i></div>
                <div><div class="stat-number">{{ $stats['warga'] }}</div><div class="stat-label">Warga</div></div></div>
        </div>
    </div>

    {{-- Grafik --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-7">
            <div class="card-app p-4 h-100">
                <h6 class="fw-bold mb-3">Pengaduan 7 Hari Terakhir</h6>
                <canvas id="dailyChart" height="130"></canvas>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card-app p-4 h-100">
                <h6 class="fw-bold mb-3">Berdasarkan Kategori</h6>
                <canvas id="categoryChart" height="220"></canvas>
            </div>
        </div>
    </div>

    {{-- Pengaduan terbaru --}}
    <div class="card-app overflow-hidden">
        <div class="d-flex justify-content-between align-items-center p-4 pb-2">
            <h6 class="fw-bold mb-0">Pengaduan Terbaru</h6>
            <a href="{{ route('admin.complaints.index') }}" class="small text-decoration-none">Lihat semua <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="table-responsive">
            <table class="table table-app">
                <thead><tr><th>Tiket</th><th>Judul</th><th>Pelapor</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @forelse($latest as $item)
                    <tr>
                        <td><span class="ticket-code">{{ $item->ticket }}</span></td>
                        <td>{{ \Illuminate\Support\Str::limit($item->title, 40) }}</td>
                        <td>{{ $item->user->name }}</td>
                        <td><span class="status-badge {{ $item->status_class }}">{{ $item->status_label }}</span></td>
                        <td class="text-end"><a href="{{ route('admin.complaints.show', $item) }}" class="btn btn-sm btn-outline-app">Tinjau</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pengaduan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('dailyChart'), {
        type: 'line',
        data: {
            labels: @json($chartDaily['labels']),
            datasets: [{
                label: 'Pengaduan',
                data: @json($chartDaily['data']),
                borderColor: '#0f766e',
                backgroundColor: 'rgba(20,184,166,.15)',
                fill: true, tension: .4, borderWidth: 3, pointRadius: 4,
            }]
        },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });

    new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: {
            labels: @json($chartCategory['labels']),
            datasets: [{
                data: @json($chartCategory['data']),
                backgroundColor: ['#0f766e', '#f59e0b', '#3b82f6', '#ef4444', '#8b5cf6', '#64748b'],
                borderWidth: 0,
            }]
        },
        options: { plugins: { legend: { position: 'bottom' } }, cutout: '62%' }
    });
</script>
@endpush
