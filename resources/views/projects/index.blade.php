@extends('layouts.app')

@section('content')
<div class="p-4 mb-4 bg-white rounded-3 shadow-sm border-red-custom">
    <h2 class="display-6 fw-bold text-red-custom">Portofolio Inisiatif & Proyek IT</h2>
    <p class="text-muted mb-0">Katalog transformasi digital PT Nusantara Tech (IT Business Partner)</p>
</div>

<div class="row">
    @foreach($projects as $project)
    @php
        $imgSrc = $project->image
            ? (\Illuminate\Support\Str::startsWith($project->image, ['http://', 'https://'])
                ? $project->image
                : asset('storage/' . ltrim($project->image, '/')))
            : 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80';
    @endphp
    <div class="col-md-4 mb-4 d-flex align-items-stretch">
        <div class="card h-100 shadow-sm border-0 border-red-custom w-100">
            <!-- Gambar Proyek IT -->
            <img src="{{ $imgSrc }}" class="card-img-top bg-light" alt="{{ $project->name }}" style="height: 190px; object-fit: cover;">
            
            <div class="card-body bg-white d-flex flex-column p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge bg-light text-dark border small fw-medium">{{ $project->business_unit }}</span>
                    <span class="badge bg-danger text-uppercase fs-8">{{ $project->status }}</span>
                </div>
                <h5 class="card-title fw-bold text-dark fs-6 mt-1 mb-2">{{ $project->name }}</h5>
                <p class="card-text text-muted small mb-4 flex-grow-1">{{ Str::limit($project->description, 100) }}</p>
                
                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                    <span class="text-muted small">Mulai: {{ \Carbon\Carbon::parse($project->start_date)->format('d M Y') }}</span>
                    <span class="fw-bold text-red-custom small">Rp {{ number_format($project->budget, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $projects->links() }}
</div>

<style>
    .fs-8 { font-size: 0.75rem; }
    .pagination .page-item .page-link {
        color: #dc3545;
    }
    .pagination .page-item.active .page-link {
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
    }
</style>
@endsection