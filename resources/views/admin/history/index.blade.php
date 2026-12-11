@extends('layouts.app')

@section('title', 'Riwayat Pengaduan')

@section('content')
<div class="container py-5">
    <div class="admin-header mb-4 fade-up d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h3 class="fw-bold mb-1">Riwayat Pengaduan</h3>
            <div class="opacity-75">Rekap pengaduan masyarakat bulan {{ $period->translatedFormat('F Y') }}.</div>
        </div>
        <form method="GET" class="d-flex align-items-center gap-2">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <a href="{{ route('admin.history', array_merge(request()->query(), ['month' => $previousPeriod->month, 'year' => $previousPeriod->year, 'page' => null])) }}"
                class="btn btn-primary-app px-3" aria-label="Bulan sebelumnya"><i class="bi bi-chevron-left"></i></a>
            <select name="month" class="form-select" aria-label="Pilih bulan" onchange="this.form.submit()">
                @foreach(range(1, 12) as $monthNumber)
                    <option value="{{ $monthNumber }}" {{ $month === $monthNumber ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::createFromDate($year, $monthNumber, 1)->translatedFormat('F') }} {{ $year }}
                    </option>
                @endforeach
            </select>
            <input type="hidden" name="year" value="{{ $year }}">
            <button type="submit" class="d-none">Pilih</button>
            <a href="{{ route('admin.history', array_merge(request()->query(), ['month' => $nextPeriod->month, 'year' => $nextPeriod->year, 'page' => null])) }}"
                class="btn btn-primary-app px-3" aria-label="Bulan berikutnya"><i class="bi bi-chevron-right"></i></a>
        </form>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card"><div class="stat-icon bg-soft-teal"><i class="bi bi-inbox-fill"></i></div>
                <div><div class="stat-number">{{ $stats['total'] }}</div><div class="stat-label">Total</div></div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card"><div class="stat-icon bg-soft-amber"><i class="bi bi-hourglass-split"></i></div>
                <div><div class="stat-number">{{ $stats['pending'] }}</div><div class="stat-label">Menunggu</div></div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card"><div class="stat-icon bg-soft-blue"><i class="bi bi-gear-wide-connected"></i></div>
                <div><div class="stat-number">{{ $stats['diproses'] }}</div><div class="stat-label">Diproses</div></div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card"><div class="stat-icon bg-soft-red"><i class="bi bi-patch-check-fill"></i></div>
                <div><div class="stat-number">{{ $stats['selesai'] }}</div><div class="stat-label">Selesai</div></div></div>
        </div>
    </div>

    <div class="card-app p-4 mb-4">
        <h6 class="fw-bold mb-4">Pengaduan per Bulan ({{ $year }})</h6>
        <div class="history-chart" role="img" aria-label="Grafik jumlah pengaduan per bulan tahun {{ $year }}">
            @foreach($chartMonths as $chartMonth)
                <div class="history-chart-column" title="{{ $chartMonth['count'] }} pengaduan">
                    <span class="history-chart-count">{{ $chartMonth['count'] ?: '' }}</span>
                    <div class="history-chart-bar {{ $chartMonth['count'] > 0 ? 'has-data' : '' }} {{ $month === $loop->iteration ? 'is-selected' : '' }}"
                        style="height: {{ $chartMonth['height'] }}%"></div>
                    <span class="history-chart-label">{{ $chartMonth['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card-app overflow-hidden">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 p-4 pb-3">
            <h6 class="fw-bold mb-0">Daftar Pengaduan — {{ $period->translatedFormat('F Y') }}</h6>
            <div class="d-flex flex-wrap gap-2">
                @foreach(['' => 'Semua', 'pending' => 'Menunggu', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'] as $status => $label)
                    <a href="{{ route('admin.history', array_filter(['month' => $month, 'year' => $year, 'status' => $status ?: null])) }}"
                        class="btn btn-sm {{ request('status', '') === $status ? 'btn-primary-app' : 'btn-outline-app' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-app">
                <thead>
                    <tr><th>Tiket</th><th>Tanggal</th><th>Judul</th><th>Kategori</th><th>Pelapor</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                @forelse($complaints as $item)
                    <tr>
                        <td><span class="ticket-code">{{ $item->ticket }}</span></td>
                        <td class="text-nowrap">{{ $item->created_at->translatedFormat('d M Y') }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($item->title, 38) }}</td>
                        <td>{{ $item->category->name }}</td>
                        <td>{{ $item->user->name }}</td>
                        <td><span class="status-badge {{ $item->status_class }}">{{ $item->status_label }}</span></td>
                        <td class="text-end"><a href="{{ route('admin.complaints.show', $item) }}" class="btn btn-sm btn-outline-app">Tinjau</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="empty-state"><i class="bi bi-inbox"></i><p class="mt-2 mb-0">Belum ada pengaduan pada bulan ini.</p></div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 p-3">
            <span class="small text-muted">
                @if($complaints->total() > 0)
                    {{ $complaints->firstItem() }}–{{ $complaints->lastItem() }} dari {{ $complaints->total() }} data
                @else
                    0 data
                @endif
            </span>
            {{ $complaints->links() }}
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .history-chart {
        display: flex;
        align-items: flex-end;
        justify-content: space-around;
        gap: .75rem;
        min-height: 220px;
        padding: 1.5rem .25rem .25rem;
        border-bottom: 1px solid #e2e8f0;
    }
    .history-chart-column {
        display: flex;
        flex: 1;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        height: 190px;
        min-width: 0;
        gap: .35rem;
    }
    .history-chart-count { color: var(--primary); font-size: .75rem; font-weight: 600; min-height: 1rem; }
    .history-chart-bar { width: min(100%, 44px); min-height: 0; border-radius: 7px 7px 0 0; background: #e2e8f0; transition: background .2s; }
    .history-chart-bar.has-data { background: rgba(15, 118, 110, .82); }
    .history-chart-column:hover .history-chart-bar.has-data { background: #14b8a6; }
    .history-chart-label { color: var(--muted); font-size: .78rem; }
    .history-chart-bar.is-selected.has-data { background: #14b8a6; }
    .history-chart-column:hover .history-chart-bar.is-selected.has-data { background: #0f766e; }
    @media (max-width: 575.98px) {
        .history-chart { gap: .25rem; }
        .history-chart-column { height: 160px; }
        .history-chart-label { font-size: .68rem; }
    }
</style>
@endpush
