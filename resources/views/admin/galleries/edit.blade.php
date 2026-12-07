@extends('admin.layout')

@section('title', 'Edit Foto Galeri')

@section('content')
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Edit Foto Galeri</h3>
        <a href="{{ route('admin.galleries.index') }}" class="text-decoration-none small text-red-custom">&larr; Kembali ke Galeri Kegiatan</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @php
                    $isUrl = $gallery->image && \Illuminate\Support\Str::startsWith($gallery->image, ['http://', 'https://']);
                    $imgSrc = $gallery->image
                        ? ($isUrl ? $gallery->image : asset('storage/' . $gallery->image))
                        : null;
                @endphp

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Judul Kegiatan</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $gallery->title) }}" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Kegiatan</label>
                        <input type="date" name="activity_date" class="form-control @error('activity_date') is-invalid @enderror" value="{{ old('activity_date', $gallery->activity_date) }}" required>
                        @error('activity_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $gallery->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Upload File Gambar Baru (Opsional)</label>
                        <input type="file" name="image_file" class="form-control @error('image_file') is-invalid @enderror" accept="image/*">
                        @error('image_file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <small class="text-muted">Jika diupload, file akan disimpan ke storage.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Atau Link / URL Foto Kegiatan</label>
                        <input type="url" name="image_url" class="form-control @error('image_url') is-invalid @enderror" value="{{ old('image_url', $isUrl ? $gallery->image : '') }}" placeholder="https://contoh.com/foto-kegiatan.jpg">
                        @error('image_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <small class="text-muted">Digunakan jika tidak mengupload file baru.</small>
                    </div>

                    @if ($imgSrc)
                        <div class="col-12">
                            <small class="text-muted d-block mb-1">Preview foto saat ini:</small>
                            <img src="{{ $imgSrc }}" alt="{{ $gallery->title }}" width="140" class="rounded border">
                        </div>
                    @endif
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-red-custom">Update Galeri</button>
                </div>
            </form>
        </div>
    </div>
@endsection