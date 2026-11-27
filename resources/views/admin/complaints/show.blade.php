@extends('layouts.app')

@section('title', 'Tinjau Pengaduan')

@section('content')
<div class="container py-5">
    <a href="{{ route('admin.complaints.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Kembali ke daftar</a>

    <div class="row g-4 mt-1">
        {{-- Detail --}}
        <div class="col-lg-7">
            <div class="card-app p-4 p-md-5 fade-up">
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

                <hr>
                <div class="small text-muted">
                    <strong>Pelapor:</strong> {{ $complaint->user->name }} ({{ $complaint->user->email }})<br>
                    @if($complaint->user->phone)<strong>No. HP:</strong> {{ $complaint->user->phone }}<br>@endif
                    @if($complaint->user->address)<strong>Alamat:</strong> {{ $complaint->user->address }}@endif
                </div>
            </div>
        </div>

        {{-- Aksi admin --}}
        <div class="col-lg-5">
            <div class="card-app p-4 mb-3">
                <h6 class="fw-bold mb-3"><i class="bi bi-sliders"></i> Tindak Lanjut</h6>
                <form method="POST" action="{{ route('admin.complaints.update', $complaint) }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Ubah Status</label>
                        <select name="status" class="form-select">
                            @foreach(\App\Models\Complaint::STATUSES as $key => $label)
                                <option value="{{ $key }}" {{ $complaint->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggapan untuk Warga</label>
                        <textarea name="message" rows="4" class="form-control" placeholder="Tulis tanggapan (opsional)..."></textarea>
                    </div>
                    <button class="btn btn-primary-app w-100"><i class="bi bi-check2-circle"></i> Simpan Perubahan</button>
                </form>
            </div>

            <div class="card-app p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-clock-history"></i> Riwayat Tanggapan</h6>
                @forelse($complaint->responses as $response)
                    <div class="response-bubble mb-2">
                        <div class="small text-muted mb-1">{{ $response->user->name }} &bull; {{ $response->created_at->diffForHumans() }}</div>
                        {{ $response->message }}
                    </div>
                @empty
                    <p class="text-muted small mb-0">Belum ada tanggapan.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
