@extends('admin.layout')

@section('title', 'Manajemen Proyek IT')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Proyek IT</h3>
            <p class="text-muted mb-0">Kelola data proyek, anggaran, status, dan link gambar proyek.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.projects.pdf') }}" class="btn btn-outline-danger">Export PDF</a>
            <a href="{{ route('admin.projects.create') }}" class="btn btn-red-custom">+ Tambah Proyek</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Gambar</th>
                            <th>Nama Proyek</th>
                            <th>Unit Bisnis</th>
                            <th>Anggaran</th>
                            <th>Tanggal Mulai</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($projects as $project)
                            @php
                                $imgSrc = $project->image
                                    ? (\Illuminate\Support\Str::startsWith($project->image, ['http://', 'https://']) ? $project->image : asset('storage/' . $project->image))
                                    : null;
                            @endphp
                            <tr>
                                <td>
                                    @if ($imgSrc)
                                        <img src="{{ $imgSrc }}" alt="{{ $project->name }}" width="72" height="50" class="rounded object-fit-cover">
                                    @else
                                        <span class="badge bg-light text-muted border">No Image</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $project->name }}</td>
                                <td>{{ $project->business_unit }}</td>
                                <td>Rp {{ number_format($project->budget, 0, ',', '.') }}</td>
                                <td>{{ $project->start_date }}</td>
                                <td><span class="badge bg-danger">{{ $project->status }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus proyek ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada data proyek.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $projects->links() }}
    </div>
@endsection