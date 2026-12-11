@extends('layouts.app')

@section('title', 'Kelola Pengaduan')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <h2 class="section-title mb-1">Kelola Pengaduan</h2>
        <p class="section-sub mb-0">Cari, saring, dan tindak lanjuti laporan warga.</p>
    </div>

    {{-- Filter --}}
    <form method="GET" class="card-app p-3 mb-4">
        <div class="row g-2">
            <div class="col-md-5">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul, tiket, atau lokasi...">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach(\App\Models\Complaint::STATUSES as $key => $label)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="category" class="form-select">
                    <option value="">Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary-app flex-fill"><i class="bi bi-funnel"></i></button>
                <a href="{{ route('admin.complaints.index') }}" class="btn btn-outline-app"><i class="bi bi-x-lg"></i></a>
            </div>
        </div>
    </form>

    <div class="card-app overflow-hidden">
        <div class="table-responsive">
            <table class="table table-app">
                <thead>
                    <tr><th>Foto</th><th>Tiket</th><th>Judul</th><th>Kategori</th><th>Pelapor</th><th>Tanggal</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                @forelse($complaints as $item)
                    <tr>
                        <td>
                            @if($item->photo_url)
                                <img src="{{ $item->photo_url }}" alt="Foto pengaduan {{ $item->ticket }}" class="admin-complaint-thumbnail" loading="lazy" decoding="async">
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td><span class="ticket-code">{{ $item->ticket }}</span></td>
                        <td>{{ \Illuminate\Support\Str::limit($item->title, 38) }}</td>
                        <td><i class="bi {{ $item->category->icon }}"></i> {{ $item->category->name }}</td>
                        <td>{{ $item->user->name }}</td>
                        <td class="text-muted small">{{ $item->created_at->translatedFormat('d M Y') }}</td>
                        <td><span class="status-badge {{ $item->status_class }}">{{ $item->status_label }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.complaints.show', $item) }}" class="btn btn-sm btn-outline-app"><i class="bi bi-eye"></i></a>
                            <form action="{{ route('admin.complaints.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengaduan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger rounded-3"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8"><div class="empty-state"><i class="bi bi-search"></i><p class="mt-2 mb-0">Tidak ada pengaduan yang cocok.</p></div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $complaints->links() }}</div>
</div>
@endsection
