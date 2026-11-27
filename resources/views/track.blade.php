@extends('layouts.app')

@section('title', 'Lacak Pengaduan')

@section('content')
<div class="container py-5" style="max-width: 760px;">
    <div class="text-center mb-4 fade-up">
        <div class="auth-icon"><i class="bi bi-search"></i></div>
        <h2 class="section-title">Lacak Pengaduan</h2>
        <p class="section-sub">Masukkan nomor tiket untuk melihat status laporan Anda.</p>
    </div>

    <form action="{{ route('track') }}" method="GET" class="track-box mx-auto mb-4" style="max-width: 600px;">
        <input type="text" name="ticket" value="{{ request('ticket') }}" class="form-control" placeholder="Contoh: ADU-20261011-AB12" required>
        <button class="btn btn-primary-app"><i class="bi bi-search"></i> Lacak</button>
    </form>

    @if($searched && ! $complaint)
        <div class="card-app p-4 empty-state">
            <i class="bi bi-emoji-frown"></i>
            <h5 class="mt-2">Tiket tidak ditemukan</h5>
            <p class="mb-0">Periksa kembali nomor tiket Anda.</p>
        </div>
    @endif

    @if($complaint)
        <div class="card-app p-4 fade-up">
            <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
                <span class="ticket-code">{{ $complaint->ticket }}</span>
                <span class="status-badge {{ $complaint->status_class }}">{{ $complaint->status_label }}</span>
            </div>
            <h4 class="fw-bold">{{ $complaint->title }}</h4>
            <p class="text-muted small">
                <i class="bi {{ $complaint->category->icon }}"></i> {{ $complaint->category->name }} &bull;
                <i class="bi bi-geo-alt"></i> {{ $complaint->location }} &bull;
                <i class="bi bi-calendar3"></i> {{ $complaint->created_at->translatedFormat('d F Y') }}
            </p>
            <p>{{ $complaint->description }}</p>

            <hr>
            <h6 class="fw-bold mb-3"><i class="bi bi-chat-left-text"></i> Tanggapan Petugas</h6>
            @forelse($complaint->responses as $response)
                <div class="response-bubble mb-2">
                    <div class="small text-muted mb-1">{{ $response->user->name }} &bull; {{ $response->created_at->diffForHumans() }}</div>
                    {{ $response->message }}
                </div>
            @empty
                <p class="text-muted small mb-0">Belum ada tanggapan. Laporan Anda sedang menunggu ditinjau.</p>
            @endforelse
        </div>
    @endif
</div>
@endsection
