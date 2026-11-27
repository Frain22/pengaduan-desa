@extends('layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <h2 class="section-title mb-1">Kategori Pengaduan</h2>
        <p class="section-sub mb-0">Atur kategori yang bisa dipilih warga. Ikon memakai nama dari <a href="https://icons.getbootstrap.com" target="_blank" rel="noopener">Bootstrap Icons</a> (mis. <code>bi-trash3</code>).</p>
    </div>

    <div class="row g-4">
        {{-- Form tambah --}}
        <div class="col-lg-4">
            <div class="card-app p-4">
                <h6 class="fw-bold mb-3">Tambah Kategori</h6>
                <form method="POST" action="{{ route('admin.categories.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ikon</label>
                        <input type="text" name="icon" value="{{ old('icon', 'bi-megaphone') }}" class="form-control" required>
                    </div>
                    <button class="btn btn-primary-app w-100"><i class="bi bi-plus-lg"></i> Tambah</button>
                </form>
            </div>
        </div>

        {{-- Daftar --}}
        <div class="col-lg-8">
            <div class="card-app overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-app">
                        <thead><tr><th>Ikon</th><th>Nama</th><th>Jumlah Pengaduan</th><th></th></tr></thead>
                        <tbody>
                        @foreach($categories as $cat)
                            <tr>
                                <td style="width: 190px;">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-white"><i class="bi {{ $cat->icon }}"></i></span>
                                        <input type="text" name="icon" value="{{ $cat->icon }}" class="form-control" form="update-{{ $cat->id }}">
                                    </div>
                                </td>
                                <td><input type="text" name="name" value="{{ $cat->name }}" class="form-control form-control-sm" form="update-{{ $cat->id }}"></td>
                                <td><span class="status-badge status-diproses">{{ $cat->complaints_count }}</span></td>
                                <td class="text-end text-nowrap">
                                    <button class="btn btn-sm btn-outline-app" title="Simpan" form="update-{{ $cat->id }}"><i class="bi bi-check-lg"></i></button>
                                    <button class="btn btn-sm btn-outline-danger rounded-3" title="Hapus" form="delete-{{ $cat->id }}"><i class="bi bi-trash"></i></button>

                                    <form id="update-{{ $cat->id }}" method="POST" action="{{ route('admin.categories.update', $cat) }}" class="d-none">
                                        @csrf @method('PUT')
                                    </form>
                                    <form id="delete-{{ $cat->id }}" method="POST" action="{{ route('admin.categories.destroy', $cat) }}" class="d-none" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
