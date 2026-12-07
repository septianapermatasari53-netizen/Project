@extends('admin.layout')

@section('title', 'Tambah Foto Galeri')

@section('content')
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Tambah Foto Galeri</h3>
        <a href="{{ route('admin.galleries.index') }}" class="text-decoration-none small text-red-custom">&larr; Kembali ke Galeri Kegiatan</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Judul Kegiatan</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Kegiatan</label>
                        <input type="date" name="activity_date" class="form-control @error('activity_date') is-invalid @enderror" value="{{ old('activity_date', date('Y-m-d')) }}" required>
                        @error('activity_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Upload File Gambar (JPG, PNG, WEBP — Maks 2MB)</label>
                        <input type="file" name="image_file" class="form-control @error('image_file') is-invalid @enderror" accept="image/*">
                        @error('image_file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <small class="text-muted">Wajib pilih file gambar atau isi link URL di sebelah kanan.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Atau Link / URL Foto Kegiatan</label>
                        <input type="url" name="image_url" class="form-control @error('image_url') is-invalid @enderror" value="{{ old('image_url') }}" placeholder="https://contoh.com/foto-kegiatan.jpg">
                        @error('image_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <small class="text-muted">Dipakai jika tidak mengupload file gambar.</small>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-red-custom">Simpan Galeri</button>
                </div>
            </form>
        </div>
    </div>
@endsection