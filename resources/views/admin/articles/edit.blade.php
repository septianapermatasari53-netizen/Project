@extends('admin.layout')

@section('title', 'Edit Artikel')

@section('content')
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Edit Artikel & Berita</h3>
        <a href="{{ route('admin.articles.index') }}" class="text-decoration-none small text-red-custom">&larr; Kembali ke Daftar Artikel</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @php
                    $isUrl = $article->image && \Illuminate\Support\Str::startsWith($article->image, ['http://', 'https://']);
                    $imgSrc = $article->image
                        ? ($isUrl ? $article->image : asset('storage/' . $article->image))
                        : null;
                @endphp

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Judul Artikel</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $article->title) }}" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kategori</label>
                        <input type="text" name="category" class="form-control @error('category') is-invalid @enderror" value="{{ old('category', $article->category) }}" required>
                        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Penulis</label>
                        <input type="text" name="author" class="form-control @error('author') is-invalid @enderror" value="{{ old('author', $article->author) }}" required>
                        @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Terbit</label>
                        <input type="date" name="published_at" class="form-control @error('published_at') is-invalid @enderror" value="{{ old('published_at', $article->published_at) }}" required>
                        @error('published_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Isi Konten</label>
                        <textarea name="content" rows="5" class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $article->content) }}</textarea>
                        @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Upload File Gambar Baru (Opsional)</label>
                        <input type="file" name="image_file" class="form-control @error('image_file') is-invalid @enderror" accept="image/*">
                        @error('image_file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <small class="text-muted">Jika diupload, file akan disimpan ke storage.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Atau Link / URL Gambar</label>
                        <input type="url" name="image_url" class="form-control @error('image_url') is-invalid @enderror" value="{{ old('image_url', $isUrl ? $article->image : '') }}" placeholder="https://contoh.com/gambar-artikel.jpg">
                        @error('image_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <small class="text-muted">Digunakan jika tidak mengupload file baru.</small>
                    </div>

                    @if ($imgSrc)
                        <div class="col-12">
                            <small class="text-muted d-block mb-1">Preview gambar saat ini:</small>
                            <img src="{{ $imgSrc }}" alt="{{ $article->title }}" width="140" class="rounded border">
                        </div>
                    @endif
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-red-custom">Update Artikel</button>
                </div>
            </form>
        </div>
    </div>
@endsection