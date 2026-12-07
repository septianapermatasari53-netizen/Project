@extends('admin.layout')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Dashboard Admin</h3>
            <p class="text-muted mb-0">Ringkasan data portofolio proyek, artikel, dan galeri IT Business Partner.</p>
        </div>
    </div>

    <!-- Kartu Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small fw-semibold text-uppercase">Total Proyek IT</div>
                    <h2 class="fw-bold text-primary mt-2 mb-0">{{ $totalProjects }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small fw-semibold text-uppercase">Total Artikel & Berita</div>
                    <h2 class="fw-bold text-success mt-2 mb-0">{{ $totalArticles }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small fw-semibold text-uppercase">Total Dokumentasi Galeri</div>
                    <h2 class="fw-bold text-warning mt-2 mb-0">{{ $totalGalleries }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Profil Perusahaan -->
    @if ($companyProfile)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">Profil Perusahaan Aktif</div>
            <div class="card-body">
                <h5 class="fw-bold mb-1">{{ $companyProfile->company_name }}</h5>
                <p class="text-muted small mb-2">{{ $companyProfile->tagline }}</p>
                <p class="mb-0">{{ $companyProfile->about }}</p>
            </div>
        </div>
    @endif

    <!-- Proyek Terbaru -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">5 Proyek IT Terbaru</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Proyek</th>
                            <th>Unit Bisnis</th>
                            <th>Status</th>
                            <th>Anggaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentProjects as $project)
                            <tr>
                                <td class="fw-semibold">{{ $project->name }}</td>
                                <td>{{ $project->business_unit }}</td>
                                <td><span class="badge bg-secondary">{{ $project->status }}</span></td>
                                <td>Rp {{ number_format($project->budget, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada data proyek.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection