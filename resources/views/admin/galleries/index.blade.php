@extends('admin.layout')

@section('title', 'Galeri Kegiatan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Galeri Kegiatan</h3>
            <p class="text-muted mb-0">Kelola dokumentasi kegiatan dengan upload file gambar atau link URL eksternal.</p>
        </div>
        <a href="{{ route('admin.galleries.create') }}" class="btn btn-red-custom">+ Tambah Foto</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Foto</th>
                            <th>Judul Kegiatan</th>
                            <th>Tanggal</th>
                            <th>Deskripsi</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($galleries as $gallery)
                            @php
                                $imgSrc = $gallery->image
                                    ? (\Illuminate\Support\Str::startsWith($gallery->image, ['http://', 'https://']) ? $gallery->image : asset('storage/' . $gallery->image))
                                    : null;
                            @endphp
                            <tr>
                                <td>
                                    @if ($imgSrc)
                                        <img src="{{ $imgSrc }}" alt="{{ $gallery->title }}" width="72" height="50" class="rounded object-fit-cover">
                                    @else
                                        <span class="badge bg-light text-muted border">No Image</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $gallery->title }}</td>
                                <td>{{ $gallery->activity_date }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($gallery->description, 80) }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.galleries.edit', $gallery) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus foto galeri ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada data galeri.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $galleries->links() }}
    </div>
@endsection