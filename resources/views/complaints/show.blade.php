@extends('layouts.app')

@section('title', 'Detail Pengaduan')

@section('content')
<div class="container py-5" style="max-width: 860px;">
    <a href="{{ route('complaints.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Kembali</a>

    <div class="card-app p-4 p-md-5 mt-3 fade-up">
        <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
            <span class="ticket-code fs-6">{{ $complaint->ticket }}</span>
            <span class="status-badge {{ $complaint->status_class }}">{{ $complaint->status_label }}</span>
        </div>

        <h3 class="fw-bold">{{ $complaint->title }}</h3>
        <p class="text-muted small">
            <i class="bi {{ $complaint->category->icon }}"></i> {{ $complaint->category->name }} &bull;
            <i class="bi bi-geo-alt"></i> {{ $complaint->location }} &bull;
            <i class="bi bi-calendar3"></i> {{ $complaint->created_at->translatedFormat('d F Y, H:i') }}
        </p>

        @if($complaint->photo_url)
            <img src="{{ $complaint->photo_url }}" alt="Foto pengaduan" class="complaint-photo mb-3">
        @endif

        <p style="white-space: pre-line;">{{ $complaint->description }}</p>

        <hr class="my-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-chat-left-text"></i> Tanggapan Petugas</h5>

        @forelse($complaint->responses as $response)
            <div class="timeline">
                <div class="timeline-item">
                    <div class="small text-muted mb-1">{{ $response->user->name }} &bull; {{ $response->created_at->translatedFormat('d M Y, H:i') }}</div>
                    <div class="response-bubble">{{ $response->message }}</div>
                </div>
            </div>
        @empty
            <div class="empty-state py-3">
                <i class="bi bi-hourglass-split"></i>
                <p class="mb-0 mt-2">Belum ada tanggapan. Mohon menunggu, laporan Anda akan segera ditinjau.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
