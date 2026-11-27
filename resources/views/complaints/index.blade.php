@extends('layouts.app')

@section('title', 'Pengaduan Saya')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="section-title mb-1">Pengaduan Saya</h2>
            <p class="section-sub mb-0">Pantau status semua laporan yang pernah Anda kirim.</p>
        </div>
        <a href="{{ route('complaints.create') }}" class="btn btn-primary-app"><i class="bi bi-plus-lg"></i> Buat Pengaduan</a>
    </div>

    {{-- Filter status --}}
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('complaints.index') }}" class="btn btn-sm {{ ! request('status') ? 'btn-primary-app' : 'btn-outline-app' }}">Semua ({{ $counts->sum() }})</a>
        @foreach(\App\Models\Complaint::STATUSES as $key => $label)
            <a href="{{ route('complaints.index', ['status' => $key]) }}" class="btn btn-sm {{ request('status') === $key ? 'btn-primary-app' : 'btn-outline-app' }}">
                {{ $label }} ({{ $counts[$key] ?? 0 }})
            </a>
        @endforeach
    </div>

    <div class="row g-3">
        @forelse($complaints as $item)
            <div class="col-md-6">
                <a href="{{ route('complaints.show', $item) }}" class="text-decoration-none text-reset">
                    <div class="complaint-card">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="status-badge {{ $item->status_class }}">{{ $item->status_label }}</span>
                            <span class="text-muted small">{{ $item->created_at->translatedFormat('d M Y') }}</span>
                        </div>
                        <h6>{{ $item->title }}</h6>
                        <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> {{ $item->location }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="small"><i class="bi {{ $item->category->icon }}"></i> {{ $item->category->name }}</span>
                            <span class="ticket-code">{{ $item->ticket }}</span>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <div class="card-app empty-state">
                    <i class="bi bi-inbox"></i>
                    <h5 class="mt-2">Belum ada pengaduan</h5>
                    <a href="{{ route('complaints.create') }}" class="btn btn-primary-app mt-2">Buat pengaduan pertama</a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $complaints->links() }}</div>
</div>
@endsection
