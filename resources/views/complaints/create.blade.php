@extends('layouts.app')

@section('title', 'Buat Pengaduan')

@section('content')
<div class="container py-5" style="max-width: 820px;">
    <div class="mb-4 fade-up">
        <h2 class="section-title mb-1">Buat Pengaduan Baru</h2>
        <p class="section-sub">Jelaskan masalah dengan jelas agar mudah ditindaklanjuti.</p>
    </div>

    <div class="card-app p-4 p-md-5 fade-up delay-1">
        <form method="POST" action="{{ route('complaints.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">-- Pilih kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', request('category')) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Judul Pengaduan</label>
                <input type="text" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" placeholder="Contoh: Jalan berlubang di depan balai desa" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Lokasi Kejadian</label>
                <div class="input-group">
                    <span class="input-group-text bg-white" style="border-radius: 12px 0 0 12px;"><i class="bi bi-geo-alt"></i></span>
                    <input type="text" name="location" value="{{ old('location') }}" class="form-control @error('location') is-invalid @enderror" placeholder="Nama jalan, RT/RW, atau patokan" required>
                    @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Pengaduan</label>
                <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror" placeholder="Ceritakan kronologi dan dampaknya..." required>{{ old('description') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Foto Pendukung <span class="text-muted fw-normal">(opsional, maks. 2 MB)</span></label>
                <label class="upload-box d-block" for="photo">
                    <i class="bi bi-cloud-arrow-up fs-1 text-secondary"></i>
                    <div class="small text-muted">Klik untuk memilih foto (JPG, PNG, WEBP)</div>
                    <img id="previewImg" alt="Pratinjau" class="img-fluid">
                </label>
                <input type="file" name="photo" id="photo" accept="image/*" class="d-none">
                @error('photo') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary-app"><i class="bi bi-send"></i> Kirim Pengaduan</button>
                <a href="{{ route('complaints.index') }}" class="btn btn-outline-app">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Pratinjau foto sebelum dikirim
    document.getElementById('photo').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const img = document.getElementById('previewImg');
        if (file) {
            img.src = URL.createObjectURL(file);
            img.style.display = 'inline-block';
        } else {
            img.style.display = 'none';
        }
    });
</script>
@endpush
