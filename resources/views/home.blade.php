@extends('layouts.app')

@section('content')
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm border-red-custom text-center">
    <h1 class="display-5 fw-bold text-red-custom">Selamat Datang di ITBP Portal</h1>
    <p class="fs-4 text-muted">PT Nusantara Tech - Transformasi & Inovasi Teknologi Perusahaan</p>
    <a href="/projects" class="btn btn-danger btn-lg mt-3 fw-semibold">Lihat Daftar Proyek IT</a>
</div>

<div class="row text-center">
    <div class="col-md-4 mb-3">
        <div class="card p-4 h-100 shadow-sm border-0 border-red-custom bg-white">
            <h4 class="fw-bold text-dark">Strategic Alignment</h4>
            <p class="text-muted small mt-2">Menyelaraskan kebutuhan strategis bisnis unit dengan kapabilitas sistem teknologi informasi.</p>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card p-4 h-100 shadow-sm border-0 border-red-custom bg-white">
            <h4 class="fw-bold text-dark">Portfolio Management</h4>
            <p class="text-muted small mt-2">Mengawasi siklus hidup proyek digital dari tahap perencanaan hingga implementasi akhir.</p>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card p-4 h-100 shadow-sm border-0 border-red-custom bg-white">
            <h4 class="fw-bold text-dark">Digital Security</h4>
            <p class="text-muted small mt-2">Memastikan keamanan data perusahaan dan kepatuhan terhadap standar operasional teknologi.</p>
        </div>
    </div>
</div>
@endsection