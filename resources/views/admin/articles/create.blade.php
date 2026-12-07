@extends('admin.layout')

@section('title', 'Tambah Artikel')

@section('content')
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Tambah Artikel & Berita</h3>
        <a href="{{ route('admin.articles.index') }}" class="text-decoration-none small text-red-custom">&larr; Kembali ke Daftar Artikel</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Judul Artikel</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kategori</label>
                        <input type="text" name="category" class="form-control @error('category') is-invalid @enderror" value="{{ old('category') }}" required>
                        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Penulis</label>
                        <input type="text" name="author" class="form-control @error('author') is-invalid @enderror" value="{{ old('author', session('admin_name')) }}" required>
                        @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Terbit</label>
                        <input type="date" name="published_at" class="form-control @error('published_at') is-invalid @enderror" value="{{ old('published_at', date('Y-m-d')) }}" required>
                        @error('published_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Isi Konten</label>
                        <textarea name="content" rows="5" class="form-control @error('content') is-invalid @enderror" required>{{ old('content') }}</textarea>
                        @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Upload File Gambar (JPG, PNG, WEBP — Maks 2MB)</label>
                        <input type="file" name="image_file" class="form-control @error('image_file') is-invalid @enderror" accept="image/*">
                        @error('image_file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <small class="text-muted">Prioritas utama jika file dipilih.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Atau Link / URL Gambar</label>
                        <input type="url" name="image_url" class="form-control @error('image_url') is-invalid @enderror" value="{{ old('image_url') }}" placeholder="https://contoh.com/gambar-artikel.jpg">
                        @error('image_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <small class="text-muted">Dipakai jika tidak mengupload file gambar.</small>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-red-custom">Simpan Artikel</button>
                </div>
            </form>
        </div>
    </div>
@endsection