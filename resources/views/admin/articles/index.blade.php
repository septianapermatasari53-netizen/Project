@extends('admin.layout')

@section('title', 'Artikel & Berita')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Artikel & Berita</h3>
            <p class="text-muted mb-0">Kelola artikel dengan upload file gambar atau link URL eksternal.</p>
        </div>
        <a href="{{ route('admin.articles.create') }}" class="btn btn-red-custom">+ Tambah Artikel</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Penulis</th>
                            <th>Tanggal Terbit</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($articles as $article)
                            @php
                                $imgSrc = $article->image
                                    ? (\Illuminate\Support\Str::startsWith($article->image, ['http://', 'https://']) ? $article->image : asset('storage/' . $article->image))
                                    : null;
                            @endphp
                            <tr>
                                <td>
                                    @if ($imgSrc)
                                        <img src="{{ $imgSrc }}" alt="{{ $article->title }}" width="72" height="50" class="rounded object-fit-cover">
                                    @else
                                        <span class="badge bg-light text-muted border">No Image</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $article->title }}</td>
                                <td><span class="badge bg-danger">{{ $article->category }}</span></td>
                                <td>{{ $article->author }}</td>
                                <td>{{ $article->published_at }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data artikel.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $articles->links() }}
    </div>
@endsection